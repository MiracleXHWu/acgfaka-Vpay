<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:09:00
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Toolbar.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c59c41f114_37890974',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6d83bfc6bcf03aa40c9494401acf693d4030ab02' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Toolbar.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af6c59c41f114_37890974 (Smarty_Internal_Template $_smarty_tpl) {
?><!--begin::Toolbar (Material page header + tabs)-->
<div class="toolbar md-page-header" id="kt_toolbar">
    <!--begin::Container-->
    <div id="kt_toolbar_container" class="container-fluid">
        <!--begin::Title-->
        <h1 class="md-page-title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
        <!--end::Title-->
        <!--begin::Tabs (sibling-page nav)-->
        <?php if (is_array($_smarty_tpl->tpl_vars['toolbar']->value)) {?>
        <nav class="md-tabs">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['toolbar']->value, 'bar');
$_smarty_tpl->tpl_vars['bar']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['bar']->value) {
$_smarty_tpl->tpl_vars['bar']->do_else = false;
?>
            <a href="<?php echo $_smarty_tpl->tpl_vars['bar']->value['url'];?>
" class="md-tab<?php if (getLocalRouter() == $_smarty_tpl->tpl_vars['bar']->value['url']) {?> active<?php }?>"><?php echo $_smarty_tpl->tpl_vars['bar']->value['name'];?>
</a>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </nav>
        <?php }?>
        <!--end::Tabs-->
    </div>
    <!--end::Container-->
</div>
<!--end::Toolbar-->
<?php }
}
