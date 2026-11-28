<?php
/* Smarty version 3.1.46, created on 2026-11-17 05:55:50
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/Register.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6afb7be6cfc997_14576881',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b0ad86b4d950630615350b14128d7730a781085c' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Authentication/Register.html',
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
function content_6afb7be6cfc997_14576881 (Smarty_Internal_Template $_smarty_tpl) {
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
        <p class="auth-subtitle small mb-3"><?php echo t("注册");?>
<a class="text-link" href="/"><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</a><?php echo t("，获取更多折扣！");?>
</p>

        <form class="needs-validation">
            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="username" placeholder="<?php echo t('用户名，支持中文');?>
"
                       required>
                <label for="username"><?php echo t("用户名，支持中文");?>
</label>
            </div>

            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="password" placeholder="<?php echo t('设置登录密码');?>
"
                       minlength="6" required>
                <label for="password"><?php echo t("设置登录密码");?>
</label>
            </div>


            <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 2) {?>
                <div class="form-floating mb-4">
                    <input type="email" class="form-control" name="email" placeholder="<?php echo t('邮箱');?>
" required>
                    <label for="email"><?php echo t("邮箱");?>
</label>
                </div>
                <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_email_verification'] == 1) {?>
                    <div class="row mb-4">
                        <div class="col-sm-8 col-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="email_captcha"
                                       name="email_captcha" placeholder="<?php echo t('邮箱验证码');?>
">
                                <label class="form-label" for="email_captcha"><?php echo t("邮箱验证码");?>
</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-4">
                            <button type="button" class="w-100 btn btn-outline-primary py-3 send-email-code">
                                <?php echo t("发送验证码");?>

                            </button>
                        </div>
                    </div>
                <?php }?>
            <?php }?>


            <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 1) {?>
                <div class="form-floating mb-4">
                    <input type="number" class="form-control" name="phone" placeholder="<?php echo t('手机号');?>
" required>
                    <label for="phone"><?php echo t("手机号");?>
</label>
                </div>
                <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_phone_verification'] == 1) {?>
                    <div class="row mb-4">
                        <div class="col-sm-8 col-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="phone_captcha"
                                       name="phone_captcha" placeholder="<?php echo t('手机验证码');?>
">
                                <label class="form-label" for="phone_captcha"><?php echo t("手机验证码");?>
</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-4">
                            <button type="button" class="w-100 btn btn-outline-primary py-3 send-phone-captcha">
                                <?php echo t("发送验证码");?>

                            </button>
                        </div>
                    </div>
                <?php }?>
            <?php }?>


            <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_verification'] == 1) {?>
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
                        <img src="/user/captcha/image?action=register"
                             data-acg-refresh="/user/captcha/image?action=register"
                             class="image-code" alt="<?php echo t('更换验证码');?>
">
                    </div>
                </div>
            <?php }?>

            <div class="d-grid">
                <button type="submit" class="btn btn-gradient btn-lg"><?php echo t("注册");?>
</button>
            </div>
        </form>


        <?php if (getHookNum(\App\Consts\Hook::USER_VIEW_AUTH_REGISTER_BUTTON) > 0) {?>
            <!--begin::Separator-->
            <div class="divider small my-3">OR</div>
            <!--end::Separator-->
        <?php }?>

        <!--start::HOOK-->
        <?php echo hook(\App\Consts\Hook::USER_VIEW_AUTH_REGISTER_BUTTON);?>

        <!--end::HOOK-->


            <p class="text-center small mt-3 mb-0">
                <?php echo t("已有账号？");?>

                <a class="text-link" href="/user/authentication/login"><?php echo t("前往登录");?>
</a>
            </p>

    </div>
</main>
<!-- END Main Container -->
<?php echo ready("/assets/user/controller/auth/register.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:./Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
