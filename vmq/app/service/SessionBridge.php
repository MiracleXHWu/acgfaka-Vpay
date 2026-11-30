<?php
/**
 * 会话桥接（双通道）
 *
 * 背景：
 *   本项目未注册 \think\middleware\SessionInit 全局中间件，TP8 的
 *   think\session\Store 在构造时只生成随机 session id，既不会从 Cookie 读取，
 *   也不会在响应中下发 PHPSESSID（get()/has() 只读内存，不会自动 init）。
 *   因此登录态必须手工桥接，否则登录写进去的会话文件和浏览器持有的 id 不一致，
 *   下一次请求必然判定未登录（现象就是“登录之后又跳回登录页”）。
 *
 * 为什么需要两条通道：
 *   1) 会话文件通道依赖两件事同时成立：Cookie 里的 id 长度必须正好 32 位纯字母数字
 *      （Store::setId 对不合法的 id 会静默换新），且 runtime/session 目录可写。
 *      同一域名下发卡站主体用的是原生 PHP session（26 位 PHPSESSID），两者争抢
 *      同名 Cookie 时会互相覆盖，于是会话文件通道会随机失效。
 *   2) 令牌通道是无状态的：身份写在 Cookie 值里，用通讯密钥做 HMAC 校验，
 *      不落盘、不依赖 session 目录，也不受同名 Cookie 覆盖影响。
 *
 * 用法：
 *   读会话前调用 attach()；写会话后调用 persist()；退出调用 destroy()。
 *   attach() 幂等，且会在会话缺失时自动尝试令牌恢复（仅回填内存，不落盘）。
 */

namespace app\service;

use think\facade\Db;
use think\facade\Session;

class SessionBridge
{
    /** 会话 Cookie 名（与后台历史行为保持一致） */
    const NAME = 'PHPSESSID';

    /** 无状态身份令牌 Cookie 名（会话文件不可用时的兜底通道） */
    const TOKEN = 'VMQTOK';

    /**
     * 有效期（秒）
     *
     * 43200 = 12 小时，登录后自签发时刻起算的**绝对有效期**：
     * Cookie 过期时间与令牌 payload 的 e 字段都用它，不做滑动续期，
     * 到达 12 小时即需重新登录（即使期间一直有操作）。
     */
    const TTL = 43200;

    /** 本次请求是否已完成挂接 */
    private static $attached = false;

    /** 本次请求的身份是否来自令牌（此时不应再依赖会话文件） */
    private static $fromToken = false;

    /**
     * 挂接会话
     * 必须在任何 Session::get() / has() 之前调用
     */
    public static function attach()
    {
        if (self::$attached) {
            return true;
        }
        self::$attached = true;

        // ---- 通道一：会话文件 ----
        $sid = isset($_COOKIE[self::NAME]) ? trim((string) $_COOKIE[self::NAME]) : '';
        if (self::isValidId($sid)) {
            try {
                Session::setId($sid);
                Session::init();
                if (Session::has('admin') || (int) Session::get('uid') > 0) {
                    return true;
                }
            } catch (\Throwable $e) {
            }
        }

        // ---- 通道二：签名令牌（不落盘） ----
        $token = isset($_COOKIE[self::TOKEN]) ? (string) $_COOKIE[self::TOKEN] : '';
        if ($token !== '' && self::restoreFromToken($token)) {
            self::$fromToken = true;
            return true;
        }

        return false;
    }

    /**
     * 落盘并下发会话 Cookie，同时签发身份令牌
     *
     * 注意：Cookie 的下发与 save() 成败解耦。
     * 若两者绑在同一个 try 里，一旦会话目录不可写就会连 Cookie 一起跳过，
     * 浏览器继续持有旧 id，登录立刻失效。
     */
    public static function persist()
    {
        $sid = '';
        try {
            $sid = (string) Session::getId();
        } catch (\Throwable $e) {
        }

        self::ensureSessionDir();

        try {
            Session::save();
        } catch (\Throwable $e) {
        }

        if ($sid !== '' && !headers_sent()) {
            setcookie(self::NAME, $sid, time() + self::TTL, '/', '', false, false);
        }

        // 令牌通道：身份直接写进 Cookie 值，后面不再依赖会话文件
        self::issueToken();

        return true;
    }

    /**
     * 彻底退出：清空会话数据 + 过期两枚 Cookie
     *
     * 必须保证下一次请求一定判定为未登录，否则登录页首屏的 me 检查
     * 会把用户立刻送回后台（现象就是“点退出后又自动登录进来了”）。
     */
    public static function destroy()
    {
        self::attach();

        try {
            Session::clear();
            Session::save();
        } catch (\Throwable $e) {
        }

        if (!headers_sent()) {
            $exp = time() - 3600;
            setcookie(self::NAME, '', $exp, '/', '', false, false);
            setcookie(self::TOKEN, '', $exp, '/', '', false, false);
        }

        self::$fromToken = false;

        return true;
    }

    /** 当前身份是否由令牌恢复（调试用） */
    public static function fromToken()
    {
        return self::$fromToken;
    }

    // ------------------------------------------------------------------
    // 内部实现
    // ------------------------------------------------------------------

    /** Store::setId() 只接受 32 位纯字母数字，其余会被静默换新 */
    private static function isValidId($sid)
    {
        return is_string($sid) && strlen($sid) === 32 && ctype_alnum($sid);
    }

    /** 确保会话目录存在（打包时若丢了空目录，save() 会失败） */
    private static function ensureSessionDir()
    {
        try {
            $base = '';
            if (function_exists('runtime_path')) {
                $base = (string) runtime_path();
            } elseif (function_exists('app')) {
                $base = (string) app()->getRuntimePath();
            }
            if ($base === '') {
                return;
            }
            $dir = rtrim($base, '/\\') . DIRECTORY_SEPARATOR . 'session';
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
        } catch (\Throwable $e) {
        }
    }

    /** 按当前会话身份签发令牌 */
    private static function issueToken()
    {
        $secret = self::secret();
        if ($secret === '') {
            // 通讯密钥尚未生成时无法签名，退化为只走会话通道
            return false;
        }

        $role = Session::has('admin') ? 'admin' : 'user';
        $uid  = (int) Session::get('uid');
        $name = (string) Session::get('uname');

        if ($role === 'user' && $uid <= 0) {
            return false;
        }

        $payload = array(
            'r' => $role,
            'u' => $uid,
            'n' => $name,
            'e' => time() + self::TTL,
        );
        if ($role === 'admin') {
            // 绑定当前后台密码指纹：改密后旧令牌立即失效
            $payload['p'] = self::adminFingerprint();
        }

        $body  = self::b64encode(json_encode($payload));
        $token = $body . '.' . self::sign($body, $secret);

        if (!headers_sent()) {
            setcookie(self::TOKEN, $token, time() + self::TTL, '/', '', false, false);
        }

        return $token;
    }

    /** 校验令牌并回填会话内存（不写文件） */
    private static function restoreFromToken($token)
    {
        $secret = self::secret();
        if ($secret === '') {
            return false;
        }

        $pos = strrpos($token, '.');
        if ($pos === false) {
            return false;
        }
        $body = substr($token, 0, $pos);
        $sig  = substr($token, $pos + 1);
        if ($body === '' || $sig === '') {
            return false;
        }
        if (!hash_equals(self::sign($body, $secret), $sig)) {
            return false;
        }

        $raw = base64_decode(strtr($body, '-_', '+/'), true);
        if ($raw === false) {
            return false;
        }
        $d = json_decode($raw, true);
        if (!is_array($d) || !isset($d['e']) || (int) $d['e'] < time()) {
            return false;
        }

        $role = isset($d['r']) ? (string) $d['r'] : '';
        $name = isset($d['n']) ? (string) $d['n'] : '';

        // ---- 管理员 ----
        if ($role === 'admin') {
            $admin = self::adminName();
            if ($admin === '' || $name !== $admin) {
                return false;
            }
            $fp = isset($d['p']) ? (string) $d['p'] : '';
            if (!hash_equals(self::adminFingerprint(), $fp)) {
                return false;
            }
            Session::set('admin', 1);
            Session::set('role', 'admin');
            Session::set('uid', 0);
            Session::set('uname', $admin);
            return true;
        }

        // ---- 普通用户 ----
        // 只回填 uid，账号状态（禁用 / 删除）仍由各接口查库判定
        $uid = isset($d['u']) ? (int) $d['u'] : 0;
        if ($role === 'user' && $uid > 0) {
            Session::delete('admin');
            Session::set('uid', $uid);
            Session::set('role', 'user');
            Session::set('uname', $name);
            return true;
        }

        return false;
    }

    private static function b64encode($raw)
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    private static function sign($body, $secret)
    {
        return md5('vmq.sess|' . $body . '|' . $secret);
    }

    private static function setting($key)
    {
        try {
            $row = Db::name('setting')->where('vkey', $key)->find();
            return $row ? (string) $row['vvalue'] : '';
        } catch (\Throwable $e) {
            return '';
        }
    }

    /** 签名密钥：复用通讯密钥（每站唯一，管理员可重置） */
    private static function secret()
    {
        $k = trim(self::setting('key'));
        if ($k !== '') {
            return $k;
        }

        // 首次使用时自动生成，避免「密钥还没生成 → 令牌不可用 → 登录态只能
        // 依赖会话文件」的鸡生蛋问题（后台系统设置里也有同样的生成逻辑）
        try {
            $new = md5(uniqid((string) mt_rand(), true) . microtime(true));
            $exists = Db::name('setting')->where('vkey', 'key')->find();
            if ($exists) {
                Db::name('setting')->where('vkey', 'key')->update(array('vvalue' => $new));
            } else {
                Db::name('setting')->insert(array('vkey' => 'key', 'vvalue' => $new));
            }
            return $new;
        } catch (\Throwable $e) {
            return '';
        }
    }

    private static function adminName()
    {
        return trim(self::setting('user'));
    }

    /** 后台密码指纹，用于让旧令牌随改密失效 */
    private static function adminFingerprint()
    {
        return substr(md5(self::setting('pass')), 0, 10);
    }
}
