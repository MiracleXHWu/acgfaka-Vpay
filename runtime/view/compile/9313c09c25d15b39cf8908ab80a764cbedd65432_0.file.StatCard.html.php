<?php
/* Smarty version 3.1.46, created on 2026-10-31 17:06:35
  from '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Component/StatCard.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6ae5af9b70fa16_88081225',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9313c09c25d15b39cf8908ab80a764cbedd65432' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Component/StatCard.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ae5af9b70fa16_88081225 (Smarty_Internal_Template $_smarty_tpl) {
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
