<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:35:55
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Component/StatCard.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72e5bba8579_39628375',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e8a89cbc27eb0c86474fa2df2e8cd25a5fe16a7f' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Component/StatCard.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af72e5bba8579_39628375 (Smarty_Internal_Template $_smarty_tpl) {
?><!--begin::StatCard (Material icon+number) — params: accent, icon, label, value, vclass, itemClass-->
<div class="md-stat-grid__item <?php echo (($tmp = @$_smarty_tpl->tpl_vars['itemClass']->value)===null||$tmp==='' ? '' : $tmp);?>
">
    <div class="md-stat md-stat--<?php echo (($tmp = @$_smarty_tpl->tpl_vars['accent']->value)===null||$tmp==='' ? 'primary' : $tmp);?>
">
        <div class="md-stat__icon"><i class="fa-duotone fa-regular <?php echo (($tmp = @$_smarty_tpl->tpl_vars['icon']->value)===null||$tmp==='' ? 'fa-chart-simple' : $tmp);?>
"></i></div>
        <div class="md-stat__body">
            <div class="md-stat__label"><?php echo t($_smarty_tpl->tpl_vars['label']->value);?>
</div>
            <div class="md-stat__value <?php echo (($tmp = @$_smarty_tpl->tpl_vars['vclass']->value)===null||$tmp==='' ? '' : $tmp);?>
"><?php echo (($tmp = @$_smarty_tpl->tpl_vars['value']->value)===null||$tmp==='' ? '' : $tmp);?>
</div>
        </div>
    </div>
</div>
<!--end::StatCard-->
<?php }
}
