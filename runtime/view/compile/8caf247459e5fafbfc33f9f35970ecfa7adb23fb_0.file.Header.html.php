<?php
/* Smarty version 3.1.46, created on 2026-11-15 11:10:13
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Index/Header.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af9229591d946_11429643',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8caf247459e5fafbfc33f9f35970ecfa7adb23fb' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Index/Header.html',
      1 => 1794710396,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af9229591d946_11429643 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="<?php echo lang_code();?>
" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="keywords" content="<?php echo $_smarty_tpl->tpl_vars['config']->value['keywords'];?>
"/>
    <meta name="description" content="<?php echo $_smarty_tpl->tpl_vars['config']->value['description'];?>
"/>
    <link href="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
?v=<?php echo $_smarty_tpl->tpl_vars['app']->value['version'];?>
" rel="icon">
    <title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
 - <?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</title>
    <?php echo css(array("/assets/common/css/bootstrap.min.css","/assets/common/css/_.css","/assets/user/css/_glass.css","/assets/common/fonts/material-icons.css","/assets/user/css/index.css"),array("/assets/common/css/font.min.css","/assets/common/js/layui/css/layui.css","/assets/common/css/select2.min.css","/assets/common/css/component.css","/assets/common/js/table/bootstrap-table.css","/assets/common/js/layer/theme/default/layer.css","/assets/common/css/bootstrap.min.css","/assets/common/css/toastr.min.css","/assets/user/css/_glass.css","/assets/common/fonts/material-icons.css","/assets/user/css/index.css"));?>

    <?php echo js("/assets/common/js/ready.js");?>

    <?php echo index_var();?>

    <?php echo '<script'; ?>
>(function(){try{var t=localStorage.getItem('uc-theme')||'auto';var d=t==='dark'||(t==='auto'&&window.matchMedia&&window.matchMedia('(prefers-color-scheme:dark)').matches);document.documentElement.setAttribute('data-theme',d?'dark':'light');}catch(e){document.documentElement.setAttribute('data-theme','light');}})();<?php echo '</script'; ?>
>
    <!--start::HOOK-->
    <?php echo hook(\App\Consts\Hook::USER_GLOBAL_VIEW_HEADER);?>

    <?php echo hook(\App\Consts\Hook::USER_VIEW_INDEX_HEADER);?>

    <!--end::HOOK-->
</head>
<body class="uc-body" style="background-image: url('<?php echo $_smarty_tpl->tpl_vars['config']->value['background_url'];?>
')">

<div class="uc-topbar">
    <div class="uc-topbar__inner">
        <nav class="shop-nav">
            <a class="shop-brand" href="/">
                <img src="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
" alt="logo">
                <span class="shop-brand__name"><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</span>
            </a>

            <ul class="shop-nav__list">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, user_header_nav(), 'nav');
$_smarty_tpl->tpl_vars['nav']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['nav']->value) {
$_smarty_tpl->tpl_vars['nav']->do_else = false;
?>
                    <li><a class="shop-nav__item <?php if ($_smarty_tpl->tpl_vars['nav']->value['match']) {
echo active($_smarty_tpl->tpl_vars['nav']->value['match']);
}?>" href="<?php echo $_smarty_tpl->tpl_vars['nav']->value['url'];?>
" target="<?php echo $_smarty_tpl->tpl_vars['nav']->value['target'];?>
"><?php echo user_nav_icon($_smarty_tpl->tpl_vars['nav']->value,'nav-icon');
echo $_smarty_tpl->tpl_vars['nav']->value['name'];?>
</a></li>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </ul>

            <div class="shop-search">
                <label class="shop-search__box">
                    <i class="fa-duotone fa-regular fa-magnifying-glass"></i>
                    <input class="item-search-input" type="search" placeholder="<?php echo t('搜索商品关键词..');?>
" aria-label="<?php echo t('搜索商品关键词..');?>
">
                </label>
            </div>

            <div class="shop-nav__right">
                <?php if ($_smarty_tpl->tpl_vars['config']->value['service_url']) {?>
                    <a class="shop-icon-btn" href="<?php echo $_smarty_tpl->tpl_vars['config']->value['service_url'];?>
" target="_blank" rel="noopener noreferrer" title="<?php echo t('联系客服');?>
" aria-label="<?php echo t('联系客服');?>
"><i class="fa-duotone fa-regular fa-headset"></i></a>
                <?php }?>
                <button class="shop-icon-btn shop-theme-btn" type="button" title="<?php echo t('主题模式');?>
" aria-label="<?php echo t('主题模式');?>
">
                    <span class="material-icons-outlined shop-theme-ico">brightness_auto</span>
                </button>

                <div class="shop-lang">
                    <button class="shop-icon-btn shop-lang__btn" type="button" title="<?php echo t('语言');?>
" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-duotone fa-regular fa-globe"></i>
                    </button>
                    <div class="shop-lang__menu">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['langs']->value, 'l');
$_smarty_tpl->tpl_vars['l']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['l']->value) {
$_smarty_tpl->tpl_vars['l']->do_else = false;
?>
                            <a class="shop-menu__item" href="javascript:;" data-lang-value="<?php echo $_smarty_tpl->tpl_vars['l']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['l']->value['name'];?>
</a>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </div>
                </div>

                <?php if ($_smarty_tpl->tpl_vars['user']->value) {?>
                    <div class="shop-user">
                        <button class="shop-user__btn" type="button" aria-haspopup="true" aria-expanded="false">
                            <div class="shop-user__meta">
                                <span class="shop-user__name" id="username"><?php echo $_smarty_tpl->tpl_vars['user']->value['username'];?>
</span>
                                <span class="shop-user__balance" id="user-balance"><?php echo t("余额:");?>
 <b><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['user']->value['balance'];?>
</b></span>
                            </div>
                            <img class="shop-user__avatar" id="user-avatar" src="<?php echo $_smarty_tpl->tpl_vars['user']->value['avatar'];?>
" alt="<?php echo t('用户头像');?>
">
                        </button>
                        <div class="shop-user__menu">
                            <a class="shop-menu__item" href="/user/dashboard/index"><i class="fa-duotone fa-regular fa-user"></i><?php echo t("个人中心");?>
</a>
                            <a class="shop-menu__item" href="/user/recharge/index"><i class="fa-duotone fa-regular fa-wallet"></i><?php echo t("钱包充值");?>
</a>
                            <a class="shop-menu__item" href="/user/personal/purchaseRecord"><i class="fa-duotone fa-regular fa-receipt"></i><?php echo t("我的订单");?>
</a>
                            <a class="shop-menu__item" href="/user/security/personal"><i class="fa-duotone fa-regular fa-gear"></i><?php echo t("设置");?>
</a>
                            <div class="shop-menu__sep"></div>
                            <a class="shop-menu__item is-danger" href="/user/authentication/logout"><i class="fa-duotone fa-regular fa-right-from-bracket"></i><?php echo t("退出登录");?>
</a>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="shop-auth">
                        <a class="shop-btn shop-btn--ghost" href="/user/authentication/login"><i class="fa-duotone fa-regular fa-right-to-bracket"></i><?php echo t("登录");?>
</a>
                        <a class="shop-btn shop-btn--primary" href="/user/authentication/register"><i class="fa-duotone fa-regular fa-user-plus"></i><?php echo t("创建账号");?>
</a>
                    </div>
                <?php }?>

                <button class="shop-burger" type="button" aria-label="menu"><span class="material-icons-outlined">menu</span></button>
            </div>
        </nav>
    </div>
</div>

<!-- 窄屏 / 溢出抽屉 -->
<div class="shop-drawer">
    <a class="shop-drawer__brand" href="/"><img src="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
" alt="logo"><span><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</span></a>
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, user_header_nav(), 'nav');
$_smarty_tpl->tpl_vars['nav']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['nav']->value) {
$_smarty_tpl->tpl_vars['nav']->do_else = false;
?>
        <a class="shop-drawer__link <?php if ($_smarty_tpl->tpl_vars['nav']->value['match']) {
echo active($_smarty_tpl->tpl_vars['nav']->value['match']);
}?>" href="<?php echo $_smarty_tpl->tpl_vars['nav']->value['url'];?>
" target="<?php echo $_smarty_tpl->tpl_vars['nav']->value['target'];?>
"><?php echo user_nav_icon($_smarty_tpl->tpl_vars['nav']->value,'nav-icon');
echo $_smarty_tpl->tpl_vars['nav']->value['name'];?>
</a>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    <?php if ($_smarty_tpl->tpl_vars['config']->value['service_url']) {?>
        <a class="shop-drawer__link" href="<?php echo $_smarty_tpl->tpl_vars['config']->value['service_url'];?>
" target="_blank" rel="noopener noreferrer"><i class="fa-duotone fa-regular fa-headset"></i><?php echo t("联系客服");?>
</a>
    <?php }?>
    <?php if ($_smarty_tpl->tpl_vars['user']->value) {?>
        <a class="shop-drawer__link" href="/user/dashboard/index"><i class="fa-duotone fa-regular fa-user"></i><?php echo t("个人中心");?>
</a>
        <a class="shop-drawer__link" href="/user/recharge/index"><i class="fa-duotone fa-regular fa-wallet"></i><?php echo t("钱包充值");?>
</a>
        <a class="shop-drawer__link is-danger" href="/user/authentication/logout"><i class="fa-duotone fa-regular fa-right-from-bracket"></i><?php echo t("退出登录");?>
</a>
    <?php } else { ?>
        <a class="shop-drawer__link" href="/user/authentication/login"><i class="fa-duotone fa-regular fa-right-to-bracket"></i><?php echo t("登录");?>
</a>
        <a class="shop-drawer__link" href="/user/authentication/register"><i class="fa-duotone fa-regular fa-user-plus"></i><?php echo t("创建账号");?>
</a>
    <?php }?>
</div>
<div class="shop-drawer__shade"></div>

<?php echo '<script'; ?>
>
(function () {
    var html = document.documentElement, body = document.body;

    // 主题：亮/暗/跟随系统 三态切换（与会员中心同一 localStorage 键 uc-theme）
    (function () {
        var KEY = 'uc-theme';
        var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
        function cur() { try { return localStorage.getItem(KEY) || 'auto'; } catch (e) { return 'auto'; } }
        function apply(mode) {
            var dark = mode === 'dark' || (mode === 'auto' && mq && mq.matches);
            html.setAttribute('data-theme', dark ? 'dark' : 'light');
            var ico = document.querySelector('.shop-theme-ico');
            if (ico) ico.textContent = mode === 'dark' ? 'dark_mode' : (mode === 'light' ? 'light_mode' : 'brightness_auto');
        }
        apply(cur());
        var btn = document.querySelector('.shop-theme-btn');
        if (btn) btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var order = ['light', 'dark', 'auto'];
            var next = order[(order.indexOf(cur()) + 1) % 3];
            try { localStorage.setItem(KEY, next); } catch (err) {}
            apply(next);
        });
        if (mq && mq.addEventListener) mq.addEventListener('change', function () { if (cur() === 'auto') apply('auto'); });
    })();

    // 下拉：语言 / 用户
    function bindDrop(wrap) {
        if (!wrap) return;
        var btn = wrap.querySelector('button');
        if (!btn) return;
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = wrap.classList.contains('is-open');
            document.querySelectorAll('.shop-lang.is-open, .shop-user.is-open').forEach(function (x) { if (x !== wrap) x.classList.remove('is-open'); });
            wrap.classList.toggle('is-open', !open);
            btn.setAttribute('aria-expanded', (!open).toString());
        });
    }
    bindDrop(document.querySelector('.shop-lang'));
    bindDrop(document.querySelector('.shop-user'));
    document.addEventListener('click', function () {
        document.querySelectorAll('.shop-lang.is-open, .shop-user.is-open').forEach(function (x) { x.classList.remove('is-open'); });
    });

    // 汉堡抽屉
    document.addEventListener('click', function (e) {
        var b = e.target.closest && e.target.closest('.shop-burger');
        if (b) { e.preventDefault(); body.classList.toggle('shop-drawer-open'); return; }
        if (e.target.closest && e.target.closest('.shop-drawer__shade')) body.classList.remove('shop-drawer-open');
        var link = e.target.closest && e.target.closest('.shop-drawer__link');
        if (link && link.getAttribute('href') && link.getAttribute('href') !== 'javascript:;') body.classList.remove('shop-drawer-open');
    });

    // 放不下就收进抽屉（任何语言/宽度通用）
    var nav = document.querySelector('.shop-nav');
    function fit() {
        if (!nav) return;
        html.classList.remove('shop-compact');
        if (nav.scrollWidth > nav.clientWidth + 2) html.classList.add('shop-compact');
        else body.classList.remove('shop-drawer-open');
    }
    fit();
    var t;
    window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(fit, 120); });
    window.addEventListener('load', fit);
    if (document.fonts && document.fonts.ready && document.fonts.ready.then) document.fonts.ready.then(fit).catch(function () {});
    if (window.jQuery) jQuery(document).on('pjax:complete', function () { setTimeout(fit, 0); });
})();
<?php echo '</script'; ?>
>

<div id="pjax-container">
<?php }
}
