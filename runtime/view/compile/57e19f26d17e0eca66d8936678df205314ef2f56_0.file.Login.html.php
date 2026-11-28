<?php
/* Smarty version 3.1.46, created on 2026-11-14 15:52:37
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/Login.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af81345ae1104_08176130',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '57e19f26d17e0eca66d8936678df205314ef2f56' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/Login.html',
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
function content_6af81345ae1104_08176130 (Smarty_Internal_Template $_smarty_tpl) {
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
        <p class="auth-subtitle small mb-3"><?php echo t("登入");?>
<a class="text-link" href="/"><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</a><?php echo t("，获取更多折扣！");?>
</p>

        <form method="post" class="needs-validation">
            <div class="form-floating mb-4">
                <input type="text" class="form-control" id="username" name="username" placeholder="<?php echo t('用户名/手机号/邮箱');?>
"
                       autocomplete="username webauthn" required>
                <label for="username"><?php echo t("用户名/手机号/邮箱");?>
</label>
            </div>

            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••"
                       autocomplete="current-password" minlength="6" required>
                <label for="password"><?php echo t("密码");?>
</label>
            </div>

            <?php if ($_smarty_tpl->tpl_vars['config']->value['login_verification'] == 1) {?>
                <div class="row mb-4">
                    <div class="col-sm-6 col-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="image-captcha" name="captcha"
                                   placeholder="<?php echo t('请输入验证码');?>
">
                            <label class="form-label" for="image-captcha"><?php echo t("图形验证码");?>
</label>
                        </div>
                    </div>
                    <div class="col-sm-6 col-6 d-flex align-items-center">
                        <img src="/user/captcha/image?action=login"
                             data-acg-refresh="/user/captcha/image?action=login"
                             class="image-code" alt="<?php echo t('更换验证码');?>
">
                    </div>
                </div>
            <?php }?>

            <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
                <div class="form-check">
                    <input id="rememberMe" name="remember" type="checkbox" value="1">
                    <label for="rememberMe"><?php echo t("保持会话");?>
</label>
                </div>
                <a href="<?php if ($_smarty_tpl->tpl_vars['config']->value['forget_type'] == 0) {?>/user/authentication/emailForget<?php } else { ?>/user/authentication/phoneForget<?php }?>" class="text-link small"><?php echo t("忘记密码？");?>
</a>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-gradient btn-lg"><?php echo t("登录");?>
</button>
                <button type="button" id="passkey-login" class="btn btn-passkey" hidden>
                    <span class="btn-passkey__badge" aria-hidden="true">
                        <svg class="btn-passkey__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8.5" cy="7.5" r="3.5"/>
                            <path d="M2.5 20c0-3.6 2.7-6.5 6-6.5 1.2 0 2.3.3 3.2.9"/>
                            <circle cx="17.5" cy="10.5" r="3"/>
                            <path d="M17.5 13.5V21M17.5 18h2.2M17.5 20.6h1.6"/>
                        </svg>
                    </span>
                    <span><?php echo t("使用通行密钥登录");?>
</span>
                </button>
            </div>
        </form>


        <?php if (getHookNum(\App\Consts\Hook::USER_VIEW_AUTH_LOGIN_BUTTON) > 0) {?>
            <!--begin::Separator-->
            <div class="divider small my-3">OR</div>
            <!--end::Separator-->
        <?php }?>

        <!--start::HOOK-->
        <?php echo hook(\App\Consts\Hook::USER_VIEW_AUTH_LOGIN_BUTTON);?>

        <!--end::HOOK-->

        <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_state'] == 1) {?>
        <p class="text-center small mt-3 mb-0">
            <?php echo t("还没有账号？");?>

            <a class="text-link" href="/user/authentication/register"><?php echo t("立即注册");?>
</a>
        </p>
        <?php }?>
    </div>
</main>
<!-- END Main Container -->
<?php echo ready("/assets/user/js/webauthn.js");?>

<?php echo ready("/assets/user/controller/auth/login.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:./Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
