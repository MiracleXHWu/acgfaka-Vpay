<?php
/**
 * 用户中心基础服务
 *
 * 职责：
 *   1. 首次运行时自动补建多用户所需的表与字段（无需手工执行 SQL）
 *   2. 统一读写平台级参数（续费价格、试用天数、是否开放注册）
 *   3. 提供到期时间计算、密钥解析等公共方法
 *
 * 设计原则：
 *   - 所有 DDL 均带 IF NOT EXISTS / 字段存在性判断，可反复执行
 *   - 不 DROP、不改动发卡站表，也不触碰 vmq_ 以外的任何对象
 *   - 建表结果写 runtime 标记文件，后续请求零 DDL 开销
 */

namespace app\service;

use think\facade\Db;
use think\facade\Config;

class UserCenter
{
    /** 结构版本号：改动本类的建表语句时同步修改，可触发一次重建检查 */
    const BUILD = 'uc-v3-20261129';

    /** 普通用户不可注册的保留账号（与 vmq_setting.user 一起比对） */
    const RESERVED_NAMES = 'admin,administrator,root,system';

    /** 一个月按 30 天计 */
    const MONTH_SECONDS = 2592000;

    /** 单次请求内是否已完成结构检查 */
    private static $ensured = false;

    /** 结构检查失败时的错误信息（便于排查，不外泄） */
    private static $lastError = '';

    /**
     * 能力标记：表 / 字段是否真的可用
     * 任何一项为 false 时，相关业务会自动降级，绝不因为缺字段而报表
     */
    private static $cap = array(
        'user'          => false,
        'renew'         => false,
        'userSetting'   => false,
        'orderUserId'   => false,
        'qrcodeUserId'  => false,
    );

    // ------------------------------------------------------------------
    // 基础设施
    // ------------------------------------------------------------------

    /**
     * 带前缀的真实表名
     */
    public static function table($name)
    {
        return (string) Config::get('database.connections.mysql.prefix') . $name;
    }

    public static function lastError()
    {
        return self::$lastError;
    }

    /** 某项能力是否可用（会先触发结构检查） */
    public static function cap($key)
    {
        self::ensure();
        return !empty(self::$cap[$key]);
    }

    public static function caps()
    {
        self::ensure();
        return self::$cap;
    }

    /**
     * 确保多用户相关的表 / 字段 / 初始参数存在
     * 用 runtime 标记文件缓存检查结果，避免每次请求都执行 SHOW COLUMNS
     */
    public static function ensure()
    {
        if (self::$ensured) {
            return true;
        }

        $marker = '';
        try {
            $marker = app()->getRuntimePath() . 'usercenter_' . md5(self::BUILD) . '.ok';
            if (is_file($marker)) {
                $raw = @file_get_contents($marker);
                $caps = json_decode((string) $raw, true);
                if (is_array($caps) && isset($caps['user']) && isset($caps['userSetting'])) {
                    $allOk = !empty($caps['user']) && !empty($caps['renew'])
                        && !empty($caps['userSetting'])
                        && !empty($caps['orderUserId']) && !empty($caps['qrcodeUserId']);
                    // 全部可用 → 永久信任；有缺项 → 只信任 120 秒，
                    // 便于管理员手动导入 SQL 或授权后自动恢复，无需删除标记文件
                    $age = time() - (int) @filemtime($marker);
                    if ($allOk || $age < 120) {
                        self::$cap = array(
                            'user'         => !empty($caps['user']),
                            'renew'        => !empty($caps['renew']),
                            'userSetting'  => !empty($caps['userSetting']),
                            'orderUserId'  => !empty($caps['orderUserId']),
                            'qrcodeUserId' => !empty($caps['qrcodeUserId']),
                        );
                        self::$ensured = true;
                        return true;
                    }
                }
            }
        } catch (\Throwable $e) {
            // 取不到 runtime 目录时退化为每次都检查
        }

        try {
            self::createUserTable();
            self::createRenewTable();
            self::createUserSettingTable();
            self::ensureColumn(self::table('pay_order'), 'user_id',
                "ALTER TABLE `" . self::table('pay_order') . "` ADD COLUMN `user_id` bigint NOT NULL DEFAULT 0");
            self::ensureColumn(self::table('pay_qrcode'), 'user_id',
                "ALTER TABLE `" . self::table('pay_qrcode') . "` ADD COLUMN `user_id` bigint NOT NULL DEFAULT 0");
            self::ensureIndex(self::table('pay_order'), 'idx_user_id',
                "ALTER TABLE `" . self::table('pay_order') . "` ADD KEY `idx_user_id` (`user_id`)");

            self::seedSettings();

            // 逐项复核，只有真正可用的能力才打开
            self::$cap = array(
                'user'         => self::tableExists(self::table('user')),
                'renew'        => self::tableExists(self::table('renew_order')),
                'userSetting'  => self::tableExists(self::table('user_setting')),
                'orderUserId'  => self::columnExists(self::table('pay_order'), 'user_id'),
                'qrcodeUserId' => self::columnExists(self::table('pay_qrcode'), 'user_id'),
            );

            self::$ensured = true;
            if ($marker !== '') {
                @file_put_contents($marker, json_encode(self::$cap));
            }
        } catch (\Throwable $e) {
            self::$lastError = $e->getMessage();
            try {
                @file_put_contents(
                    app()->getRuntimePath() . 'usercenter_error.log',
                    date('Y-m-d H:i:s') . ' ' . $e->getMessage() . "\n",
                    FILE_APPEND
                );
            } catch (\Throwable $ignore) {
            }
        }

        return self::$ensured;
    }

    private static function tableExists($table)
    {
        try {
            $rows = Db::query(
                "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?",
                array($table)
            );
            return !empty($rows);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function columnExists($table, $column)
    {
        try {
            $rows = Db::query(
                "SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
                array($table, $column)
            );
            return !empty($rows);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function createUserTable()
    {
        $t = self::table('user');
        Db::execute("CREATE TABLE IF NOT EXISTS `{$t}` (
            `id` bigint NOT NULL AUTO_INCREMENT,
            `username` varchar(64) NOT NULL,
            `password` varchar(255) NOT NULL DEFAULT '',
            `api_key` varchar(64) NOT NULL DEFAULT '',
            `wxpay` varchar(512) NOT NULL DEFAULT '',
            `zfbpay` varchar(512) NOT NULL DEFAULT '',
            `status` tinyint NOT NULL DEFAULT 1,
            `expire_time` bigint NOT NULL DEFAULT 0,
            `create_time` bigint NOT NULL DEFAULT 0,
            `last_login` bigint NOT NULL DEFAULT 0,
            `lastheart` bigint NOT NULL DEFAULT 0,
            `lastpay` bigint NOT NULL DEFAULT 0,
            `jkstate` tinyint NOT NULL DEFAULT -1,
            `remark` varchar(255) NOT NULL DEFAULT '',
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_username` (`username`),
            KEY `idx_api_key` (`api_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    private static function createRenewTable()
    {
        $t = self::table('renew_order');
        Db::execute("CREATE TABLE IF NOT EXISTS `{$t}` (
            `id` bigint NOT NULL AUTO_INCREMENT,
            `order_id` varchar(64) NOT NULL DEFAULT '',
            `user_id` bigint NOT NULL DEFAULT 0,
            `months` int NOT NULL DEFAULT 1,
            `amount` double NOT NULL DEFAULT 0,
            `really_price` double NOT NULL DEFAULT 0,
            `type` tinyint NOT NULL DEFAULT 1,
            `state` tinyint NOT NULL DEFAULT 0,
            `pay_url` varchar(512) NOT NULL DEFAULT '',
            `create_time` bigint NOT NULL DEFAULT 0,
            `pay_date` bigint NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_order_id` (`order_id`),
            KEY `idx_user` (`user_id`),
            KEY `idx_state` (`state`),
            KEY `idx_really` (`really_price`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    /**
     * 用户级配置表
     *
     * vmq_setting 的主键是 vkey（全站单行），无法按用户区分；
     * 用户的回调地址 / 订单有效期等必须落到这张表，避免互相覆盖。
     */
    private static function createUserSettingTable()
    {
        $t = self::table('user_setting');
        Db::execute("CREATE TABLE IF NOT EXISTS `{$t}` (
            `id` bigint NOT NULL AUTO_INCREMENT,
            `user_id` bigint NOT NULL DEFAULT 0,
            `vkey` varchar(64) NOT NULL DEFAULT '',
            `vvalue` text,
            `update_time` bigint NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_user_key` (`user_id`,`vkey`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    private static function ensureColumn($table, $column, $ddl)
    {
        if (self::columnExists($table, $column)) {
            return;
        }
        try {
            Db::execute($ddl);
        } catch (\Throwable $e) {
            // 并发请求下可能已被别的进程加上，忽略
        }
    }

    private static function ensureIndex($table, $index, $ddl)
    {
        try {
            $rows = Db::query("SHOW INDEX FROM `{$table}` WHERE Key_name = '{$index}'");
        } catch (\Throwable $e) {
            return;
        }
        if (empty($rows)) {
            try {
                Db::execute($ddl);
            } catch (\Throwable $e) {
            }
        }
    }

    /**
     * 初始参数：INSERT IGNORE 语义，已存在则不覆盖
     */
    private static function seedSettings()
    {
        $defaults = array(
            'renewPrice'    => '9.9',
            'trialDays'     => '3',
            'allowRegister' => '1',
            'renewMonths'   => '1',
        );
        foreach ($defaults as $k => $v) {
            $row = Db::name('setting')->where('vkey', $k)->find();
            if (!$row) {
                try {
                    Db::name('setting')->insert(array('vkey' => $k, 'vvalue' => $v));
                } catch (\Throwable $e) {
                }
            }
        }
    }

    // ------------------------------------------------------------------
    // 参数读写
    // ------------------------------------------------------------------

    public static function setting($key, $default = '')
    {
        try {
            $row = Db::name('setting')->where('vkey', $key)->find();
        } catch (\Throwable $e) {
            return $default;
        }
        if (!$row || !isset($row['vvalue'])) {
            return $default;
        }
        return $row['vvalue'];
    }

    public static function setSetting($key, $value)
    {
        $row = Db::name('setting')->where('vkey', $key)->find();
        if ($row) {
            Db::name('setting')->where('vkey', $key)->update(array('vvalue' => (string) $value));
        } else {
            Db::name('setting')->insert(array('vkey' => $key, 'vvalue' => (string) $value));
        }
        return true;
    }

    /** 续费价格（元），非法值回落到 9.9 */
    public static function renewPrice()
    {
        $v = (float) self::setting('renewPrice', '9.9');
        if ($v <= 0) {
            $v = 9.9;
        }
        return round($v, 2);
    }

    /** 续费时长（月） */
    public static function renewMonths()
    {
        $v = (int) self::setting('renewMonths', '1');
        return $v > 0 ? $v : 1;
    }

    /** 注册赠送天数 */
    public static function trialDays()
    {
        $v = (int) self::setting('trialDays', '3');
        return $v >= 0 ? $v : 0;
    }

    /** 是否开放注册 */
    public static function allowRegister()
    {
        return (string) self::setting('allowRegister', '1') === '1';
    }

    // ------------------------------------------------------------------
    // 用户级参数（vmq_user_setting）
    // ------------------------------------------------------------------

    /**
     * 读取某个用户自己的配置项
     * 表不可用时回落到平台默认值，保证功能不因缺表而崩
     */
    public static function userSetting($userId, $key, $default = '')
    {
        $userId = (int) $userId;
        if ($userId <= 0 || !self::cap('userSetting')) {
            return $default;
        }
        try {
            $row = Db::name('user_setting')
                ->where('user_id', $userId)
                ->where('vkey', $key)
                ->find();
        } catch (\Throwable $e) {
            return $default;
        }
        if (!$row || !isset($row['vvalue'])) {
            return $default;
        }
        return $row['vvalue'];
    }

    /** 一次性取出某用户的全部配置（key => value） */
    public static function userSettings($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || !self::cap('userSetting')) {
            return array();
        }
        try {
            $rows = Db::name('user_setting')->where('user_id', $userId)->select();
        } catch (\Throwable $e) {
            return array();
        }
        $out = array();
        foreach ($rows as $r) {
            $out[(string) $r['vkey']] = $r['vvalue'];
        }
        return $out;
    }

    public static function setUserSetting($userId, $key, $value)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || !self::cap('userSetting')) {
            return false;
        }
        $value = (string) $value;
        try {
            $row = Db::name('user_setting')
                ->where('user_id', $userId)
                ->where('vkey', $key)
                ->find();
            if ($row) {
                Db::name('user_setting')->where('id', $row['id'])->update(array(
                    'vvalue'      => $value,
                    'update_time' => time(),
                ));
            } else {
                Db::name('user_setting')->insert(array(
                    'user_id'     => $userId,
                    'vkey'        => $key,
                    'vvalue'      => $value,
                    'update_time' => time(),
                ));
            }
        } catch (\Throwable $e) {
            return false;
        }
        return true;
    }

    // ------------------------------------------------------------------
    // 账号名校验
    // ------------------------------------------------------------------

    /**
     * 是否为保留账号名
     * 与「硬编码保留词」和「vmq_setting.user 的实际值」双向比对，均不区分大小写
     */
    public static function isReservedName($name)
    {
        $name = strtolower(trim((string) $name));
        if ($name === '') {
            return true;
        }

        $reserved = explode(',', strtolower(self::RESERVED_NAMES));
        foreach ($reserved as $r) {
            if ($r !== '' && $name === trim($r)) {
                return true;
            }
        }

        $adminName = strtolower(trim((string) self::setting('user', '')));
        if ($adminName !== '' && $name === $adminName) {
            return true;
        }

        return false;
    }

    /** 按账号名查用户 */
    public static function findByName($name)
    {
        $name = trim((string) $name);
        if ($name === '' || !self::cap('user')) {
            return null;
        }
        try {
            // username 上是 utf8mb4_general_ci 唯一索引，本身即不区分大小写
            $row = Db::name('user')->where('username', $name)->find();
        } catch (\Throwable $e) {
            return null;
        }
        return $row ? $row : null;
    }

    // ------------------------------------------------------------------
    // 时间与账号
    // ------------------------------------------------------------------

    /** 剩余天数（含不足一天算一天），已到期返回 0 */
    public static function daysLeft($expireTime)
    {
        $left = (int) $expireTime - time();
        if ($left <= 0) {
            return 0;
        }
        return (int) ceil($left / 86400);
    }

    public static function isExpired($expireTime)
    {
        return (int) $expireTime <= time();
    }

    /** 把毫秒时间戳格式化为 Y-m-d H:i:s，空值返回「—」 */
    public static function dateText($ts)
    {
        $ts = (int) $ts;
        if ($ts <= 0) {
            return '—';
        }
        return date('Y-m-d H:i:s', $ts);
    }

    /**
     * 延长账号有效期
     * 未到期时从原到期时间续，已到期从当前时间起算
     *
     * @param int $userId
     * @param int $months 月数（1 月 = 30 天）
     * @param int $days   额外天数
     * @return int 新的到期时间戳
     */
    public static function extendUser($userId, $months = 0, $days = 0)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || !self::cap('user')) {
            return 0;
        }
        $user = Db::name('user')->where('id', $userId)->find();
        if (!$user) {
            return 0;
        }
        $base = max(time(), (int) $user['expire_time']);
        $add = (int) $months * self::MONTH_SECONDS + (int) $days * 86400;
        if ($add < 0) {
            $add = 0;
        }
        $newExpire = $base + $add;
        Db::name('user')->where('id', $userId)->update(array('expire_time' => $newExpire));
        return $newExpire;
    }

    /** 生成一个不容易冲突的接口密钥 */
    public static function newApiKey($seed = '')
    {
        return md5(uniqid((string) mt_rand(), true) . $seed . microtime(true));
    }

    /** 按密钥查用户（不存在返回 null） */
    public static function findByKey($key)
    {
        $key = trim((string) $key);
        if ($key === '') {
            return null;
        }
        $row = Db::name('user')->where('api_key', $key)->find();
        return $row ? $row : null;
    }

    /**
     * 在全部用户中反查签名所属账号
     * 用于商户只配置密钥、不额外传参数的场景
     *
     * @return array|null
     */
    public static function matchBySign($signBase, $sign, $limit = 500)
    {
        if (!self::cap('user')) {
            return null;
        }
        $sign = strtolower(trim((string) $sign));
        $bases = is_array($signBase) ? $signBase : array($signBase);
        if ($sign === '') {
            return null;
        }
        try {
            $list = Db::name('user')
                ->where('api_key', '<>', '')
                ->field('id,username,api_key,status,expire_time,jkstate,wxpay,zfbpay,lastheart,lastpay')
                ->limit($limit)
                ->select();
        } catch (\Throwable $e) {
            return null;
        }
        foreach ($list as $u) {
            $key = (string) $u['api_key'];
            if ($key === '') {
                continue;
            }
            foreach ($bases as $base) {
                if (strtolower(md5($base . $key)) === $sign) {
                    return $u;
                }
            }
        }
        return null;
    }

    /**
     * 把一笔续费订单置为已支付，并延长对应账号有效期
     * 幂等：同一订单重复调用不会重复叠加时长
     *
     * @param array  $renew  续费订单行（至少包含 id）
     * @param string $source 来源标记，写入日志便于追溯（monitor / admin）
     * @return bool 本次是否真正生效
     */
    public static function markRenewPaid($renew, $source = 'monitor')
    {
        $id = isset($renew['id']) ? (int) $renew['id'] : 0;
        if ($id <= 0) {
            return false;
        }

        $order = Db::name('renew_order')->where('id', $id)->find();
        if (!$order || (int) $order['state'] === 1) {
            return false;
        }

        Db::name('renew_order')->where('id', $id)->update(array(
            'state'    => 1,
            'pay_date' => time(),
        ));

        try {
            Db::name('tmp_price')->where('oid', $order['order_id'])->delete();
        } catch (\Throwable $e) {
        }

        self::extendUser((int) $order['user_id'], (int) $order['months']);

        try {
            @file_put_contents(
                app()->getRuntimePath() . 'renew_paid.log',
                date('Y-m-d H:i:s')
                . ' order=' . $order['order_id']
                . ' user=' . $order['user_id']
                . ' months=' . $order['months']
                . ' amount=' . $order['really_price']
                . ' by=' . $source . "\n",
                FILE_APPEND
            );
        } catch (\Throwable $e) {
        }

        return true;
    }
}
