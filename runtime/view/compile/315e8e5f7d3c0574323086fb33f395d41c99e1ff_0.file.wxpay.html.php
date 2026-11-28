<?php
/* Smarty version 3.1.46, created on 2026-11-14 22:07:47
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Pay/Epay/View/wxpay.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af86b33aa5946_37781547',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '315e8e5f7d3c0574323086fb33f395d41c99e1ff' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Pay/Epay/View/wxpay.html',
      1 => 1794499250,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Epay/View/_cashier.html' => 1,
  ),
),false)) {
function content_6af86b33aa5946_37781547 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:Epay/View/_cashier.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('code'=>"wxpay",'name'=>"微信支付",'way'=>"扫码支付",'scan'=>"打开微信，扫一扫付款",'inapp'=>"长按上方二维码，识别后付款",'mobile'=>"长按二维码保存图片，再用微信扫一扫从相册识别",'appBtn'=>'','accent'=>"#07C160",'deep'=>"#06A64F",'soft'=>"#E3F7EC"), 0, false);
}
}
