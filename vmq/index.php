<?php
/**
 * ============================================================================
 * 文件用途：/vmq/ 默认首页引导（替换旧的 302 版本）
 * 上传位置：/acgfaka/vmq/index.php
 *
 * 为什么不用 HTTP 302 跳转：
 *   本机房的 Nginx 会把 PHP 输出的 302 改写成 404，并丢弃响应体，
 *   浏览器因此既不跳转也不显示内容 → 表现为"网页出错了/服务器失去响应"。
 *   改为直接输出 200 + HTML，跳转交给页面的 meta refresh 与 JS 完成，
 *   不依赖任何服务器对状态码的处理。
 *
 * 风险：
 *   纯新增/覆盖本文件，不触及 青柚支付源码与发卡入口。删除本文件即可回滚
 *   （届时 /vmq/ 会退回 index.html 或 403）。
 * ============================================================================
 */

/* 若已带路由参数进入（/vmq/?s=/xxx），直接交给真正的应用入口 */
if (isset($_GET['s']) && $_GET['s'] !== '') {
    require __DIR__ . '/public/index.php';
    exit;
}

$target = 'public/index.html';

if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
    /* 显式声明 200，避免被上层错误页模板接管 */
    http_response_code(200);
}

?><!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="refresh" content="0;url=<?php echo $target; ?>">
<title>青柚支付</title>
<style>
  html,body{height:100%;margin:0}
  body{display:flex;align-items:center;justify-content:center;
       font:14px/1.6 -apple-system,"Segoe UI","Microsoft YaHei",sans-serif;
       color:#333;background:#f7f8fa}
  a{color:#1677ff;text-decoration:none}
</style>
</head>
<body>
  <p>正在进入 青柚支付，若未自动跳转请点击 <a id="go" href="<?php echo $target; ?>">这里</a>。</p>
  <script>location.replace("<?php echo $target; ?>");</script>
</body>
</html>
