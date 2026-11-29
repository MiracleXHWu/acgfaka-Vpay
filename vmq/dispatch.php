<?php
/**
 * ============================================================================
 * 青柚支付（/vmq）请求分流器
 * ----------------------------------------------------------------------------
 * 存放位置：/acgfaka/vmq/dispatch.php
 * 调用方式：由 /acgfaka/index.php 顶部 include（try/catch 包裹，出错不影响发卡站）
 *
 * 【为什么需要它 —— 2026-11-26 线上实测结论】
 *   本站 Nginx 伪静态把「所有 .php 请求」无条件交给根入口 /index.php，
 *   即使该 .php 文件真实存在于磁盘：
 *       GET /kernel/Kernel.php            -> 200 但内容为异次元发卡的 404 页
 *       GET /vmq/public/index.php         -> 同上
 *       GET /vmq/public/index.html        -> 200 正常静态文件
 *   即：静态文件由 Nginx 直接返回，任何 .php 都会被转发进 /index.php。
 *   因此在 /vmq/ 下放入口 index.php 永远不会被执行（这解释了之前的 403/404）。
 *
 * 【本文件做什么】
 *   在唯一可执行的根入口里，按 URL 前缀 /vmq 把请求交还给 青柚支付（ThinkPHP 8）：
 *     /vmq/                              -> 302 到 /vmq/public/index.html
 *     /vmq/public/index.php[/路径]       -> require 青柚支付 public/index.php
 *     /vmq/public/index.php?s=/xxx       -> 同上（兼容模式路由）
 *     /vmq/public/静态文件               -> 兜底输出（正常已由 Nginx 返回）
 *   请求不以 /vmq 开头时立即 return —— 对异次元发卡零影响。
 *
 * 【回滚】
 *   删除本文件即可。index.php 里的 include 会用 is_file() 判断，自动跳过。
 * ============================================================================
 */

$__vmq_prefix = '/vmq';
$__vmq_root   = __DIR__;                        // /acgfaka/vmq
$__vmq_public = $__vmq_root . '/public';
$__vmq_entry  = $__vmq_public . '/index.php';

$__vmq_path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
if (!is_string($__vmq_path) || $__vmq_path === '') {
    return;
}

$__vmq_prefix_len = strlen($__vmq_prefix);
if ($__vmq_path !== $__vmq_prefix
    && strncmp($__vmq_path, $__vmq_prefix . '/', $__vmq_prefix_len + 1) !== 0) {
    return;                                     // 不是 青柚支付的请求，交回 acg-faka
}

if (!is_file($__vmq_entry)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit("青柚支付入口缺失：{$__vmq_entry}\n请确认部署包已解压到 /acgfaka/vmq/（该目录下应有 public/ 子目录）。");
}

/* 应用内相对路径：'' 或 '/public/xxx' 或 '/index.php/xxx' */
$__vmq_rel = substr($__vmq_path, $__vmq_prefix_len);

if ($__vmq_rel === '' || $__vmq_rel === '/' || $__vmq_rel === '/public' || $__vmq_rel === '/public/') {
    header('Location: ' . $__vmq_prefix . '/public/index.html', true, 302);
    exit;
}

if (strpos($__vmq_rel, '..') !== false) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Bad request path.');
}

/* 归一为「以 public 目录为根」的应用内路径 */
$__vmq_is_public_url = (strncmp($__vmq_rel, '/public/', 8) === 0);
$__vmq_in_app = $__vmq_is_public_url ? substr($__vmq_rel, 7) : $__vmq_rel;

/* ---------------------------------------------------------------------------
 * 一、命中 PHP 入口
 *    /vmq/public/index.php/index/login   -> 脚本 /index.php，PATH_INFO /index/login
 *    /vmq/index.php/index/login          -> 同上
 * ------------------------------------------------------------------------ */
$__vmq_php_pos = strpos(strtolower($__vmq_in_app), '.php');
if ($__vmq_php_pos !== false) {
    $__vmq_script_rel = substr($__vmq_in_app, 0, $__vmq_php_pos + 4);
    $__vmq_path_info  = substr($__vmq_in_app, $__vmq_php_pos + 4);
    $__vmq_script     = $__vmq_public . $__vmq_script_rel;

    if (is_file($__vmq_script)) {
        $__vmq_url_script = $__vmq_prefix . ($__vmq_is_public_url ? '/public' : '') . $__vmq_script_rel;

        $_SERVER['SCRIPT_NAME']     = $__vmq_url_script;
        $_SERVER['SCRIPT_FILENAME'] = $__vmq_script;
        $_SERVER['PHP_SELF']        = $__vmq_url_script . $__vmq_path_info;

        $__vmq_has_route = ($__vmq_path_info !== '' && $__vmq_path_info !== '/');

        /* 伪静态可能把完整 URI 塞进 $_GET['s']（如 s=/vmq/public/index.php），
           ThinkPHP 会把它当成路由，导致「控制器不存在: Vmq」。此处清除。 */
        if (!$__vmq_has_route && isset($_GET['s'])
            && strncmp((string)$_GET['s'], $__vmq_prefix, $__vmq_prefix_len) === 0) {
            unset($_GET['s']);
        }

        if ($__vmq_has_route) {
            $_SERVER['PATH_INFO'] = $__vmq_path_info;
            $_GET['s']            = ltrim($__vmq_path_info, '/');
        } else {
            unset($_SERVER['PATH_INFO']);

            /* 既无 PATH_INFO 也无 ?s= 路由参数 —— 是「裸入口」访问，
               直接给前端首页，避免 ThinkPHP 用残缺信息去猜控制器。 */
            if (!isset($_GET['s']) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                header('Location: ' . $__vmq_prefix . '/public/index.html', true, 302);
                exit;
            }
        }

        chdir(dirname($__vmq_script));
        require $__vmq_script;
        exit;
    }
}

/* ---------------------------------------------------------------------------
 * 二、静态文件兜底（正常情况下 Nginx 已直接返回，不会走到这里）
 * ------------------------------------------------------------------------ */
$__vmq_file = $__vmq_public . $__vmq_in_app;

if (is_dir($__vmq_file)) {
    $__vmq_dir_index = rtrim($__vmq_file, '/') . '/index.html';
    if (is_file($__vmq_dir_index)) {
        $__vmq_file = $__vmq_dir_index;
    }
}

if (is_file($__vmq_file)) {
    $__vmq_ext  = strtolower((string)pathinfo($__vmq_file, PATHINFO_EXTENSION));
    $__vmq_mime = [
        'html'  => 'text/html; charset=UTF-8',
        'htm'   => 'text/html; charset=UTF-8',
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'json'  => 'application/json; charset=UTF-8',
        'map'   => 'application/json; charset=UTF-8',
        'txt'   => 'text/plain; charset=UTF-8',
        'xml'   => 'application/xml; charset=UTF-8',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'eot'   => 'application/vnd.ms-fontobject',
        'apk'   => 'application/vnd.android.package-archive',
        'zip'   => 'application/zip',
        'pdf'   => 'application/pdf',
    ];
    if (isset($__vmq_mime[$__vmq_ext])) {
        header('Content-Type: ' . $__vmq_mime[$__vmq_ext]);
    }
    header('Content-Length: ' . (string)filesize($__vmq_file));
    readfile($__vmq_file);
    exit;
}

/* ---------------------------------------------------------------------------
 * 三、未匹配
 * ------------------------------------------------------------------------ */
http_response_code(404);
header('Content-Type: text/plain; charset=UTF-8');
exit('青柚支付：路径 ' . $__vmq_path . ' 在 public/ 下没有对应文件。');
