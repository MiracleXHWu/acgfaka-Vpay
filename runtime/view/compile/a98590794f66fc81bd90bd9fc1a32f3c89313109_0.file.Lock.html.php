<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:08:48
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Authentication/Lock.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c5901a19b5_51788235',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a98590794f66fc81bd90bd9fc1a32f3c89313109' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Authentication/Lock.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af6c5901a19b5_51788235 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="<?php echo lang_code();?>
">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta name="color-scheme" content="light dark"/>
    <meta name="robots" content="noindex, nofollow"/>
    <title><?php echo t("锁定");?>
 - <?php echo $_smarty_tpl->tpl_vars['config']->value['title'];?>
</title>
    <?php echo '<script'; ?>
>(function(){try{var p=localStorage.getItem('admin-theme')||'auto';var d=p==='auto'?(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):p;var e=document.documentElement;e.setAttribute('data-theme',d);e.setAttribute('data-theme-pref',p);}catch(_){document.documentElement.setAttribute('data-theme','light');}})();<?php echo '</script'; ?>
>
    <?php echo css(array("/assets/common/css/_.css","/assets/admin/css/_login.css"),array("/assets/admin/css/style.bundle.css","/assets/common/css/font.min.css","/assets/common/js/layui/css/layui.css","/assets/common/css/select2.min.css","/assets/common/css/component.css","/assets/common/css/toastr.min.css","/assets/common/js/table/bootstrap-table.css","/assets/common/js/layer/theme/default/layer.css","/assets/admin/css/login/base.css","/assets/admin/css/login/glass.css","/assets/admin/css/login/lock.css","/assets/admin/css/login/app.css"));?>


    <?php echo js("/assets/common/js/ready.js");?>

    <?php echo admin_var();?>

</head>
<?php if (!$_smarty_tpl->tpl_vars['config']->value['background_url'] || $_smarty_tpl->tpl_vars['config']->value['background_url'] == '/assets/admin/images/login/bg.jpg') {?>
<body class="lk lk--builtin">
<div class="lk-wall" aria-hidden="true">
<?php } else { ?>
<body class="lk lk--custom">
<div class="lk-wall" aria-hidden="true" data-lk-src="<?php echo $_smarty_tpl->tpl_vars['config']->value['background_url'];?>
" style="--lk-wall: url('<?php echo $_smarty_tpl->tpl_vars['config']->value['background_url'];?>
')">
<?php }?>
    <div class="lk-wall__img"></div>
    <div class="lk-wall__blur"></div>
    <div class="lk-wall__shade"></div>
</div>

<div class="lk-extras">
    <div class="lk-extra">
        <button type="button" class="lk-orb lk-glass" id="lk-theme-btn" data-lk-menu="lk-theme-menu"
                aria-haspopup="menu" aria-expanded="false" aria-controls="lk-theme-menu"
                aria-label="<?php echo t('外观模式');?>
" title="<?php echo t('外观模式');?>
">
            <svg class="lk-orb__ico" data-pref="light" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2.5v2M12 19.5v2M4.6 4.6l1.4 1.4M18 18l1.4 1.4M2.5 12h2M19.5 12h2M4.6 19.4 6 18M18 6l1.4-1.4"/>
            </svg>
            <svg class="lk-orb__ico" data-pref="dark" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z"/>
            </svg>
            <svg class="lk-orb__ico" data-pref="auto" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8.5"/>
                <path d="M12 3.5v17a8.5 8.5 0 0 0 0-17Z" class="lk-orb__fill"/>
            </svg>
        </button>
        <div class="lk-menu lk-glass" id="lk-theme-menu" role="menu" aria-labelledby="lk-theme-btn">
            <div class="lk-menu__title" aria-hidden="true"><?php echo t("外观模式");?>
</div>
            <button type="button" class="lk-menu__item" role="menuitemradio" tabindex="-1" aria-checked="false" data-lk-theme="light">
                <svg class="lk-menu__check" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <span><?php echo t("亮色");?>
</span>
            </button>
            <button type="button" class="lk-menu__item" role="menuitemradio" tabindex="-1" aria-checked="false" data-lk-theme="dark">
                <svg class="lk-menu__check" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <span><?php echo t("暗色");?>
</span>
            </button>
            <button type="button" class="lk-menu__item" role="menuitemradio" tabindex="-1" aria-checked="false" data-lk-theme="auto">
                <svg class="lk-menu__check" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <span><?php echo t("跟随系统");?>
</span>
            </button>
        </div>
    </div>
</div>

<main class="lk-main">
    <div class="lk-clock" aria-hidden="true" data-lk-clock>
        <div class="lk-date" data-lk-date></div>
        <div class="lk-time" data-lk-time></div>
    </div>

    <section class="lk-auth" aria-labelledby="lk-name">
        <header class="lk-id">
            <div class="lk-avatar lk-glass">
                <img src="<?php echo $_smarty_tpl->tpl_vars['lockAvatar']->value;?>
" alt="" width="96" height="96" decoding="async" onerror="this.src='/favicon.ico'">
            </div>
            <h1 class="lk-sr" id="lk-name"><?php echo $_smarty_tpl->tpl_vars['lockNickname']->value;?>
</h1>
        </header>

        <form id="lk-form" class="lk-form" method="post" novalidate data-lock-goto="<?php echo $_smarty_tpl->tpl_vars['lockGoto']->value;?>
">
            <div class="lk-fields lk-glass">
                <div class="lk-field lk-field--pass">
                    <label class="lk-sr" for="lk-pass"><?php echo t("密码");?>
</label>
                    <svg class="lk-field__ico" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4.8" y="10.4" width="14.4" height="9.8" rx="2.6"/>
                        <path d="M8.2 10.4V7.9a3.8 3.8 0 0 1 7.6 0v2.5"/>
                    </svg>
                    <input id="lk-pass" name="password" class="lk-input" type="password"
                           autocomplete="current-password" placeholder="<?php echo t('输入密码解锁');?>
" required autofocus>
                    <button type="button" class="lk-eye" id="lk-eye" aria-controls="lk-pass" aria-pressed="false"
                            aria-label="<?php echo t('显示密码');?>
" title="<?php echo t('显示密码');?>
">
                        <svg data-eye="open" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2.8 12s3.4-6.2 9.2-6.2 9.2 6.2 9.2 6.2-3.4 6.2-9.2 6.2S2.8 12 2.8 12Z"/>
                            <circle cx="12" cy="12" r="2.8"/>
                        </svg>
                        <svg data-eye="shut" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9.9 5.9A9.6 9.6 0 0 1 12 5.8c5.8 0 9.2 6.2 9.2 6.2a16.4 16.4 0 0 1-2.4 3.2M6.6 7.3A16.1 16.1 0 0 0 2.8 12s3.4 6.2 9.2 6.2a9.3 9.3 0 0 0 4.4-1.1"/>
                            <path d="M10 10a2.8 2.8 0 0 0 4 4M4 4l16 16"/>
                        </svg>
                    </button>
                    <button type="submit" class="lk-go" aria-label="<?php echo t('解锁');?>
" title="<?php echo t('解锁');?>
">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h13.5M13 6.5l5.5 5.5-5.5 5.5"/></svg>
                    </button>
                </div>
            </div>

            <div class="lk-note" id="lk-note" role="status" aria-live="polite">
                <div class="lk-note__inner">
                    <p class="lk-note__pill lk-glass">
                        <span class="lk-note__icon" aria-hidden="true"></span>
                        <span class="lk-note__text" id="lk-note-text"></span>
                    </p>
                </div>
            </div>

            <button type="submit" class="lk-submit">
                <span class="lk-submit__label" data-lk-label="<?php echo t('解锁');?>
"><?php echo t("解锁");?>
</span>
            </button>

            <div class="lk-row lk-row--split" style="justify-content:center;">
                <?php if ($_smarty_tpl->tpl_vars['lockHasPasskey']->value) {?>
                <button type="button" class="lk-link" id="lk-passkey">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:5px" aria-hidden="true"><circle cx="7.6" cy="12" r="3.4"/><path d="M11 12h8.4M17.4 12v2.4M20 12v1.8"/></svg><?php echo t("通行密钥解锁");?>

                </button>
                <?php }?>
                <a class="lk-link" href="/admin/authentication/logout"><?php echo t("改用其他账号登录");?>
</a>
            </div>
        </form>
    </section>
</main>

<?php echo js("/assets/admin/js/login/scene.js");?>

<?php echo js("/assets/admin/js/webauthn.js");?>

<?php echo ready("/assets/admin/controller/auth/lock.js");?>


<?php echo js(array("/assets/common/js/_.js"),array("/assets/common/js/util/dict.js","/assets/common/js/jquery.min.js","/assets/common/js/toastr.min.js","/assets/common/js/component/loading.js","/assets/common/js/util.js","/assets/common/js/layer/layer.js","/assets/common/js/jquery.pjax.min.js","/assets/common/js/message.js","/assets/common/js/component.js"));?>

</body>
</html>
<?php }
}
