<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:48:33
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Bill.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af7315193f4e3_32229979',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd47c5948a7373f056d86ecde743bdb934e40a648' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Bill.html',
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
function content_6af7315193f4e3_32229979 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">
    <div class="uc-card">
        <div class="uc-card__head">
            <span class="material-icons-outlined">description</span>
            <span class="uc-card__title"><?php echo t("我的账单");?>
</span>
        </div>
        <div class="uc-card__body">
            <table id="bill-table"></table>
        </div>
    </div>
</div>

<?php echo ready("/assets/user/controller/user/bill.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
