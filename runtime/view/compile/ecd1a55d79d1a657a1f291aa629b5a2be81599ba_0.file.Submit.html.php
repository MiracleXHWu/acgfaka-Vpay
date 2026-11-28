<?php
/* Smarty version 3.1.46, created on 2026-11-13 22:45:28
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Submit.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af722888ed4f0_37994060',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ecd1a55d79d1a657a1f291aa629b5a2be81599ba' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Submit.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af722888ed4f0_37994060 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport"
          content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <meta charset="UTF-8">
    <title>请稍等,正在发起请求..</title>
</head>
<body>
请稍等,正在为您下单...
<form action="<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post" id="request">
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['data']->value, 'val', false, 'key');
$_smarty_tpl->tpl_vars['val']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['val']->value) {
$_smarty_tpl->tpl_vars['val']->do_else = false;
?>
    <input type="text" name="<?php echo $_smarty_tpl->tpl_vars['key']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['val']->value;?>
" hidden>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</form>
<?php echo '<script'; ?>
>
    document.getElementById("request").submit();
<?php echo '</script'; ?>
>
</body>
</html><?php }
}
