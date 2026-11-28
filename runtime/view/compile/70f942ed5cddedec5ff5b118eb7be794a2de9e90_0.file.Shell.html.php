<?php
/* Smarty version 3.1.46, created on 2026-10-31 17:04:55
  from '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Mobile/Shell.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6ae5af37c51829_74860118',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '70f942ed5cddedec5ff5b118eb7be794a2de9e90' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Mobile/Shell.html',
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
function content_6ae5af37c51829_74860118 (Smarty_Internal_Template $_smarty_tpl) {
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
