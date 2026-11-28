<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:09:00
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Mobile/Shell.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c59c4543a1_61778935',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dfe0cc4c8c544a3096680b12f5f15958a4f22958' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Mobile/Shell.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./AppBar.html' => 1,
    'file:./BottomNav.html' => 1,
    'file:./OverlayHost.html' => 1,
  ),
),false)) {
function content_6af6c59c4543a1_61778935 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="admin-mobile-shell" class="admin-mobile-shell" aria-hidden="true">
    <button class="admin-mobile-restore" type="button" data-admin-mobile-layout="auto"><?php echo t("返回手机版");?>
</button>
    <?php $_smarty_tpl->_subTemplateRender("file:./AppBar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <?php $_smarty_tpl->_subTemplateRender("file:./BottomNav.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <?php $_smarty_tpl->_subTemplateRender("file:./OverlayHost.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</div>
<?php }
}
