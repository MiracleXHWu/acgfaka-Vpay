<?php
/* Smarty version 3.1.46, created on 2026-11-27 23:07:43
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Common/SecurityNav.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6b099cbf8938c6_43625825',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '83697e74890ab90d71405b91f1178e901116641e' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Common/SecurityNav.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b099cbf8938c6_43625825 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="uc-subtab">
    <a href="/user/security/personal" data-ptab="info" <?php if (active('/user/security/personal')) {?>class="active"<?php }?>><span class="material-icons-outlined">badge</span><?php echo t("个人资料");?>
</a>
    <a href="/user/security/personal?tab=edit" data-ptab="edit"><span class="material-icons-outlined">edit</span><?php echo t("修改个人信息");?>
</a>
    <a href="/user/security/password" <?php if (active('/user/security/password')) {?>class="active"<?php }?>><span class="material-icons-outlined">password</span><?php echo t("密码设置");?>
</a>
    <a href="/user/security/twoFactor" <?php if (active('/user/security/twoFactor')) {?>class="active"<?php }?>><span class="material-icons-outlined">shield</span><?php echo t("两步验证");?>
</a>
    <a href="/user/security/passkey" <?php if (active('/user/security/passkey')) {?>class="active"<?php }?>><span class="material-icons-outlined">fingerprint</span><?php echo t("通行密钥");?>
</a>
    <a href="/user/security/device" <?php if (active('/user/security/device')) {?>class="active"<?php }?>><span class="material-icons-outlined">devices</span><?php echo t("登录设备");?>
</a>
    <a href="/user/security/ipWhitelist" <?php if (active('/user/security/ipWhitelist')) {?>class="active"<?php }?>><span class="material-icons-outlined">fact_check</span><?php echo t("对接白名单");?>
</a>
    <a href="/user/security/log" <?php if (active('/user/security/log')) {?>class="active"<?php }?>><span class="material-icons-outlined">history</span><?php echo t("安全日志");?>
</a>
    <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 2) {?>
    <a href="/user/security/email" <?php if (active('/user/security/email')) {?>class="active"<?php }?>><span class="material-icons-outlined">mail</span><?php echo t("邮箱设置");?>
</a>
    <?php }?>
    <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 1) {?>
    <a href="/user/security/phone" <?php if (active('/user/security/phone')) {?>class="active"<?php }?>><span class="material-icons-outlined">smartphone</span><?php echo t("手机设置");?>
</a>
    <?php }?>
    <!--start::HOOK-->
    <?php echo hook(\App\Consts\Hook::USER_VIEW_SECURITY_NAV);?>

    <!--end::HOOK-->
</div>
<?php }
}
