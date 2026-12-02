<?php
namespace app\controller\admin;

use think\facade\Db;
use think\facade\Session;
use think\facade\Request;
use think\facade\Config;
use app\service\QrcodeServer;
use app\service\UserCenter;
use app\service\SessionBridge;
use Zxing\QrReader;

class Index
{
    public function index()
    {
        return '';
    }

    public function getReturn($code = 1,$msg = "成功",$data = null){
        return array("code"=>$code,"msg"=>$msg,"data"=>$data);
    }

    public function getMain(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        $role = $ctx['role'];
        $uid = (int) $ctx['uid'];
        $today = strtotime(date("Y-m-d"), time());

        // 普通用户只看自己的数据；管理员看全站
        $scoped = function () use ($role, $uid) {
            $q = Db::name("pay_order");
            if ($role === 'user' && UserCenter::cap('orderUserId')) {
                $q->where("user_id", $uid);
            }
            return $q;
        };

        $todayOrder = $scoped()
            ->where("create_date", ">=", $today)
            ->where("create_date", "<=", $today + 86400)
            ->count();

        $todaySuccessOrder = $scoped()
            ->where("state", ">=", 1)
            ->where("create_date", ">=", $today)
            ->where("create_date", "<=", $today + 86400)
            ->count();

        $todayCloseOrder = $scoped()
            ->where("state", -1)
            ->where("create_date", ">=", $today)
            ->where("create_date", "<=", $today + 86400)
            ->count();

        $todayMoney = $scoped()
            ->where("state", ">=", 1)
            ->where("create_date", ">=", $today)
            ->where("create_date", "<=", $today + 86400)
            ->sum("price");

        $countOrder = $scoped()->count();
        $countMoney = $scoped()->where("state", ">=", 1)->sum("price");

        // 平台级统计仅管理员需要
        UserCenter::ensure();
        $userCount = 0;
        $todayRenewMoney = 0;
        $countRenewMoney = 0;
        if ($role === 'admin') {
            try {
                $userCount = Db::name("user")->count();
                $todayRenewMoney = Db::name("renew_order")
                    ->where("state", 1)
                    ->where("pay_date", ">=", $today)
                    ->sum("really_price");
                $countRenewMoney = Db::name("renew_order")
                    ->where("state", 1)
                    ->sum("really_price");
            } catch (\Throwable $e) {
            }
        }

        $v = Db::query("SELECT VERSION();");
        $v=$v[0]['VERSION()'];

        if(function_exists("gd_info")) {
            $gd_info = @gd_info();
            $gd = $gd_info["GD Version"];
        }else{
            $gd = '<font color="red">GD库未开启！</font>';
        }

        $data = array(
            "role"               => $role,
            "todayOrder"         => $todayOrder,
            "todaySuccessOrder"  => $todaySuccessOrder,
            "todayCloseOrder"    => $todayCloseOrder,
            "todayMoney"         => round($todayMoney, 2),
            "countOrder"         => $countOrder,
            "countMoney"         => round($countMoney),
            "userCount"          => $userCount,
            "todayRenewMoney"    => round((float) $todayRenewMoney, 2),
            "countRenewMoney"    => round((float) $countRenewMoney, 2),
            "PHP_VERSION"        => PHP_VERSION,
            "PHP_OS"             => PHP_OS,
            "SERVER"             => isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'Unknown',
            "MySql"              => $v,
            "Thinkphp"           => "v".Config::get('app.version'),
            "RunTime"            => $this->sys_uptime(),
            "ver"                => "v".Config::get("app.ver"),
            "gd"                 => $gd,
        );

        if ($role === 'user' && !empty($ctx['user'])) {
            $u = $ctx['user'];
            $data['username']   = $u['username'];
            $data['expireTime'] = (int) $u['expire_time'];
            $data['expireText'] = UserCenter::dateText($u['expire_time']);
            $data['daysLeft']   = UserCenter::daysLeft($u['expire_time']);
            $data['expired']    = UserCenter::isExpired($u['expire_time']);
            $data['renewPrice'] = UserCenter::renewPrice();
            $data['renewMonths']= UserCenter::renewMonths();
        }

        return json($this->getReturn(1, "成功", $data));
    }

    private function sys_uptime() {
        // 在Windows环境下直接返回PHP版本信息
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return 'Windows环境 - PHP ' . PHP_VERSION;
        }
        
        $output='';
        if (false === ($str = @file("/proc/uptime"))) return 'Unknown';
        $str = explode(" ", implode("", $str));
        $str = trim($str[0]);
        $min = $str / 60;
        $hours = $min / 60;
        $days = floor($hours / 24);
        $hours = floor($hours - ($days * 24));
        $min = floor($min - ($days * 60 * 24) - ($hours * 60));
        if ($days !== 0) $output .= $days."天";
        if ($hours !== 0) $output .= $hours."小时";
        if ($min !== 0) $output .= $min."分钟";
        return $output;
    }

    // 通用的Session验证方法
    private function checkAdminSession()
    {
        // SessionBridge 已包含「会话文件 + 签名令牌」两条通道，
        // 此处不再手工 setId 重试：Store::setId 对非 32 位 id 会静默换新，
        // 反复重试只会生成新 id，永远读不到原会话。
        SessionBridge::attach();

        return Session::has("admin");
    }

    /**
     * 当前请求的身份上下文
     *
     * 本站点未启用 SessionInit 中间件，必须先按 Cookie 挂接会话，
     * 否则读到的永远是空会话（会表现为「登录了却提示没有登录」）。
     *
     * @return array|null ['role'=>'admin'|'user','uid'=>int,'name'=>string,'user'=>array|null]
     */
    private function ctx()
    {
        SessionBridge::attach();

        if (Session::has("admin")) {
            return array(
                'role' => 'admin',
                'uid'  => 0,
                'name' => (string) Session::get("uname"),
                'user' => null,
            );
        }

        $uid = (int) Session::get("uid");
        if ($uid <= 0 || !UserCenter::cap('user')) {
            return null;
        }
        $u = Db::name("user")->where("id", $uid)->find();
        if (!$u) {
            Session::delete("uid");
            return null;
        }
        if ((int) $u['status'] !== 1) {
            return null;
        }

        return array(
            'role' => 'user',
            'uid'  => $uid,
            'name' => (string) $u['username'],
            'user' => $u,
        );
    }

    /** 仅普通用户可用（自助类接口） */
    private function requireUser()
    {
        $ctx = $this->ctx();
        if (!$ctx || $ctx['role'] !== 'user') {
            return null;
        }
        return $ctx;
    }

    /**
     * 订单回调/查询所用的通讯密钥
     * 注册用户的订单必须用该用户自己的密钥签名，管理员订单才用平台密钥
     */
    private function orderKey($order)
    {
        $uid = isset($order['user_id']) ? (int) $order['user_id'] : 0;
        if ($uid > 0) {
            $u = Db::name("user")->where("id", $uid)->find();
            if ($u && (string) $u['api_key'] !== '') {
                return (string) $u['api_key'];
            }
        }
        $row = Db::name("setting")->where("vkey", "key")->find();
        return $row ? (string) $row['vvalue'] : '';
    }

    /** 元转分 */
    private function toCents($price)
    {
        if (function_exists('bcmul')) {
            return (int) bcmul((string) $price, '100', 0);
        }
        return (int) round(((float) $price) * 100);
    }

    /** 分转元字符串 */
    private function toYuan($cents)
    {
        return number_format($cents / 100, 2, '.', '');
    }

    public function checkUpdate(){
        if (!$this->checkAdminSession()){
            return json($this->getReturn(-1,"没有登录"));
        }
        
        // 设置超时时间为1秒，避免长时间等待
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://raw.githubusercontent.com/szvone/vmqphp/master/ver");
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1); // 设置超时时间为1秒
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $ver = curl_exec($ch);
        curl_close($ch);
        
        if (!$ver) {
            return json($this->getReturn(0,"检查更新失败，请稍后再试"));
        }
        
        $ver = explode("|",$ver);

        if (sizeof($ver)==2 && $ver[0]!=Config::get("app.ver")){
            return json($this->getReturn(1,"[v".$ver[0]."已于".$ver[1]."发布]","https://github.com/szvone/vmqphp"));
        }else{
            return json($this->getReturn(0,"程序是最新版"));
        }
    }

    /**
     * 系统设置读取
     * 管理员返回平台全量参数；普通用户只返回属于自己的那部分
     */
    /**
     * 安全读取一项平台配置
     * 表中缺少该 vkey 时返回空串，避免 PHP8 对 null 取下标抛 Warning
     * （TP8 会把 Warning 转成异常，接口就成了错误页，前端表现为整页空白）
     */
    private function sv($key)
    {
        try {
            $row = Db::name("setting")->where("vkey", $key)->find();
            return ($row && isset($row['vvalue'])) ? (string) $row['vvalue'] : "";
        } catch (\Throwable $e) {
            return "";
        }
    }

    /**
     * 监控端绑定地址：手机扫码后由 App 拼接 /appHeart，必须带协议与端口。
     * key 为空时返回空串，避免生成 "host//" 这种无法绑定的二维码。
     */
    private function bindUrl($key)
    {
        $key = trim((string) $key);
        if ($key === '') {
            return '';
        }
        try {
            $host = Request::host(true);
        } catch (\Throwable $e) {
            $host = '';
        }
        if ($host === '') {
            return '';
        }
        return 'http://' . $host . '/' . $key;
    }

    /**
     * 生成二维码 data URI，失败返回空串。
     * 前端拿到后直接塞进 <img src>，不经过 HTTP 图片接口，杜绝破图 / 空白。
     */
    private function qrData($text)
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }
        try {
            $qr = (new QrcodeServer())->createQrcode($text);
            if (is_string($qr) && strpos($qr, 'data:image') === 0) {
                return $qr;
            }
        } catch (\Throwable $e) {
        }
        return '';
    }

    public function getSettings(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        if ($ctx['role'] === 'user') {
            return $this->settingsUser($ctx);
        }

        $keyVal = trim($this->sv("key"));
        if ($keyVal === ""){
            // 空密钥会让"md5(参数+空串)"也能通过验签，必须在首次读取时补上
            $keyVal = UserCenter::newApiKey("platform");
            UserCenter::setSetting("key", $keyVal);
        }

        // 二维码直接下发 data URI：<img src> 不再依赖 enQrcode 路由与伪静态，
        // 该路由异常时设置页的微信码 / 支付宝码、监控端的绑定码仍能显示
        $wx   = trim($this->sv("wxpay"));
        $zfb  = trim($this->sv("zfbpay"));
        $bind = $this->bindUrl($keyVal);

        return json($this->getReturn(1,"成功",array(
            "role"=>"admin",
            "user"=>$this->sv("user"),
            "pass"=>$this->sv("pass"),
            "notifyUrl"=>$this->sv("notifyUrl"),
            "returnUrl"=>$this->sv("returnUrl"),
            "key"=>$keyVal,
            "lastheart"=>$this->sv("lastheart"),
            "lastpay"=>$this->sv("lastpay"),
            "jkstate"=>$this->sv("jkstate"),
            "close"=>$this->sv("close"),
            "payQf"=>$this->sv("payQf"),
            "wxpay"=>$wx,
            "zfbpay"=>$zfb,
            "wxpayImg"=>$this->qrData($wx),
            "zfbpayImg"=>$this->qrData($zfb),
            "bindUrl"=>$bind,
            "bindImg"=>$this->qrData($bind),
            "renewPrice"=>UserCenter::renewPrice(),
            "renewMonths"=>UserCenter::renewMonths(),
            "trialDays"=>UserCenter::trialDays(),
            "allowRegister"=>(string)UserCenter::setting("allowRegister","1"),
        )));
    }

    /** 普通用户的设置视图（不含后台账号密码与平台运营参数） */
    private function settingsUser($ctx)
    {
        $user = $ctx['user'];
        $uid  = (int) $ctx['uid'];
        $us   = UserCenter::userSettings($uid);

        $key = (string) $user['api_key'];
        if ($key === '') {
            $key = UserCenter::newApiKey($user['username']);
            Db::name("user")->where("id", $uid)->update(array("api_key" => $key));
        }

        $close = isset($us['close']) && $us['close'] !== ''
            ? (int) $us['close']
            : (int) UserCenter::setting('close', '5');
        if ($close <= 0) {
            $close = 5;
        }
        $payQf = isset($us['payQf']) && $us['payQf'] !== ''
            ? (string) $us['payQf']
            : (string) UserCenter::setting('payQf', '1');

        // 与管理员分支一致：二维码用 data URI 下发，避免 <img> 请求图片接口失败后空白
        $wx   = isset($user['wxpay']) ? trim((string) $user['wxpay']) : '';
        $zfb  = isset($user['zfbpay']) ? trim((string) $user['zfbpay']) : '';
        $bind = $this->bindUrl($key);

        return json($this->getReturn(1, "成功", array(
            "role"        => "user",
            "user"        => $user['username'],
            "username"    => $user['username'],
            "notifyUrl"   => isset($us['notifyUrl']) ? (string) $us['notifyUrl'] : '',
            "returnUrl"   => isset($us['returnUrl']) ? (string) $us['returnUrl'] : '',
            "key"         => $key,
            "lastheart"   => (int) $user['lastheart'],
            "lastpay"     => (int) $user['lastpay'],
            "jkstate"     => (int) $user['jkstate'],
            "close"       => $close,
            "payQf"       => $payQf,
            "wxpay"       => $wx,
            "zfbpay"      => $zfb,
            "wxpayImg"    => $this->qrData($wx),
            "zfbpayImg"   => $this->qrData($zfb),
            "bindUrl"     => $bind,
            "bindImg"     => $this->qrData($bind),
            "renewPrice"  => UserCenter::renewPrice(),
            "renewMonths" => UserCenter::renewMonths(),
            "expireTime"  => (int) $user['expire_time'],
            "expireText"  => UserCenter::dateText($user['expire_time']),
            "daysLeft"    => UserCenter::daysLeft($user['expire_time']),
            "expired"     => UserCenter::isExpired($user['expire_time']),
        )));
    }

    /**
     * 系统设置保存
     * 普通用户走字段白名单：pass / renewPrice / trialDays 等提交也会被丢弃
     */
    public function saveSetting(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        if ($ctx['role'] === 'user') {
            return $this->saveSettingUser($ctx);
        }

        // 先做一次"能失败"的校验，通过后才写库，避免校验失败却已改了一半
        $newAdmin = trim((string) Request::param("user", ""));
        if ($newAdmin === "") {
            return json($this->getReturn(-1, "后台账号不能为空"));
        }
        // 管理员改名时不能与已有普通用户重名，否则登录入口会串
        if (UserCenter::cap('user') && UserCenter::findByName($newAdmin)) {
            return json($this->getReturn(-1, "该账号名已被普通用户占用，请先修改用户账号"));
        }

        Db::name("setting")->where("vkey","user")->update(array("vvalue"=>$newAdmin));

        $newPass = (string) Request::param("pass", "");
        if ($newPass !== "") {
            Db::name("setting")->where("vkey","pass")->update(array("vvalue"=>$newPass));
        }

        Db::name("setting")->where("vkey","notifyUrl")->update(array("vvalue"=>Request::param("notifyUrl")));
        Db::name("setting")->where("vkey","returnUrl")->update(array("vvalue"=>Request::param("returnUrl")));

        $newKey = trim((string) Request::param("key", ""));
        if ($newKey !== "") {
            Db::name("setting")->where("vkey","key")->update(array("vvalue"=>$newKey));
        }

        Db::name("setting")->where("vkey","close")->update(array("vvalue"=>Request::param("close")));
        Db::name("setting")->where("vkey","payQf")->update(array("vvalue"=>Request::param("payQf")));
        Db::name("setting")->where("vkey","wxpay")->update(array("vvalue"=>Request::param("wxpay")));
        Db::name("setting")->where("vkey","zfbpay")->update(array("vvalue"=>Request::param("zfbpay")));

        // 用户中心参数（续费价格 / 续费月数 / 试用天数 / 是否开放注册）
        $renewPrice = Request::param("renewPrice", null);
        if ($renewPrice !== null && $renewPrice !== "") {
            $v = (float) $renewPrice;
            if ($v > 0) {
                UserCenter::setSetting("renewPrice", number_format($v, 2, ".", ""));
            }
        }
        $renewMonths = Request::param("renewMonths", null);
        if ($renewMonths !== null && $renewMonths !== "" && (int) $renewMonths > 0) {
            UserCenter::setSetting("renewMonths", (int) $renewMonths);
        }
        $trialDays = Request::param("trialDays", null);
        if ($trialDays !== null && $trialDays !== "" && (int) $trialDays >= 0) {
            UserCenter::setSetting("trialDays", (int) $trialDays);
        }
        $allowRegister = Request::param("allowRegister", null);
        if ($allowRegister !== null && $allowRegister !== "") {
            UserCenter::setSetting("allowRegister", $allowRegister === "1" ? "1" : "0");
        }

        return json($this->getReturn());
    }

    /** 普通用户保存自己的配置（白名单）
     *  注意：所有校验必须在写库之前完成。
     *  否则「订单有效期已改、回调地址校验失败」会留下半套配置，属于脏写。
     */
    private function saveSettingUser($ctx)
    {
        $uid = (int) $ctx['uid'];

        // 1) 订单有效期
        $closeV = null;
        $close = Request::param("close", null);
        if ($close !== null && $close !== "") {
            $v = (int) $close;
            if ($v < 1 || $v > 1440) {
                return json($this->getReturn(-1, "订单有效期需在 1-1440 分钟之间"));
            }
            $closeV = $v;
        }

        // 2) 回调地址
        $urls = array("notifyUrl" => "异步回调", "returnUrl" => "同步回调");
        $urlVals = array();
        foreach ($urls as $k => $label) {
            $v = Request::param($k, null);
            if ($v === null) {
                continue;
            }
            $v = trim((string) $v);
            if (strlen($v) > 500) {
                return json($this->getReturn(-1, $label . "地址过长"));
            }
            if ($v !== "" && !preg_match('#^https?://#i', $v)) {
                return json($this->getReturn(-1, $label . "地址需以 http:// 或 https:// 开头"));
            }
            $urlVals[$k] = $v;
        }

        // 3) 收款码内容（二维码解析结果），只更新本次提交的字段
        $upd = array();
        foreach (array("wxpay", "zfbpay") as $k) {
            $v = Request::param($k, null);
            if ($v === null) {
                continue;
            }
            $v = trim((string) $v);
            if (strlen($v) > 512) {
                return json($this->getReturn(-1, "二维码内容过长，请重新上传"));
            }
            $upd[$k] = $v;
        }

        // 4) 校验全部通过，开始写库
        if ($closeV !== null) {
            UserCenter::setUserSetting($uid, "close", $closeV);
        }
        foreach ($urlVals as $k => $v) {
            UserCenter::setUserSetting($uid, $k, $v);
        }
        if (!empty($upd)) {
            Db::name("user")->where("id", $uid)->update($upd);
        }

        // 个人收款码至少要有一个，否则无法下单
        $fresh = Db::name("user")->where("id", $uid)->find();
        if ($fresh && (string) $fresh['wxpay'] === '' && (string) $fresh['zfbpay'] === '') {
            // 首次保存允许为空（用户可能只填回调），真正下单时会给出明确提示
            return json($this->getReturn(1, "已保存，提示：尚未配置收款二维码，暂时无法下单"));
        }

        return json($this->getReturn(1, "已保存"));
    }

    /** 添加固定金额收款码（管理员归属 0，普通用户归属自己） */
    public function addPayQrcode(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        $type = (int) Request::param("type");
        if ($type !== 1 && $type !== 2) {
            return json($this->getReturn(-1, "支付方式错误"));
        }
        $payUrl = trim((string) Request::param("pay_url", ""));
        if ($payUrl === "") {
            return json($this->getReturn(-1, "二维码内容为空，请重新识别"));
        }
        $price = (float) Request::param("price");
        if ($price <= 0) {
            return json($this->getReturn(-1, "请填写正确的金额"));
        }

        $data = array(
            "type"    => $type,
            "pay_url" => $payUrl,
            "price"   => number_format($price, 2, ".", ""),
        );
        if (UserCenter::cap('qrcodeUserId')) {
            $data["user_id"] = $ctx['role'] === 'user' ? (int) $ctx['uid'] : 0;
        } else if ($ctx['role'] === 'user') {
            // 缺少 user_id 列时无法区分归属，普通用户上传会变成无主公共码，直接拒绝
            return json($this->getReturn(-1, "二维码表缺少UserID，请联系管理员"));
        }
        Db::name("pay_qrcode")->insert($data);
        return json($this->getReturn());
    }

    public function getPayQrcodes(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        $page = max(1, (int)Request::param("page", 1));
        $size = max(1, (int)Request::param("limit", 10));
        $type = Request::param("type");

        $where = array();
        if ($type) {
            $where[] = array("type", "=", $type);
        }
        if ($ctx['role'] === 'user' && UserCenter::cap('qrcodeUserId')) {
            $where[] = array("user_id", "=", (int) $ctx['uid']);
        }

        $count = Db::name("pay_qrcode")->where($where)->count();
        $list = Db::name("pay_qrcode")
            ->where($where)
            ->page($page, $size)
            ->order("id desc")
            ->select();

        return json(array(
            "code" => 0,
            "msg" => "",
            "count" => $count,
            "data" => $list
        ));
    }

    public function delPayQrcode(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少二维码ID"));
        }
        $row = Db::name("pay_qrcode")->where("id", $id)->find();
        if (!$row) {
            return json($this->getReturn(-1, "二维码不存在"));
        }
        if ($ctx['role'] === 'user' && UserCenter::cap('qrcodeUserId')
            && (int) $row['user_id'] !== (int) $ctx['uid']) {
            return json($this->getReturn(-1, "无权删除该二维码"));
        }
        Db::name("pay_qrcode")->where("id", $id)->delete();
        return json($this->getReturn());
    }

    public function getOrders(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        $page = max(1, (int)Request::param("page", 1));
        $size = max(1, (int)Request::param("limit", 10));
        $state = trim((string) Request::param("state", ""));
        $type  = trim((string) Request::param("type", ""));
        $userId = trim((string) Request::param("userId", ""));

        $where = array();
        if ($state !== "") {
            $where[] = array("state", "=", (int) $state);
        }
        // 支付方式筛选：1=微信，2=支付宝（空值表示不限制）
        if ($type !== "") {
            $where[] = array("type", "=", (int) $type);
        }
        if ($ctx['role'] === 'user') {
            // 普通用户只能看到自己的订单，忽略前端传入的 userId
            if (UserCenter::cap('orderUserId')) {
                $where[] = array("user_id", "=", (int) $ctx['uid']);
            }
        } else if ($userId !== "" && UserCenter::cap('orderUserId')) {
            $where[] = array("user_id", "=", (int) $userId);
        }

        $count = Db::name("pay_order")->where($where)->count();
        $list = Db::name("pay_order")
            ->where($where)
            ->page($page, $size)
            ->order("id desc")
            ->select();

        // 补充归属用户名，供列表展示
        $uids = array();
        foreach ($list as $row) {
            $uid = isset($row['user_id']) ? (int) $row['user_id'] : 0;
            if ($uid > 0) {
                $uids[$uid] = $uid;
            }
        }
        $names = array();
        if (!empty($uids)) {
            try {
                $us = Db::name("user")->whereIn("id", array_values($uids))->field("id,username")->select();
                foreach ($us as $u) {
                    $names[(int) $u['id']] = $u['username'];
                }
            } catch (\Throwable $e) {
            }
        }
        $data = array();
        foreach ($list as $row) {
            $uid = isset($row['user_id']) ? (int) $row['user_id'] : 0;
            if ($uid > 0) {
                $row['user_name'] = isset($names[$uid]) ? $names[$uid] : ('#' . $uid);
            } else {
                $row['user_name'] = '管理员';
            }
            $data[] = $row;
        }

        return json(array(
            "code" => 0,
            "msg" => "",
            "role" => $ctx['role'],
            "count" => $count,
            // 回显后端实际收到的筛选值，前端可据此确认条件是否送达
            "filter" => array("state" => $state, "type" => $type),
            "data" => $data
        ));
    }

    public function delOrder(){
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少订单ID"));
        }
        $order = Db::name("pay_order")->where("id", $id)->find();
        if (!$order) {
            return json($this->getReturn(-1, "订单不存在"));
        }
        if ($ctx['role'] === 'user' && UserCenter::cap('orderUserId')
            && (int) $order['user_id'] !== (int) $ctx['uid']) {
            return json($this->getReturn(-1, "无权删除该订单"));
        }
        Db::name("pay_order")->where("id", $id)->delete();
        return json($this->getReturn());
    }

    public function setBd(){
        try {
            return $this->setBdRun();
        } catch (\Throwable $e) {
            $msg = (string) $e->getMessage();
            if (!preg_match('//u', $msg)) {
                $msg = @iconv('GBK', 'UTF-8//IGNORE', $msg);
            }
            $where = basename($e->getFile()) . ':' . $e->getLine();
            try {
                @file_put_contents(
                    app()->getRuntimePath() . 'setbd_error.log',
                    date('Y-m-d H:i:s') . ' ' . $msg . ' @' . $where . "\n",
                    FILE_APPEND
                );
            } catch (\Throwable $ignore) {
            }
            return json(array(
                'code' => -9,
                'msg'  => '补单异常：' . $msg,
                'data' => array('where' => $where)
            ));
        }
    }

    private function setBdRun(){
        $ctx = $this->ctx();
        if (!$ctx){
            return json($this->getReturn(-1, '没有登录'));
        }

        $id = (int) Request::param('id');
        if ($id <= 0){
            return json($this->getReturn(-1, '缺少订单ID'));
        }

        $order = Db::name('pay_order')->where('id', $id)->find();
        if (!$order){
            return json($this->getReturn(-1, '订单不存在'));
        }
        // 普通用户只能补自己的订单
        if ($ctx['role'] === 'user' && UserCenter::cap('orderUserId')
            && (int) $order['user_id'] !== (int) $ctx['uid']){
            return json($this->getReturn(-1, '无权操作该订单'));
        }

        $strict    = ((string) Request::param('strict', '')) === '1';
        $mode      = (string) Request::param('mode', '');
        $wasPaid   = ((int) $order['state'] === 1);
        $notifyUrl = isset($order['notify_url']) ? trim((string) $order['notify_url']) : '';

        // ---- 1. 先在本系统置为已支付（补单的本质是管理员确认这笔钱到了）----
        if (!$wasPaid){
            Db::name('pay_order')->where('id', $id)->update(array(
                'state'    => 1,
                'pay_date' => time()
            ));
            if (!empty($order['order_id'])){
                Db::name('tmp_price')->where('oid', $order['order_id'])->delete();
            }
        }

        if ($mode === 'local' || $notifyUrl === ''){
            $msg = ($notifyUrl === '')
                ? '已标记支付；该订单无通知地址'
                : '已标记支付；已跳过通知';
            return json($this->getReturn(1, $msg, array(
                'id'       => $id,
                'callback' => 'skipped'
            )));
        }

        // ---- 2. 通知商户（签名密钥跟随订单归属账号）----
        $key = $this->orderKey($order);

        $payId       = isset($order['pay_id'])       ? (string) $order['pay_id']       : '';
        $param       = isset($order['param'])        ? (string) $order['param']        : '';
        $type        = isset($order['type'])         ? (string) $order['type']         : '';
        $price       = isset($order['price'])        ? (string) $order['price']        : '';
        $reallyPrice = isset($order['really_price']) ? (string) $order['really_price'] : '';

        $signBase = $payId . $param . $type . $price . $reallyPrice . $key;
        $sign     = md5($signBase);

        $qs = 'payId=' . urlencode($payId)
            . '&param=' . urlencode($param)
            . '&type=' . urlencode($type)
            . '&price=' . urlencode($price)
            . '&reallyPrice=' . urlencode($reallyPrice)
            . '&sign=' . $sign;

        $url = (strpos($notifyUrl, '?') === false) ? $notifyUrl . '?' . $qs : $notifyUrl . '&' . $qs;

        // 默认 GET（青柚支付原版协议）；部分发卡站通道只认 POST，可传 method=post 重试
        $method = strtolower((string) Request::param('method', 'get'));
        if ($method === 'post'){
            $re = $this->getCurl($notifyUrl, $qs);
        } else {
            $method = 'get';
            $re = $this->getCurl($url);
        }
        $txt = is_string($re) ? trim($re) : '';

        $diag = array(
            'id'          => $id,
            'method'      => strtoupper($method),
            'notifyUrl'   => $notifyUrl,
            'requestUrl'  => $url,
            'payId'       => $payId,
            'param'       => $param,
            'type'        => $type,
            'price'       => $price,
            'reallyPrice' => $reallyPrice,
            'sign'        => $sign,
            'keyLen'      => strlen($key),
            'callback'    => 'fail',
            'resp'        => (function_exists('mb_substr') ? mb_substr($txt, 0, 300, 'UTF-8') : substr($txt, 0, 300))
        );

        // 商户响应的短摘要：给前端弹窗用，最多 50 字
        $snip = $diag['resp'];
        if ($snip === ''){
            $snip = '无响应或超时';
        } else if (substr(ltrim($snip), 0, 1) === '<'){
            $snip = '返回了网页（回调地址可能有误）';
        } else {
            $len = function_exists('mb_strlen') ? mb_strlen($snip, 'UTF-8') : strlen($snip);
            if ($len > 50){
                $snip = (function_exists('mb_substr') ? mb_substr($snip, 0, 50, 'UTF-8') : substr($snip, 0, 50)) . '…';
            }
        }

        if ($txt !== '' && strtolower($txt) === 'success'){
            $diag['callback'] = 'success';
            return json($this->getReturn(1, '补单成功', $diag));
        }

        // ---- 3. 商户没确认 ----
        try {
            @file_put_contents(
                app()->getRuntimePath() . 'setbd_notify.log',
                date('Y-m-d H:i:s') . ' id=' . $id . ' url=' . $url . ' resp=' . $txt . "\n",
                FILE_APPEND
            );
        } catch (\Throwable $ignore) {
        }

        if ($strict){
            if (!$wasPaid){
                Db::name('pay_order')->where('id', $id)->update(array(
                    'state'    => 0,
                    'pay_date' => 0
                ));
            }
            return json($this->getReturn(-2, '已回滚为未支付：' . $snip, $diag));
        }

        return json($this->getReturn(1, '已标记支付，发卡站未确认：' . $snip, $diag));
    }

    public function delGqOrder(){
        $ctx = $this->ctx();
        if (!$ctx || $ctx['role'] !== 'admin'){
            return json($this->getReturn(-1, "仅管理员可执行该操作"));
        }
        // 列表里的「过期」对应 state=-1，由 index/closeEndOrder 把超时未支付订单标记而来。
        // 原实现只删 state=0 且超过 5 分钟的记录，命中不了已经标记为 -1 的订单，
        // 于是出现「提示成功但过期订单还在」。这里用 state<=0 一并覆盖 -1 与超时未支付的 0。
        $time = time() - 300;
        $orders = Db::name("pay_order")
            ->where("state", "<=", 0)
            ->where("create_date", "<", $time)
            ->field("id,order_id")
            ->select();
        // select() 在 TP8 返回的是 Collection 对象，empty() 恒为 false，
        // 必须用 count() 判断，否则「一条没匹配到」也会走进删除分支并回报 0 条。
        $found = count($orders);
        if ($found === 0) {
            // 回传库里真实的状态分布，便于确认「过期」订单到底存不存在、state 是什么值
            $states = array();
            try {
                $rows = Db::name("pay_order")->field("state,count(*) as c")->group("state")->select();
                foreach ($rows as $r) {
                    $states[(string) $r['state']] = (int) $r['c'];
                }
            } catch (\Throwable $e) {
            }
            return json($this->getReturn(1, "没有可删除的过期订单", array(
                "found" => 0,
                "deleted" => 0,
                "states" => $states,
            )));
        }
        $ids = array();
        $oids = array();
        foreach ($orders as $o) {
            $ids[] = (int) $o['id'];
            $oids[] = (string) $o['order_id'];
        }
        $deleted = 0;
        foreach (array_chunk($ids, 500) as $chunk) {
            $deleted += (int) Db::name("pay_order")->whereIn("id", $chunk)->delete();
        }
        // 同步释放这些订单占用的锁定额度，避免删单后金额长期被占住
        try {
            foreach (array_chunk($oids, 500) as $chunk) {
                Db::name("tmp_price")->whereIn("oid", $chunk)->delete();
            }
        } catch (\Throwable $e) {
            // tmp_price 缺失或不可用时不影响删单本身，交由 closeEndOrder 兜底清理
        }
        $msg = "已删除 " . $deleted . " 条过期订单";
        if ($deleted < $found) {
            $msg .= "（匹配 " . $found . " 条，其余删除失败）";
        }
        return json($this->getReturn(1, $msg, array("found" => $found, "deleted" => $deleted)));
    }

    public function delLastOrder(){
        $ctx = $this->ctx();
        if (!$ctx || $ctx['role'] !== 'admin'){
            return json($this->getReturn(-1, "仅管理员可执行该操作"));
        }
        $time = time() - 86400 * 7;
        Db::name("pay_order")->where("create_date < " . $time)->delete();
        return json($this->getReturn());
    }

    // ==================================================================
    // 用户管理
    // ==================================================================

    public function getUsers()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json(array('code' => 0, 'msg' => '用户表不可用，请检查数据库建表权限', 'count' => 0, 'data' => array()));
        }

        $page = max(1, (int) Request::param("page", 1));
        $size = (int) Request::param("limit", 20);
        if ($size < 1 || $size > 200) {
            $size = 20;
        }
        $keyword = trim((string) Request::param("keyword", ""));

        $where = array();
        if ($keyword !== "") {
            $where[] = array("username", "like", "%" . $keyword . "%");
        }

        $count = Db::name("user")->where($where)->count();
        $list = Db::name("user")->where($where)->page($page, $size)->order("id desc")->select();

        $data = array();
        foreach ($list as $u) {
            $uid = (int) $u['id'];
            $data[] = array(
                "id"              => $uid,
                "username"        => $u['username'],
                "api_key"         => $u['api_key'],
                "status"          => (int) $u['status'],
                "expire_time"     => (int) $u['expire_time'],
                "expire_text"     => UserCenter::dateText($u['expire_time']),
                "days_left"       => UserCenter::daysLeft($u['expire_time']),
                "expired"         => UserCenter::isExpired($u['expire_time']),
                "wxpay"           => $u['wxpay'] !== '',
                "zfbpay"          => $u['zfbpay'] !== '',
                "create_text"     => UserCenter::dateText($u['create_time']),
                "last_login_text" => UserCenter::dateText($u['last_login']),
                "jkstate"         => (int) $u['jkstate'],
                "lastheart_text"  => UserCenter::dateText($u['lastheart']),
                "remark"          => $u['remark'],
                "order_count"     => Db::name("pay_order")->where("user_id", $uid)->count(),
                "paid_money"      => round((float) Db::name("pay_order")->where("user_id", $uid)->where("state", ">=", 1)->sum("price"), 2),
            );
        }

        return json(array(
            "code"  => 0,
            "msg"   => "",
            "count" => $count,
            "data"  => $data,
        ));
    }

    /** 修改用户状态 / 备注 / 到期时间 */
    public function saveUser()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少用户ID"));
        }
        $user = Db::name("user")->where("id", $id)->find();
        if (!$user) {
            return json($this->getReturn(-1, "用户不存在"));
        }

        $data = array();
        $status = Request::param("status", null);
        if ($status !== null && $status !== "") {
            $data['status'] = ((int) $status) === 1 ? 1 : 0;
        }
        $remark = Request::param("remark", null);
        if ($remark !== null) {
            $data['remark'] = (string) $remark;
        }
        $expire = Request::param("expireTime", null);
        if ($expire !== null && $expire !== "" && (int) $expire > 0) {
            $data['expire_time'] = (int) $expire;
        }

        if (empty($data)) {
            return json($this->getReturn(-1, "没有需要保存的内容"));
        }

        Db::name("user")->where("id", $id)->update($data);
        return json($this->getReturn(1, "已保存"));
    }

    /** 手动续费：按天或按月延长 */
    public function renewUser()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        $months = (int) Request::param("months", 0);
        $days = (int) Request::param("days", 0);

        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少用户ID"));
        }
        if ($months <= 0 && $days <= 0) {
            return json($this->getReturn(-1, "请填写延长的月数或天数"));
        }
        if ($months > 120 || $days > 3650) {
            return json($this->getReturn(-1, "续费时长超出允许范围"));
        }

        $user = Db::name("user")->where("id", $id)->find();
        if (!$user) {
            return json($this->getReturn(-1, "用户不存在"));
        }

        $newExpire = UserCenter::extendUser($id, $months, $days);
        return json($this->getReturn(1, "已续费，有效期至 " . UserCenter::dateText($newExpire), array(
            "expire_time" => $newExpire,
            "expire_text" => UserCenter::dateText($newExpire),
            "days_left"   => UserCenter::daysLeft($newExpire),
        )));
    }

    /** 重置用户密码（不填则随机生成并返回） */
    public function resetUserPass()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少用户ID"));
        }
        $user = Db::name("user")->where("id", $id)->find();
        if (!$user) {
            return json($this->getReturn(-1, "用户不存在"));
        }

        $pass = trim((string) Request::param("password", ""));
        if ($pass === "") {
            $pass = substr(md5(uniqid((string) mt_rand(), true)), 0, 8);
        }
        if (strlen($pass) < 6) {
            return json($this->getReturn(-1, "密码至少 6 位"));
        }

        Db::name("user")->where("id", $id)->update(array(
            "password" => password_hash($pass, PASSWORD_DEFAULT),
        ));

        return json($this->getReturn(1, "密码已重置，请转告用户", array("password" => $pass)));
    }

    /** 重置用户通讯密钥 */
    public function regenUserKey()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        $user = Db::name("user")->where("id", $id)->find();
        if (!$user) {
            return json($this->getReturn(-1, "用户不存在"));
        }

        $key = UserCenter::newApiKey($user['username']);
        Db::name("user")->where("id", $id)->update(array("api_key" => $key));

        return json($this->getReturn(1, "密钥已重置，请通知用户更新发卡站与监控端", array("api_key" => $key)));
    }

    /** 删除用户（历史订单保留，便于对账） */
    public function delUser()
    {
        if (!$this->checkAdminSession()) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('user')) {
            return json($this->getReturn(-1, "用户表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少用户ID"));
        }

        Db::name("user")->where("id", $id)->delete();
        try {
            Db::name("pay_qrcode")->where("user_id", $id)->delete();
        } catch (\Throwable $e) {
        }

        return json($this->getReturn(1, "已删除该用户，历史订单保留"));
    }

    // ==================================================================
    // 续费记录
    // ==================================================================

    public function getRenewOrders()
    {
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('renew')) {
            return json(array('code' => 0, 'msg' => '续费表不可用，请检查数据库建表权限', 'count' => 0, 'data' => array(), 'role' => $ctx['role']));
        }

        $page = max(1, (int) Request::param("page", 1));
        $size = (int) Request::param("limit", 20);
        if ($size < 1 || $size > 200) {
            $size = 20;
        }
        $state = Request::param("state", "");

        $where = array();
        if ($state !== null && $state !== "") {
            $where[] = array("state", "=", (int) $state);
        }
        if ($ctx['role'] === 'user') {
            $where[] = array("user_id", "=", (int) $ctx['uid']);
        }

        $count = Db::name("renew_order")->where($where)->count();
        $list = Db::name("renew_order")->where($where)->page($page, $size)->order("id desc")->select();

        $uids = array();
        foreach ($list as $row) {
            $uid = (int) $row['user_id'];
            if ($uid > 0) {
                $uids[$uid] = $uid;
            }
        }
        $names = array();
        if (!empty($uids)) {
            $us = Db::name("user")->whereIn("id", array_values($uids))->field("id,username")->select();
            foreach ($us as $u) {
                $names[(int) $u['id']] = $u['username'];
            }
        }

        $data = array();
        foreach ($list as $row) {
            $uid = (int) $row['user_id'];
            $row['user_name'] = isset($names[$uid]) ? $names[$uid] : ('#' . $uid);
            $row['create_text'] = UserCenter::dateText($row['create_time']);
            $row['pay_text'] = UserCenter::dateText($row['pay_date']);
            $data[] = $row;
        }

        return json(array(
            "code"  => 0,
            "msg"   => "",
            "role"  => $ctx['role'],
            "count" => $count,
            "data"  => $data,
        ));
    }

    /** 续费补单：管理员确认收款后置为已支付并延长有效期 */
    public function setRenewBd()
    {
        $ctx = $this->ctx();
        if (!$ctx || $ctx['role'] !== 'admin') {
            return json($this->getReturn(-1, "仅管理员可补单续费订单"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('renew')) {
            return json($this->getReturn(-1, "续费表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少订单ID"));
        }
        $order = Db::name("renew_order")->where("id", $id)->find();
        if (!$order) {
            return json($this->getReturn(-1, "续费订单不存在"));
        }
        if ((int) $order['state'] === 1) {
            return json($this->getReturn(-1, "该订单已是已支付状态"));
        }

        $ok = UserCenter::markRenewPaid($order, 'admin');
        if (!$ok) {
            return json($this->getReturn(-1, "补单失败，订单状态可能已变化"));
        }

        $fresh = Db::name("user")->where("id", $order['user_id'])->find();
        $expireText = $fresh ? UserCenter::dateText($fresh['expire_time']) : '';

        return json($this->getReturn(1, "补单成功，有效期至 " . $expireText, array(
            "expire_text" => $expireText,
            "days_left"   => $fresh ? UserCenter::daysLeft($fresh['expire_time']) : 0,
        )));
    }

    public function delRenewOrder()
    {
        $ctx = $this->ctx();
        if (!$ctx || $ctx['role'] !== 'admin') {
            return json($this->getReturn(-1, "仅管理员可删除续费订单"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('renew')) {
            return json($this->getReturn(-1, "续费表不可用，请检查数据库建表权限"));
        }

        $id = (int) Request::param("id");
        if ($id <= 0) {
            return json($this->getReturn(-1, "缺少订单ID"));
        }
        $order = Db::name("renew_order")->where("id", $id)->find();
        if ($order) {
            try {
                Db::name("tmp_price")->where("oid", $order['order_id'])->delete();
            } catch (\Throwable $e) {
            }
            Db::name("renew_order")->where("id", $id)->delete();
        }

        return json($this->getReturn(1, "已删除"));
    }

    // ==================================================================
    // 账号自助（普通用户）：修改密码 / 重置密钥
    // ==================================================================

    /** 修改自己的登录密码 */
    public function changePass()
    {
        $ctx = $this->requireUser();
        if (!$ctx) {
            return json($this->getReturn(-1, "请使用普通用户账号登录后修改；管理员请到「系统设置」修改后台密码"));
        }
        $user = $ctx['user'];
        $old  = (string) Request::param("password", "");
        $new  = (string) Request::param("newPassword", "");
        $new2 = (string) Request::param("newPassword2", $new);

        if (!password_verify($old, (string) $user['password'])) {
            return json($this->getReturn(-1, "原密码错误"));
        }
        if (strlen($new) < 6) {
            return json($this->getReturn(-1, "新密码至少 6 位"));
        }
        if (strlen($new) > 64) {
            return json($this->getReturn(-1, "新密码不能超过 64 位"));
        }
        if ($new !== $new2) {
            return json($this->getReturn(-1, "两次输入的新密码不一致"));
        }

        Db::name("user")->where("id", (int) $ctx['uid'])->update(array(
            "password" => password_hash($new, PASSWORD_DEFAULT),
        ));
        return json($this->getReturn(1, "密码已修改"));
    }

    /** 重置自己的通讯密钥 */
    public function regenKey()
    {
        $ctx = $this->requireUser();
        if (!$ctx) {
            return json($this->getReturn(-1, "仅普通用户可自助重置通讯密钥"));
        }
        $key = UserCenter::newApiKey($ctx['name']);
        Db::name("user")->where("id", (int) $ctx['uid'])->update(array("api_key" => $key));
        return json($this->getReturn(1, "密钥已重置，请同步更新发卡站与监控端配置", array("key" => $key)));
    }

    // ==================================================================
    // 续费（普通用户月付）：下单 / 查询 / 轮询
    // ==================================================================

    /** 续费前置信息：到期时间、价格、平台收款码是否可用、待支付订单 */
    public function getRenewInfo()
    {
        $ctx = $this->ctx();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        UserCenter::ensure();

        $info = array(
            "role"        => $ctx['role'],
            "renewPrice"  => UserCenter::renewPrice(),
            "renewMonths" => UserCenter::renewMonths(),
            "wxOk"        => (string) UserCenter::setting("wxpay", "") !== "",
            "zfbOk"       => (string) UserCenter::setting("zfbpay", "") !== "",
            "pending"     => null,
        );

        if ($ctx['role'] !== 'user') {
            return json($this->getReturn(1, "成功", $info));
        }

        $u = $ctx['user'];
        $info["username"]   = $u['username'];
        $info["expireTime"] = (int) $u['expire_time'];
        $info["expireText"] = UserCenter::dateText($u['expire_time']);
        $info["daysLeft"]   = UserCenter::daysLeft($u['expire_time']);
        $info["expired"]    = UserCenter::isExpired($u['expire_time']);

        if (UserCenter::cap('renew')) {
            try {
                $p = Db::name("renew_order")
                    ->where("user_id", (int) $ctx['uid'])
                    ->where("state", 0)
                    ->order("id", "desc")
                    ->find();
            } catch (\Throwable $e) {
                $p = null;
            }
            if ($p && (int) $p['create_time'] > time() - 300) {
                $pendingUrl = isset($p['pay_url']) ? (string) $p['pay_url'] : "";
                $info["pending"] = array(
                    "id"          => (int) $p['id'],
                    "orderId"     => $p['order_id'],
                    "type"        => (int) $p['type'],
                    "reallyPrice" => number_format((float) $p['really_price'], 2, ".", ""),
                    "months"      => (int) $p['months'],
                    "createTime"  => (int) $p['create_time'],
                    "leftSeconds" => max(0, 300 - (time() - (int) $p['create_time'])),
                    // 带上收款码，前端「继续支付」才能直接渲染二维码
                    "payUrl"      => $pendingUrl,
                    "payImg"      => $this->qrData($pendingUrl),
                );
            }
        }

        return json($this->getReturn(1, "成功", $info));
    }

    /**
     * 创建续费订单
     * 款项进入平台管理员的收款码（vmq_setting.wxpay / zfbpay），
     * 监控端识别到账后由 appPush 自动开通
     */
    public function createRenew()
    {
        $ctx = $this->requireUser();
        if (!$ctx) {
            return json($this->getReturn(-1, "仅普通用户可发起续费"));
        }
        UserCenter::ensure();
        if (!UserCenter::cap('renew')) {
            return json($this->getReturn(-1, "续费功能暂不可用：数据表创建失败，请联系管理员"));
        }

        $type = (int) Request::param("type", 1);
        if ($type !== 1 && $type !== 2) {
            return json($this->getReturn(-1, "请选择支付方式"));
        }

        // 同一用户只保留一笔待支付的续费单，避免占住多个金额
        try {
            $olds = Db::name("renew_order")
                ->where("user_id", (int) $ctx['uid'])
                ->where("state", 0)
                ->select();
            foreach ($olds as $old) {
                Db::name("renew_order")->where("id", $old['id'])->update(array('state' => -1));
                Db::name("tmp_price")->where("oid", $old['order_id'])->delete();
            }
        } catch (\Throwable $e) {
        }

        $price  = UserCenter::renewPrice();
        $months = UserCenter::renewMonths();

        $payUrl = (string) UserCenter::setting($type === 1 ? "wxpay" : "zfbpay", "");
        if ($payUrl === "") {
            return json($this->getReturn(-1, "平台暂未配置" . ($type === 1 ? "微信" : "支付宝") . "收款码，请联系管理员"));
        }

        $payQf = (string) UserCenter::setting("payQf", "1");
        $cents = $this->toCents($price);
        $orderId = "R" . date("YmdHis") . mt_rand(1000, 9999);

        // 复用 tmp_price 保证同一时刻金额唯一，监控端才能准确匹配
        $ok = false;
        $finalCents = $cents;
        $tmpTable = UserCenter::table("tmp_price");
        for ($i = 0; $i < 20; $i++) {
            $tmpPrice = $finalCents . "-" . $type;
            try {
                $row = Db::execute(
                    "INSERT IGNORE INTO `{$tmpTable}` (price,oid) VALUES ('" . $tmpPrice . "','" . $orderId . "')"
                );
                if ($row) {
                    $ok = true;
                    break;
                }
            } catch (\Throwable $e) {
            }
            if ($payQf === "2") {
                $finalCents--;
            } else {
                $finalCents++;
            }
        }
        if (!$ok) {
            return json($this->getReturn(-1, "续费订单过多，请稍后再试"));
        }

        $reallyPrice = $this->toYuan($finalCents);
        $now = time();

        try {
            Db::name("renew_order")->insert(array(
                "order_id"     => $orderId,
                "user_id"      => (int) $ctx['uid'],
                "months"       => $months,
                "amount"       => $price,
                "really_price" => $reallyPrice,
                "type"         => $type,
                "state"        => 0,
                "pay_url"      => $payUrl,
                "create_time"  => $now,
                "pay_date"     => 0,
            ));
        } catch (\Throwable $e) {
            Db::name("tmp_price")->where("oid", $orderId)->delete();
            return json($this->getReturn(-1, "创建续费订单失败，请稍后重试"));
        }

        return json($this->getReturn(1, "下单成功", array(
            "orderId"     => $orderId,
            "payUrl"      => $payUrl,
            "payImg"      => $this->qrData($payUrl),
            "type"        => $type,
            "price"       => $price,
            "reallyPrice" => $reallyPrice,
            "months"      => $months,
            "createTime"  => $now,
            "timeOut"     => 5,
        )));
    }

    /** 轮询续费订单：state 0 待支付 / 1 已支付 / -1 已关闭 */
    public function checkRenew()
    {
        $ctx = $this->requireUser();
        if (!$ctx) {
            return json($this->getReturn(-1, "没有登录"));
        }
        if (!UserCenter::cap('renew')) {
            return json($this->getReturn(-1, "续费功能暂不可用"));
        }
        $orderId = trim((string) Request::param("orderId", ""));
        if ($orderId === "") {
            return json($this->getReturn(-1, "缺少订单号"));
        }

        $order = Db::name("renew_order")
            ->where("order_id", $orderId)
            ->where("user_id", (int) $ctx['uid'])
            ->find();
        if (!$order) {
            return json($this->getReturn(-1, "订单不存在"));
        }

        $state = (int) $order['state'];
        if ($state === 0 && (int) $order['create_time'] < time() - 300) {
            Db::name("renew_order")->where("id", $order['id'])->update(array('state' => -1));
            Db::name("tmp_price")->where("oid", $orderId)->delete();
            $state = -1;
        }

        if ($state === 1) {
            $fresh = Db::name("user")->where("id", (int) $ctx['uid'])->find();
            return json($this->getReturn(1, "支付成功，已为您续费", array(
                "state"      => 1,
                "expireTime" => $fresh ? (int) $fresh['expire_time'] : 0,
                "expireText" => $fresh ? UserCenter::dateText($fresh['expire_time']) : '',
                "daysLeft"   => $fresh ? UserCenter::daysLeft($fresh['expire_time']) : 0,
            )));
        }
        if ($state === -1) {
            return json($this->getReturn(-1, "订单已超时，请重新下单", array("state" => -1)));
        }
        return json($this->getReturn(0, "等待支付", array("state" => 0)));
    }

    public function enQrcode($url = null){
        // 二维码内容只有收款码与绑定地址，不含隐私，这里不做登录校验。
        // 关键点：<img src> 请求到 JSON 或错误页时只会显示为破图，
        // 因此任何失败路径都返回空图片而不是 JSON。
        if ($url === null) {
            $url = Request::param("url");
        }
        $url = is_string($url) ? trim($url) : '';

        if ($url === '') {
            return response('', 404);
        }

        try {
            $qrcode = (new QrcodeServer())->createQrcode($url);
        } catch (\Throwable $e) {
            return response('', 500);
        }

        if (is_string($qrcode) && preg_match('/^data:image\/(\w+);base64,(.+)$/', $qrcode, $matches)) {
            $imageData = base64_decode($matches[2]);
            if ($imageData === false || $imageData === '') {
                return response('', 500);
            }
            // 用 Response 对象下发并显式写 Content-Type：
            // 直接 return 字符串会走默认 text/html，浏览器不把字节当图片。
            // 不要手写 Content-Length：一旦被 gzip 压缩，长度不符会截断图片
            return response($imageData, 200, array(
                'Content-Type'  => 'image/' . $matches[1],
                'Cache-Control' => 'public, max-age=86400',
            ));
        }

        return response('', 500);
    }

    public function ip() {
        return json($this->getReturn(1, "成功", array(
            "ip" => Request::ip()
        )));
    }

    function getCurl($url, $post = 0, $cookie = 0, $header = 0, $nobaody = 0)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HEADER, $header);
        curl_setopt($ch, CURLOPT_NOBODY, $nobaody);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        if ($post) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        }
        if ($cookie) {
            curl_setopt($ch, CURLOPT_COOKIE, $cookie);
        }
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }
} 