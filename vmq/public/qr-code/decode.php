<?php
/**
 * 二维码图片识别接口（青柚支付 收款码上传专用）
 *
 * 取代旧版 public/qr-code/test.php（该文件已删除），原因有三：
 *   1. 原文件开头检查 $_SESSION['think']，这是 ThinkPHP 5.1 的 Session 键名，
 *      TP8 下不存在，脚本直接输出 "error"；前端 JSON.parse("error") 抛异常，
 *      layer.msg('处理中', {time:0}) 的提示层永不关闭 → 一直转圈。
 *   2. 原文件先调用远程 cli.im 识别（超时 60 秒），并写临时文件到
 *      ./image/ 目录；该目录默认不存在，写入失败后链路中断。
 *   3. 原文件使用的 public/qr-code/lib/ 解码库是 PHP 5/7 时代代码，
 *      在 PHP 8 下抛出 "Object of class GdImage could not be converted to string"。
 *
 * 本文件为独立实现：不依赖框架 Session、不写临时文件、无远程调用，
 * 使用项目 vendor 中的 \Zxing\QrReader（PHP 8 兼容）在本地解码，
 * 任何情况下都返回 JSON，前端不会卡死。
 */
error_reporting(0);
ini_set('memory_limit', '256M');
header('Content-Type: application/json; charset=utf-8');

$respond = function ($code, $msg, $data = null) {
    echo json_encode(
        array('code' => $code, 'msg' => $msg, 'data' => $data),
        JSON_UNESCAPED_UNICODE
    );
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respond(-1, '请使用 POST 方式提交');
}

$b64 = isset($_POST['base64']) ? (string) $_POST['base64'] : '';

// 兼容直接传 data URL 的写法
if (strpos($b64, 'data:') === 0 && strpos($b64, ',') !== false) {
    $b64 = substr($b64, strpos($b64, ',') + 1);
}
// 去掉换行/空格（部分前端会做 76 列折行）
$b64 = preg_replace('/\s+/', '', $b64);

if ($b64 === '') {
    $len = isset($_SERVER['CONTENT_LENGTH']) ? (int) $_SERVER['CONTENT_LENGTH'] : 0;
    if ($len > 0) {
        $respond(-1, '请求体被服务器丢弃（原始大小 ' . round($len / 1048576, 2)
            . ' MB），通常因超出 post_max_size 或 nginx client_max_body_size 限制');
    }
    $respond(-1, '未收到图片数据');
}

$raw = base64_decode($b64, true);
if ($raw === false || strlen($raw) < 64) {
    $respond(-1, '图片数据无效');
}

if (!function_exists('imagecreatefromstring')) {
    $respond(-1, '服务器缺少 GD 扩展，无法识别图片');
}

$probe = @imagecreatefromstring($raw);
if (!$probe) {
    $respond(-1, '上传的文件不是有效图片');
}
imagedestroy($probe);

$autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    $respond(-1, '缺少 vendor/autoload.php，请确认 composer 依赖已安装');
}
require $autoload;

$text = false;
try {
    $reader = new \Zxing\QrReader($raw, \Zxing\QrReader::SOURCE_TYPE_BLOB);
    $text = $reader->text();
} catch (\Throwable $e) {
    $text = false;
}

if (is_string($text) && trim($text) !== '') {
    $respond(1, '识别成功', trim($text));
}

$respond(-1, '未识别到二维码，请换一张更清晰的原图');
