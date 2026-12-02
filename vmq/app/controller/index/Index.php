<?php
namespace app\controller\index;

use think\facade\Db;
use think\facade\Session;
use think\facade\Request;
use think\facade\Config;
use app\service\UserCenter;
use app\service\SessionBridge;

class Index
{
    public function __construct()
    {
        // 检查tmp_price表是否存在，如果不存在则创建
        try {
            $__tmpTable = (string)Config::get('database.connections.mysql.prefix') . 'tmp_price';
            $exists = Db::query("SHOW TABLES LIKE '" . $__tmpTable . "'");
            if (empty($exists)) {
                Db::execute("CREATE TABLE `" . $__tmpTable . "` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `price` varchar(255) NOT NULL,
                    `oid` varchar(255) NOT NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `price` (`price`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
            }
        } catch (\Exception $e) {
            // 处理创建表异常
        }

        // 多用户相关表 / 字段 / 默认参数（首次访问自动补建）
        UserCenter::ensure();
    }

    public function index()
    {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>存在搭建问题</title>
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="format-detection" content="telephone=no">
</head>
<body class="body">
<div style="padding: 15px;color: red;">
    <h1 style="text-align: center">检测到默认文档未设定成index.html</h1><br><br>
    <h1 style="text-align: center">请在宝塔面板-网站-设置-默认文档->将index.html放到第一行并保存！</h1><br><br>
</div>
</body>
</html>
';
    }

    // 关闭超时订单
    public function closeEndOrder()
    {
        // 将超过5分钟未支付的订单设置为已关闭
        $time = time() - 300; // 5分钟前的时间戳
        $orders = Db::name("pay_order")
            ->where("state", 0)
            ->where("create_date", "<", $time)
            ->select();
            
        foreach($orders as $order) {
            // 更新订单状态
            Db::name("pay_order")
                ->where("order_id", $order['order_id'])
                ->update(["state" => -1, "close_date" => time()]);
                
            // 删除对应的tmp_price记录
            Db::name("tmp_price")
                ->where("oid", $order['order_id'])
                ->delete();
        }
        
        // 关闭超时未支付的续费订单
        if (UserCenter::cap('renew')) {
            $renews = Db::name("renew_order")
                ->where("state", 0)
                ->where("create_time", "<", $time)
                ->select();
            foreach ($renews as $renew) {
                Db::name("renew_order")->where("id", $renew['id'])->update(["state" => -1]);
                Db::name("tmp_price")->where("oid", $renew['order_id'])->delete();
            }
        }

        // 清理孤立的tmp_price记录（普通订单与续费订单都算有效占用）
        $hasRenew = UserCenter::cap('renew');
        $tmpPrices = Db::name("tmp_price")->select();
        foreach($tmpPrices as $tmp) {
            $exists = Db::name("pay_order")->where("order_id", $tmp['oid'])->find();
            if (!$exists && $hasRenew) {
                $exists = Db::name("renew_order")->where("order_id", $tmp['oid'])->find();
            }
            if (!$exists) {
                Db::name("tmp_price")->where("oid", $tmp['oid'])->delete();
            }
        }
        
        return true;
    }

    // 工具函数，供业务调用
    public function getReturn($code = 1, $msg = "成功", $data = null)
    {
        return ["code" => $code, "msg" => $msg, "data" => $data];
    }

    // 专门用于前端环境检测的接口
    public function getReturnApi()
    {
        return json($this->getReturn());
    }

    /**
     * 登录（管理员与普通用户共用同一个入口）
     *
     * 分流规则：
     *   1. 账号等于 vmq_setting.user 且密码匹配 → 管理员
     *   2. 否则查 vmq_user 表 → 普通用户
     * 注意：到期用户仍允许登录，否则无法自助续费；
     *       只有被显式禁用的账号才拒绝。
     */
    public function login()
    {
        $user = trim((string) Request::param('user', ''));
        $pass = (string) Request::param('pass', '');
        if ($user === '' || $pass === '') {
            return json($this->getReturn(-1, "请输入账号和密码"));
        }

        UserCenter::ensure();

        // ---- 1. 管理员 ----
        $adminRow = Db::name("setting")->where("vkey", "user")->find();
        $passRow  = Db::name("setting")->where("vkey", "pass")->find();
        $adminName = $adminRow ? (string) $adminRow['vvalue'] : '';
        $adminPwd  = $passRow ? (string) $passRow['vvalue'] : '';
        if ($adminName !== '' && strcasecmp($user, $adminName) === 0) {
            $ok = ($adminPwd !== '' && hash_equals($adminPwd, $pass));
            if (!$ok && strlen($adminPwd) > 55) {
                // 兼容把后台密码存成哈希的情况
                $ok = password_verify($pass, $adminPwd);
            }
            if ($ok) {
                SessionBridge::attach();
                Session::set("admin", 1);
                Session::set("role", "admin");
                Session::set("uid", 0);
                Session::set("uname", $adminName);
                SessionBridge::persist();

                return json($this->getReturn(1, "登录成功", array(
                    "role"     => "admin",
                    "username" => $adminName,
                )));
            }
            return json($this->getReturn(-1, "账号或密码错误"));
        }

        // ---- 2. 普通用户 ----
        if (UserCenter::cap('user')) {
            $row = UserCenter::findByName($user);
            if ($row && password_verify($pass, (string) $row['password'])) {
                if ((int) $row['status'] !== 1) {
                    return json($this->getReturn(-1, "该账号已被禁用，请联系管理员"));
                }
                Db::name("user")->where("id", $row['id'])->update(array("last_login" => time()));

                SessionBridge::attach();
                Session::delete("admin"); // 同一浏览器切换身份时不残留管理员标记
                Session::set("uid", (int) $row['id']);
                Session::set("role", "user");
                Session::set("uname", (string) $row['username']);
                SessionBridge::persist();

                return json($this->getReturn(1, "登录成功", array(
                    "role"       => "user",
                    "username"   => $row['username'],
                    "expireText" => UserCenter::dateText($row['expire_time']),
                    "daysLeft"   => UserCenter::daysLeft($row['expire_time']),
                    "expired"    => UserCenter::isExpired($row['expire_time']),
                )));
            }
        }

        return json($this->getReturn(-1, "账号或密码错误"));
    }

    /**
     * 注册（普通用户）
     * 默认赠送试用期，天数由后台「试用天数」控制
     */
    public function register()
    {
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户功能暂不可用：数据表创建失败，请联系管理员"));
        }
        if (!UserCenter::allowRegister()) {
            return json($this->getReturn(-1, "暂未开放注册，请联系管理员"));
        }

        $username  = trim((string) Request::param('username', ''));
        $password  = (string) Request::param('password', '');
        $password2 = (string) Request::param('password2', '');
        if ($password2 === '') {
            $password2 = $password;
        }

        if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,19}$/', $username)) {
            return json($this->getReturn(-1, "账号需为 3-20 位，字母开头，只能包含字母、数字、下划线"));
        }
        // 管理员账号名（含 admin）永久保留，不允许注册
        if (UserCenter::isReservedName($username)) {
            return json($this->getReturn(-1, "该账号名已被保留，请更换"));
        }
        if (strlen($password) < 6) {
            return json($this->getReturn(-1, "密码至少 6 位"));
        }
        if (strlen($password) > 64) {
            return json($this->getReturn(-1, "密码不能超过 64 位"));
        }
        if ($password !== $password2) {
            return json($this->getReturn(-1, "两次输入的密码不一致"));
        }
        if (UserCenter::findByName($username)) {
            return json($this->getReturn(-1, "该账号已被注册"));
        }

        $now = time();
        $trialDays = UserCenter::trialDays();
        $expire = $now + $trialDays * 86400;

        try {
            $uid = Db::name("user")->insertGetId(array(
                'username'    => $username,
                'password'    => password_hash($password, PASSWORD_DEFAULT),
                'api_key'     => UserCenter::newApiKey($username),
                'wxpay'       => '',
                'zfbpay'      => '',
                'status'      => 1,
                'expire_time' => $expire,
                'create_time' => $now,
                'last_login'  => $now,
                'lastheart'   => 0,
                'lastpay'     => 0,
                'jkstate'     => -1,
                'remark'      => '自助注册',
            ));
        } catch (\Throwable $e) {
            return json($this->getReturn(-1, "注册失败，请稍后重试"));
        }
        if (!$uid) {
            return json($this->getReturn(-1, "注册失败，请稍后重试"));
        }

        SessionBridge::attach();
        Session::delete("admin");
        Session::set("uid", (int) $uid);
        Session::set("role", "user");
        Session::set("uname", $username);
        SessionBridge::persist();

        return json($this->getReturn(1, "注册成功，已赠送 " . $trialDays . " 天试用期", array(
            "role"       => "user",
            "uid"        => (int) $uid,
            "username"   => $username,
            "trialDays"  => $trialDays,
            "expireText" => UserCenter::dateText($expire),
        )));
    }

    /** 退出登录：清空会话并过期 Cookie，确保登录页不会再自动跳回后台 */
    public function logout()
    {
        SessionBridge::destroy();
        return json($this->getReturn(1, "已退出"));
    }

    /** 当前登录身份（供页面首屏判断角色） */
    public function me()
    {
        SessionBridge::attach();

        if (Session::has("admin")) {
            return json($this->getReturn(1, "已登录", array(
                "role"     => "admin",
                "uid"      => 0,
                "username" => (string) Session::get("uname"),
            )));
        }

        $uid = (int) Session::get("uid");
        if ($uid > 0 && UserCenter::cap('user')) {
            $u = Db::name("user")->where("id", $uid)->find();
            if ($u) {
                return json($this->getReturn(1, "已登录", array(
                    "role"       => "user",
                    "uid"        => (int) $u['id'],
                    "username"   => $u['username'],
                    "status"     => (int) $u['status'],
                    "expireTime" => (int) $u['expire_time'],
                    "expireText" => UserCenter::dateText($u['expire_time']),
                    "daysLeft"   => UserCenter::daysLeft($u['expire_time']),
                    "expired"    => UserCenter::isExpired($u['expire_time']),
                )));
            }
            Session::delete("uid");
        }

        return json($this->getReturn(-1, "没有登录"));
    }

    /** 后台菜单（按角色下发，普通用户不含「用户管理」） */
    public function getMenu()
    {
        SessionBridge::attach();

        $isAdmin = Session::has("admin");
        $isUser  = false;
        $uid = (int) Session::get("uid");
        if (!$isAdmin && $uid > 0 && UserCenter::cap('user')) {
            $u = Db::name("user")->where("id", $uid)->find();
            if ($u && (int) $u['status'] === 1) {
                $isUser = true;
            }
        }
        if (!$isAdmin && !$isUser) {
            return json($this->getReturn(-1, "没有登录"));
        }

        $menu = array(
            array(
                "name" => "系统设置",
                "type" => "url",
                "url" => "admin/setting.html",
            ),
            array(
                "name" => "监控端设置",
                "type" => "url",
                "url" => "admin/jk.html",
            ),
            array(
                "name" => "微信二维码",
                "type" => "menu",
                "node" => array(
                    array(
                        "name" => "添加",
                        "type" => "url",
                        "url" => "admin/addwxqrcode.html",
                    ),
                    array(
                        "name" => "管理",
                        "type" => "url",
                        "url" => "admin/wxqrcodelist.html",
                    )
                ),
            ), array(
                "name" => "支付宝二维码",
                "type" => "menu",
                "node" => array(
                    array(
                        "name" => "添加",
                        "type" => "url",
                        "url" => "admin/addzfbqrcode.html",
                    ),
                    array(
                        "name" => "管理",
                        "type" => "url",
                        "url" => "admin/zfbqrcodelist.html",
                    )
                ),
            ), array(
                "name" => "订单列表",
                "type" => "url",
                "url" => "admin/orderlist.html",
            ),
        );

        // 用户管理仅管理员可见
        if ($isAdmin) {
            $menu[] = array(
                "name" => "用户管理",
                "type" => "url",
                "url" => "admin/users.html",
            );
        }

        $menu[] = array(
            "name" => "续费记录",
            "type" => "url",
            "url" => "admin/renewlist.html",
        );
        $menu[] = array(
            "name" => "Api说明",
            "type" => "url",
            "url" => "api.html",
        );

        // 确保返回正确的JSON格式
        return json($menu);
    }

    //创建订单
    public function createOrder()
    {
        $this->closeEndOrder();

        $payId = Request::param('payId');
        if (!$payId || $payId == "") {
            return json($this->getReturn(-1, "请传入商户订单号"));
        }
        $type = Request::param('type');
        if (!$type || $type == "") {
            return json($this->getReturn(-1, "请传入支付方式=>1|微信 2|支付宝"));
        }
        if ($type != 1 && $type != 2) {
            return json($this->getReturn(-1, "支付方式错误=>1|微信 2|支付宝"));
        }

        $price = Request::param('price');
        if (!$price || $price == "") {
            return json($this->getReturn(-1, "请传入订单金额"));
        }
        if ($price <= 0) {
            return json($this->getReturn(-1, "订单金额必须大于0"));
        }

        $sign = Request::param('sign');
        if (!$sign || $sign == "") {
            return json($this->getReturn(-1, "请传入签名"));
        }

        $isHtml = Request::param('isHtml');
        if (!$isHtml || $isHtml == "") {
            $isHtml = 0;
        }
        $param = Request::param('param');
        if (!$param) {
            $param = "";
        }

        $res = Db::name("setting")->where("vkey", "key")->find();
        $masterKey = $res ? (string) $res['vvalue'] : '';

        // 订单归属判定：管理员（user_id=0）或某个注册用户
        $ownerErr = '';
        $owner = $this->resolveOrderOwner($payId, $param, $type, $price, $sign, $masterKey, $ownerErr);
        if (!$owner) {
            return json($this->getReturn(-1, $ownerErr !== '' ? $ownerErr : "签名错误"));
        }
        $key = $owner['key'];
        $userId = $owner['user_id'];
        $ownerUser = $owner['user'];

        if ($ownerUser) {
            // 注册用户：校验状态 / 有效期 / 监控端在线
            if ((int) $ownerUser['status'] !== 1) {
                return json($this->getReturn(-1, "账户已被禁用，请联系管理员"));
            }
            if ((int) $ownerUser['expire_time'] <= time()) {
                return json($this->getReturn(-2, "账户已到期，请登录用户中心续费"));
            }
            if ((int) $ownerUser['jkstate'] !== 1) {
                return json($this->getReturn(-1, "监控端未在线：请先运行监控端并保持监听，通讯密钥需与用户中心一致"));
            }
        } else {
            $jkRow = Db::name("setting")->where("vkey", "jkstate")->find();
            if (!$jkRow || (string) $jkRow['vvalue'] !== "1") {
                return json($this->getReturn(-1, "监控端状态异常，请检查"));
            }
        }

        if (Request::param('notifyUrl')) {
            $notify_url = Request::param('notifyUrl');
        } else if ($ownerUser) {
            // 注册用户默认使用「系统设置」里自己填写的异步回调
            $notify_url = (string) UserCenter::userSetting($userId, 'notifyUrl', '');
        } else {
            $res = Db::name("setting")->where("vkey", "notifyUrl")->find();
            $notify_url = $res ? $res['vvalue'] : '';
        }

        if (Request::param('returnUrl')) {
            $return_url = Request::param('returnUrl');
        } else if ($ownerUser) {
            // 注册用户默认使用自己填写的同步回调
            $return_url = (string) UserCenter::userSetting($userId, 'returnUrl', '');
        } else {
            $res = Db::name("setting")->where("vkey", "returnUrl")->find();
            $return_url = $res ? $res['vvalue'] : '';
        }

        $reallyPrice = bcmul($price ,100);

        $payQf = Db::name("setting")->where("vkey", "payQf")->find();
        $payQf = $payQf['vvalue'];

        // 生成订单号
        $orderId = date("YmdHms") . rand(1, 9) . rand(1, 9) . rand(1, 9) . rand(1, 9);

        // 使用tmp_price表避免金额冲突
        $ok = false;
        for ($i = 0; $i < 10; $i++) {
            $tmpPrice = $reallyPrice . "-" . $type;

            try {
                $row = Db::execute("INSERT IGNORE INTO `" . (string)Config::get('database.connections.mysql.prefix') . "tmp_price` (price,oid) VALUES ('" . $tmpPrice . "','".$orderId."')");
                if ($row) {
                    $ok = true;
                    break;
                }
            } catch (\Exception $e) {
                // 处理异常情况
            }
            
            // 根据配置微调价格
            if ($payQf == 1) {
                $reallyPrice++;
            } else if ($payQf == 2) {
                $reallyPrice--;
            }
        }

        if (!$ok) {
            return json($this->getReturn(-1, "订单超出负荷，请稍后重试"));
        }

        // 将分转换回元
        $reallyPrice = bcdiv($reallyPrice, 100, 2);

        // 获取支付URL：注册用户用自己的收款码，管理员用系统设置里的
        if ($ownerUser) {
            $payUrl = $type == 1 ? (string) $ownerUser['wxpay'] : (string) $ownerUser['zfbpay'];
        } else {
            $payUrlRow = Db::name("setting")->where("vkey", $type == 1 ? "wxpay" : "zfbpay")->find();
            $payUrl = $payUrlRow ? (string) $payUrlRow['vvalue'] : '';
        }

        // 检查URL是否为空，而不是检查是否等于"1"
        if ($payUrl == "") {
            if ($type == 1) {
                return json($this->getReturn(-1, "微信支付未配置"));
            } else {
                return json($this->getReturn(-1, "支付宝支付未配置"));
            }
        }

        // 同一账号下商户订单号不可重复（不同账号之间互不影响）
        $hasUserCol = UserCenter::cap('orderUserId');
        $dupQuery = Db::name("pay_order")->where("pay_id", $payId);
        if ($hasUserCol) {
            $dupQuery->where("user_id", $userId);
        }
        $order = $dupQuery->find();
        if ($order) {
            return json($this->getReturn(-1, "订单号已存在"));
        }

        // 尝试查找匹配的二维码，如果找到则使用，否则使用默认URL
        // 注意：固定金额二维码是「注册用户」专属功能，管理员（user_id=0）只用系统设置里的收款码。
        // 历史数据中 user_id=0 同时代表「管理员」与「未归属」，若管理员参与匹配，
        // 会命中他人上传的码并覆盖平台收款码，导致平台订单的款项进入他人账户。
        $isAuto = 1; // 默认为自动模式，使用上面取到的URL
        if ($userId > 0 && UserCenter::cap('qrcodeUserId')) {
            $_payUrl = Db::name("pay_qrcode")
                ->where("price", $reallyPrice)
                ->where("type", $type)
                ->where("user_id", $userId)
                ->order("id", "desc")
                ->find();
            if ($_payUrl) {
                $payUrl = $_payUrl['pay_url'];
                $isAuto = 0; // 使用二维码表中的URL
            }
        }

        // 插入订单数据
        $orderData = [
            "order_id" => $orderId,
            "pay_id" => $payId,
            "type" => $type,
            "price" => $price,
            "really_price" => $reallyPrice,
            "param" => $param,
            "notify_url" => $notify_url,
            "return_url" => $return_url,
            "pay_url" => $payUrl, // 保存支付URL
            "is_auto" => $isAuto, // 保存是否自动模式
            "state" => 0,
            "create_date" => time(),
            "close_date" => 0, // 添加close_date默认值
            "pay_date" => 0 // 添加pay_date默认值
        ];
        if ($hasUserCol) {
            $orderData["user_id"] = $userId;
        }
        Db::name("pay_order")->insert($orderData);

        // 根据是否为HTML模式返回不同的响应
        if ($isHtml == 1) {
            echo "<script>window.location.href = 'payPage/pay.html?orderId=" . $orderId . "'</script>";
            exit;
        } else {
            $timeOut = $this->closeMinutes($userId);
            $data = [
                "payId" => $payId,
                "orderId" => $orderId,
                "payType" => $type,
                "price" => $price,
                "reallyPrice" => $reallyPrice,
                "payUrl" => $payUrl,
                "isAuto" => $isAuto,
                "state" => 0,
                "timeOut" => $timeOut,
                "date" => time()
            ];
            return json($this->getReturn(1, "成功", $data));
        }
    }

    /**
     * 判定订单归属
     *
     * 解析顺序：
     *   1. 显式传了 userKey / ukey → 直接按该密钥找用户（不做全局扫描）
     *   2. 用管理员密钥验签通过 → 管理员订单（user_id = 0）
     *   3. 遍历注册用户的 api_key 验签 → 命中即该用户的订单
     *
     * @return array|null ['user'=>array|null, 'user_id'=>int, 'key'=>string]
     */
    private function resolveOrderOwner($payId, $param, $type, $price, $sign, $masterKey, &$err)
    {
        $err = '';
        $base = $payId . $param . $type . $price;
        $bases = array(
            $base,
            trim((string) $payId) . trim((string) $param) . trim((string) $type) . trim((string) $price),
        );
        $signLc = strtolower(trim((string) $sign));

        // 多用户表不可用时（例如建表权限不足）退化为单管理员模式
        if (!UserCenter::cap('user')) {
            foreach ($bases as $b) {
                if ($masterKey !== '' && $signLc !== '' && strtolower(md5($b . $masterKey)) === $signLc) {
                    return array('user' => null, 'user_id' => 0, 'key' => $masterKey);
                }
            }
            $err = '签名错误';
            return null;
        }

        $userKeyParam = trim((string) Request::param('userKey', ''));
        if ($userKeyParam === '') {
            $userKeyParam = trim((string) Request::param('ukey', ''));
        }

        if ($userKeyParam !== '') {
            $user = UserCenter::findByKey($userKeyParam);
            if (!$user) {
                $err = '用户密钥无效';
                return null;
            }
            $matched = false;
            foreach ($bases as $b) {
                if (strtolower(md5($b . $user['api_key'])) === $signLc) {
                    $matched = true;
                    break;
                }
            }
            if (!$matched) {
                $err = '签名错误';
                return null;
            }
            return array('user' => $user, 'user_id' => (int) $user['id'], 'key' => (string) $user['api_key']);
        }

        foreach ($bases as $b) {
            // 空密钥不参与验签：否则 md5(参数+空串) 谁都能算出来
            if ($masterKey !== '' && $signLc !== '' && strtolower(md5($b . $masterKey)) === $signLc) {
                return array('user' => null, 'user_id' => 0, 'key' => $masterKey);
            }
        }

        $user = UserCenter::matchBySign($bases, $signLc);
        if ($user) {
            return array('user' => $user, 'user_id' => (int) $user['id'], 'key' => (string) $user['api_key']);
        }

        $err = '签名错误';
        return null;
    }

    /**
     * 订单有效期（分钟）
     * 注册用户使用自己配置的值，未配置则回落到平台值
     */
    private function closeMinutes($userId)
    {
        $uid = (int) $userId;
        if ($uid > 0) {
            $v = (int) UserCenter::userSetting($uid, 'close', 0);
            if ($v > 0) {
                return $v;
            }
        }
        $row = Db::name("setting")->where("vkey", "close")->find();
        $v = $row ? (int) $row['vvalue'] : 0;
        return $v > 0 ? $v : 5;
    }

    /**
     * 订单对应的通讯密钥（回调签名用）
     */
    private function orderKey($order)
    {
        $uid = isset($order['user_id']) ? (int) $order['user_id'] : 0;
        if ($uid > 0) {
            $user = Db::name("user")->where("id", $uid)->find();
            if ($user && (string) $user['api_key'] !== '') {
                return (string) $user['api_key'];
            }
        }
        $row = Db::name("setting")->where("vkey", "key")->find();
        return $row ? (string) $row['vvalue'] : '';
    }

    /**
     * 监控端心跳接口
     * 管理员密钥 → 更新系统状态；用户密钥 → 更新该用户的状态
     */
    public function appHeart()
    {
        $t = (string) Request::param('t', '');
        $sign = strtolower(trim((string) Request::param('sign', '')));
        if ($t === '' || $sign === '') {
            return json($this->getReturn(-1, "缺少必要参数"));
        }

        $dbKey = Db::name("setting")->where("vkey", "key")->find();
        $key = $dbKey ? (string) $dbKey['vvalue'] : '';

        $bases = array($t, trim($t));
        $masterOk = false;
        foreach ($bases as $b) {
            if ($key !== '' && strtolower(md5($b . $key)) === $sign) {
                $masterOk = true;
                break;
            }
        }
        if ($masterOk) {
            Db::name("setting")->where("vkey", "lastheart")->update(["vvalue" => time()]);
            Db::name("setting")->where("vkey", "jkstate")->update(["vvalue" => "1"]);
            return json($this->getReturn());
        }

        $user = UserCenter::matchBySign($bases, $sign);
        if (!$user) {
            return json($this->getReturn(-1, "密钥错误---请检查配置数据！"));
        }

        Db::name("user")->where("id", $user['id'])->update([
            "lastheart" => time(),
            "jkstate"   => 1,
        ]);

        return json($this->getReturn());
    }
    
    /**
     * 监控端推送订单状态
     */
    public function appPush()
    {
        // 关闭超时订单
        $this->closeEndOrder();

        // 获取必要参数，优先从POST获取，其次GET，再从RAW请求体解析
        $t = $this->getParam('t');
        $type = $this->getParam('type');
        $price = $this->getParam('price');
        $sign = $this->getParam('sign');

        if (!$t || !$type || !$price || !$sign) {
            return json($this->getReturn(-1, "缺少必要参数"));
        }

        $signLc = strtolower(trim((string) $sign));
        // 监控端不同版本可能分别对参数做过 trim，两种拼接都接受
        $signBases = array(
            (string) $type . (string) $price . (string) $t,
            trim((string) $type) . trim((string) $price) . trim((string) $t),
        );

        $res2 = Db::name("setting")->where("vkey", "key")->find();
        $masterKey = $res2 ? (string) $res2['vvalue'] : '';

        // 密钥归属：管理员（平台收款）或某个注册用户（个人收款）
        $ownerUser = null;
        $masterOk = false;
        foreach ($signBases as $b) {
            if ($masterKey !== '' && $signLc !== '' && strtolower(md5($b . $masterKey)) === $signLc) {
                $masterOk = true;
                break;
            }
        }
        if (!$masterOk) {
            $ownerUser = UserCenter::matchBySign($signBases, $signLc);
            if (!$ownerUser) {
                return json($this->getReturn(-1, "签名校验不通过"));
            }
        }
        $ownerId = $ownerUser ? (int) $ownerUser['id'] : 0;
        $ownerKey = $ownerUser ? (string) $ownerUser['api_key'] : $masterKey;

        // 更新最后支付时间
        if ($ownerUser) {
            Db::name("user")->where("id", $ownerId)->update(["lastpay" => time()]);
        } else {
            Db::name("setting")->where("vkey", "lastpay")->update(["vvalue" => time()]);
        }

        // 平台收到的款项优先匹配续费订单（续费款进入管理员收款账户）
        if ($ownerUser === null && UserCenter::cap('renew')) {
            $renew = Db::name("renew_order")
                ->where("really_price", $price)
                ->where("state", 0)
                ->where("type", $type)
                ->order("id", "asc")
                ->find();
            if ($renew) {
                UserCenter::markRenewPaid($renew, 'monitor');
                return json($this->getReturn(1, "续费成功"));
            }
        }

        // 查找匹配的订单（同一账号内的订单才可比对）
        $orderQuery = Db::name("pay_order")
            ->where("really_price", $price)
            ->where("state", 0)
            ->where("type", $type);
        if (UserCenter::cap('orderUserId')) {
            $orderQuery->where("user_id", $ownerId);
        }
        $res = $orderQuery->find();

        // 如果没有找到匹配订单
        if (!$res) {
            try {
                // 无匹配订单时记录为无订单转账
                $data = [
                    "close_date" => 0,
                    "create_date" => time(),
                    "is_auto" => 0,
                    "notify_url" => "",
                    "order_id" => "无订单转账-" . time(),  // 添加时间戳避免重复
                    "param" => "无订单转账",
                    "pay_date" => 0,
                    "pay_id" => "无订单转账-" . time(),  // 添加时间戳避免重复
                    "pay_url" => "",
                    "price" => $price,
                    "really_price" => $price,
                    "return_url" => "",
                    "state" => 1,
                    "type" => $type
                ];
                if (UserCenter::cap('orderUserId')) {
                    $data["user_id"] = $ownerId;
                }

                Db::name("pay_order")->insert($data);

                // 向客户端返回成功，但明确指出是无订单转账
                return json($this->getReturn(1, "无匹配订单，已记录为无订单转账"));
            } catch (\Exception $e) {
                // 返回错误信息给客户端
                return json($this->getReturn(-1, "记录无订单转账失败"));
            }
        }

        // 到这里说明已找到匹配订单，立即响应给客户端，避免连接超时
        // 这是关键：即发即弃（fire-and-forget）模式
        $this->asyncResponse($this->getReturn(1, "成功"));

        try {
            // 删除临时价格记录
            Db::name("tmp_price")
                ->where("oid", $res['order_id'])
                ->delete();

            // 更新订单状态
            Db::name("pay_order")->where("id", $res['id'])->update([
                "state" => 1,
                "pay_date" => time(),
                "close_date" => time()
            ]);

            // 准备通知参数（签名密钥跟随订单归属账号）
            $url = trim((string) $res['notify_url']);
            if ($url === '') {
                // 未配置回调地址的订单只标记支付，不再请求空地址
                return;
            }

            $p = "payId=".$res['pay_id']."&param=".$res['param']."&type=".$res['type']."&price=".$res['price']."&reallyPrice=".$res['really_price'];
            $signStr = $res['pay_id'].$res['param'].$res['type'].$res['price'].$res['really_price'].$ownerKey;
            $p = $p . "&sign=".md5($signStr);

            // 构建完整URL
            if (strpos($url, "?") === false) {
                $url = $url."?".$p;
            } else {
                $url = $url."&".$p;
            }

            // 发送通知
            $re = $this->getCurl($url);

            if (trim((string) $re) != "success") {
                // 通知失败时标记订单状态为2
                Db::name("pay_order")->where("id", $res['id'])->update(["state" => 2]);
            }

            // 异步模式下不返回任何内容
            return;
        } catch (\Exception $e) {
            // 异步模式下不返回任何错误信息，因为已经先返回成功了
            return;
        }
    }
    
    /**
     * 从请求中获取参数，优先POST，其次GET，再解析请求体
     */
    private function getParam($name)
    {
        // 优先从POST获取
        $value = Request::post($name);
        if ($value !== null) {
            return $value;
        }
        
        // 其次从GET获取
        $value = Request::get($name);
        if ($value !== null) {
            return $value;
        }
        
        // 最后尝试从原始请求体解析
        $raw = file_get_contents("php://input");
        $data = [];
        parse_str($raw, $data);
        return $data[$name] ?? null;
    }

    /**
     * 发送HTTP请求
     */
    private function getCurl($url, $post = 0, $cookie = 0, $header = 0, $nobaody = 0)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);  // 与原版保持一致，最大超时时间为60秒
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        if ($post) {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        }
        if ($header) {
            curl_setopt($ch, CURLOPT_HEADER, true);
        }
        if ($cookie) {
            curl_setopt($ch, CURLOPT_COOKIE, $cookie);
        }
        if ($nobaody) {
            curl_setopt($ch, CURLOPT_NOBODY, 1);
        }
        
        // 开启gzip压缩支持，与原版5.1代码保持一致
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        // 执行请求
        $ret = curl_exec($ch);
        
        curl_close($ch);
        return $ret;
    }
    
    /**
     * 异步响应，先返回结果给客户端，然后继续执行后续代码
     * 这可以避免"Software caused connection abort"错误
     * 
     * 特别为App端的请求优化，确保App能在短时间内收到响应，
     * 而服务端可以继续处理后续任务（如商户通知等）
     */
    private function asyncResponse($data)
    {
        try {
            // 发送数据
            if (is_array($data)) {
                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                echo $data;
            }
            
            // 确保所有输出缓冲区都被刷新
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
            
            // 在不同环境下选择合适的方法结束请求并继续处理
            if (function_exists('fastcgi_finish_request')) {
                // 最佳选择：PHP-FPM环境
                fastcgi_finish_request();
            } else {
                // 关闭会话写入，释放会话锁
                if (session_id()) {
                    session_write_close();
                }
                
                // 在某些服务器环境下，可能需要忽略客户端断开连接
                ignore_user_abort(true);
            }
        } catch (\Exception $e) {
            // 尝试确保响应已发送
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
        }
    }

    /**
     * 获取订单信息
     */
    public function getOrder()
    {
        $res = Db::name("pay_order")->where("order_id", Request::param("orderId"))->find();
        if ($res){
            $timeOut = $this->closeMinutes(isset($res['user_id']) ? (int) $res['user_id'] : 0);

            $data = array(
                "payId" => $res['pay_id'],
                "orderId" => $res['order_id'],
                "payType" => $res['type'],
                "price" => $res['price'],
                "reallyPrice" => $res['really_price'],
                "payUrl" => $res['pay_url'],
                "isAuto" => $res['is_auto'],
                "state" => $res['state'],
                "timeOut" => $timeOut,
                "date" => $res['create_date']
            );
            return json($this->getReturn(1, "成功", $data));
        }else{
            return json($this->getReturn(-1, "云端订单编号不存在"));
        }
    }
    
    /**
     * 查询订单状态
     */
    public function checkOrder()
    {
        $orderId = Request::param("orderId");
        if (!$orderId) {
            return json($this->getReturn(-1, "订单ID不能为空"));
        }
        
        // 查询订单
        $res = Db::name("pay_order")->where("order_id", $orderId)->find();
        
        if (!$res) {
            return json($this->getReturn(-1, "云端订单编号不存在"));
        }
        
        // 检查订单状态
        if ($res['state'] == 0) {
            return json($this->getReturn(-1, "订单未支付"));
        }
        
        if ($res['state'] == -1) {
            return json($this->getReturn(-1, "订单已过期"));
        }
        
        // 获取订单所属账号的密钥
        $key = $this->orderKey($res);
        
        // 格式化价格，保证精度一致
        $res['price'] = number_format($res['price'], 2, ".", "");
        $res['really_price'] = number_format($res['really_price'], 2, ".", "");
        
        // 检查是否有回调URL
        if (empty($res['return_url'])) {
            return json($this->getReturn(1, "订单支付成功，但未设置回调URL"));
        }
        
        // 构建回调参数
        $p = "payId=".$res['pay_id']."&param=".$res['param']."&type=".$res['type']."&price=".$res['price']."&reallyPrice=".$res['really_price'];
        
        // 计算签名
        $sign = $res['pay_id'].$res['param'].$res['type'].$res['price'].$res['really_price'].$key;
        $p = $p . "&sign=".md5($sign);
        
        // 构建完整URL
        $url = $res['return_url'];
        if (strpos($url, "?") === false) {
            $url = $url."?".$p;
        } else {
            $url = $url."&".$p;
        }
        
        // 返回成功和跳转URL
        return json($this->getReturn(1, "成功", $url));
    }

    /**
     * 订单通知
     */
    private function orderNotify($order)
    {
        // 准备通知数据
        $data = [
            'payId' => $order['pay_id'],
            'param' => $order['param'],
            'type' => $order['type'],
            'price' => $order['price'],
            'reallyPrice' => $order['really_price']
        ];
        
        // 获取密钥
        $key = Db::name("setting")->where("vkey", "key")->find();
        
        // 计算签名
        $sign = md5($data['payId'] . $data['param'] . $data['type'] . $data['price'] . $data['reallyPrice'] . $key['vvalue']);
        $data['sign'] = $sign;
        
        // 发送通知
        $notifyResult = $this->getCurl($order['notify_url'], http_build_query($data));
        
        return $notifyResult;
    }
} 