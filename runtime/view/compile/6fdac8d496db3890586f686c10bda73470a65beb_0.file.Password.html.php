<?php
/* Smarty version 3.1.46, created on 2026-11-27 23:07:43
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Password.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6b099cbf879a38_16034760',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6fdac8d496db3890586f686c10bda73470a65beb' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Password.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/SecurityNav.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6b099cbf879a38_16034760 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">
    <div class="uc-card">
        <div class="uc-card__body">
            <?php $_smarty_tpl->_subTemplateRender("file:../Common/SecurityNav.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
            <form method="post" class="layui-form form-data">
                <div class="form-block">
                    <div>
                        <div class="form-header"><?php echo t("旧密码");?>
</div>
                        <div class="form-body"><input type="password" name="old_password" autocomplete="off" class="layui-input" placeholder="<?php echo t('请输入旧密码');?>
"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("新密码");?>
</div>
                        <div class="form-body"><input type="password" name="password" autocomplete="off" class="layui-input" placeholder="<?php echo t('请输入新密码');?>
"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("确认新密码");?>
</div>
                        <div class="form-body"><input type="password" name="re_password" autocomplete="off" class="layui-input" placeholder="<?php echo t('请再次输入新密码');?>
"></div>
                    </div>
                    <div style="margin-top:24px;">
                        <button type="button" class="uc-cta save-data"><span class="material-icons-outlined">save</span><?php echo t("保存修改");?>
</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo ready("/assets/user/controller/security/password.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
