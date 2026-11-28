<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:33:39
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/PurchaseRecord.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72dd315f868_60072590',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fee141f22665e96e8fe732a5e10918800215368b' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/PurchaseRecord.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6af72dd315f868_60072590 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">
    <div class="uc-card">
        <div class="uc-card__head">
            <span class="material-icons-outlined">shopping_bag</span>
            <span class="uc-card__title"><?php echo t("购买记录");?>
</span>
        </div>
        <div class="uc-card__body">
            <table id="bill-table"></table>
        </div>
    </div>
</div>

<?php echo ready("/assets/user/controller/user/purchase.record.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
