<?php
/* Smarty version 3.1.46, created on 2026-11-17 06:16:44
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/ForgetPhone.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6afb80cc14c541_20888161',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8fe365c5a7c339508ccf4beaf71be58cf3ec3ddd' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/ForgetPhone.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./Header.html' => 1,
    'file:./Footer.html' => 1,
  ),
),false)) {
function content_6afb80cc14c541_20888161 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:./Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!-- Main Container -->
<main class="auth-wrapper">
    <div class="auth-card">

        <div class="brand-header">
            <div class="brand-logo">
                <img src="/favicon.ico" alt="Logo" class="brand-icon">
            </div>
        </div>
        <p class="auth-subtitle small mb-3"><?php echo t("手机号遗失？");?>
<a class="text-link" href="/"><?php echo t("联系客服");?>
</a><?php echo t("协助帮忙找回！");?>
</p>

        <form class="needs-validation">
            <div class="form-floating mb-4">
                <input type="number" class="form-control" name="username" placeholder="<?php echo t('手机号');?>
" required>
                <label for="username"><?php echo t("手机号");?>
</label>
            </div>

            <div class="row mb-4">
                <div class="col-sm-8 col-8">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="captcha"
                               name="captcha" placeholder="<?php echo t('验证码');?>
">
                        <label class="form-label" for="captcha"><?php echo t("验证码");?>
</label>
                    </div>
                </div>
                <div class="col-sm-4 col-4">
                    <button type="button" class="w-100 btn btn-outline-primary py-3 send-phone-captcha">
                        <?php echo t("发送验证码");?>

                    </button>
                </div>
            </div>

            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="password" placeholder="<?php echo t('设置登录密码');?>
"
                       minlength="6" required>
                <label for="password"><?php echo t("设置登录密码");?>
</label>
            </div>


            <div class="d-grid">
                <button type="submit" class="btn btn-gradient btn-lg"><?php echo t("确认重置");?>
</button>
            </div>
        </form>


            <p class="text-center small mt-3 mb-0">
                <?php echo t("想起密码？");?>

                <a class="text-link" href="/user/authentication/login"><?php echo t("前往登录");?>
</a>
            </p>
    </div>
</main>
<!-- END Main Container -->
<?php echo ready("/assets/user/controller/auth/forget.phone.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:./Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
