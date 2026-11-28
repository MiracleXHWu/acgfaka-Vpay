<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:33:39
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Common/Header.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72dd31f1d44_68675087',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0ea4018540e8dc16bd13244d19569b409d7e1524' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Common/Header.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af72dd31f1d44_68675087 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="<?php echo lang_code();?>
" data-theme="light">
<head>
    <meta charset="utf-8">
    <title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
 - <?php echo $_smarty_tpl->tpl_vars['config']->value['title'];?>
</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">

    <link href="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
" rel="icon">

    <?php echo css(array("/assets/common/css/_.css","/assets/user/css/_user.css","/assets/static/codemirror/lib/codemirror.css","/assets/common/css/_material.css","/assets/common/fonts/material-icons.css","/assets/user/css/_glass.css"),array("/assets/common/css/font.min.css","/assets/common/js/layui/css/layui.css","/assets/common/css/select2.min.css","/assets/common/css/toastr.min.css","/assets/common/js/table/bootstrap-table.css","/assets/common/js/layer/theme/default/layer.css","/assets/common/css/component.css","/assets/user/css/global_2.css","/assets/static/codemirror/lib/codemirror.css","/assets/common/css/md-tokens.css","/assets/common/css/md-components.css","/assets/common/fonts/material-icons.css","/assets/user/css/glass.css"));?>


    <?php echo js("/assets/common/js/ready.js");?>

    <?php echo index_var();?>

    <?php echo '<script'; ?>
>(function(){try{var t=localStorage.getItem('uc-theme')||'auto';var d=t==='dark'||(t==='auto'&&window.matchMedia&&window.matchMedia('(prefers-color-scheme:dark)').matches);document.documentElement.setAttribute('data-theme',d?'dark':'light');}catch(e){document.documentElement.setAttribute('data-theme','light');}})();<?php echo '</script'; ?>
>

    <!-- 顶栏自适应收合：内容放不下时（例如英文标签更长）收进汉堡抽屉，任何宽度通用，不再溢出 -->
    <style id="uc-nav-compact">
        html.uc-force-compact .uc-nav__list,
        html.uc-force-compact .uc-nav__right .uc-nav__link{display:none!important}
        html.uc-force-compact .uc-burger{display:inline-flex!important}
        html.uc-force-compact .uc-nav__right{margin-left:auto}
        html.uc-force-compact .uc-drawer{display:block!important;position:fixed;top:0;left:0;bottom:0;z-index:1000;width:82%;max-width:320px;padding:20px 16px;overflow-y:auto;background:var(--glass-bg-strong);-webkit-backdrop-filter:var(--glass-filter-strong);backdrop-filter:var(--glass-filter-strong);border-right:1px solid var(--glass-border);transform:translateX(-104%);transition:transform .28s cubic-bezier(.4,0,.2,1)}
        html.uc-force-compact body.uc-drawer-open .uc-drawer{transform:translateX(0)}
        html.uc-force-compact .uc-drawer__shade{display:block!important;position:fixed;inset:0;z-index:999;background:rgba(20,22,30,.32);opacity:0;visibility:hidden;transition:opacity .28s ease,visibility .28s}
        html.uc-force-compact body.uc-drawer-open .uc-drawer__shade{opacity:1;visibility:visible}
        html.uc-force-compact .uc-drawer__group{margin-bottom:12px}
        html.uc-force-compact .uc-drawer__gtitle{font-size:11.5px;font-weight:700;letter-spacing:.5px;color:var(--uc-ink-dis);text-transform:uppercase;padding:8px 12px 4px}
        html.uc-force-compact .uc-drawer__link{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:12px;font-size:14.5px;font-weight:500;color:var(--uc-ink);text-decoration:none}
        html.uc-force-compact .uc-drawer__link .material-icons-outlined{font-size:21px;color:var(--uc-ink-dis)}
        html.uc-force-compact .uc-drawer__link.active{background:rgba(var(--md-primary-rgb),.14);color:var(--uc-primary-deep)}
        html.uc-force-compact .uc-drawer__link.active .material-icons-outlined{color:var(--uc-primary-deep)}
    </style>

    <!--start::HOOK-->
    <?php echo hook(\App\Consts\Hook::USER_VIEW_HEADER);?>

    <!--end::HOOK-->
</head>
<body class="uc-body" style="background: url('<?php echo $_smarty_tpl->tpl_vars['config']->value['background_url'];?>
') fixed no-repeat;background-size: cover;">
<div class="net-loading" style="display: none;">
    <div class="loading-view">
        <div class="loading-image"></div>
    </div>
</div>
<div class="bg-content uc-bg">

    <!-- ===== 顶部悬浮二级导航 ===== -->
    <div class="uc-nav-wrap">
        <nav class="uc-nav">
            <a class="uc-brand" href="/user/dashboard/index">
                <img class="uc-brand__logo" src="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
">
                <span class="uc-brand__name"><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</span>
            </a>

            <ul class="uc-nav__list">
                <li>
                    <a class="uc-nav__item" href="/user/dashboard/index" data-match="/user/dashboard/index">
                        <span class="material-icons-outlined">space_dashboard</span><?php echo t("我的主页");?>

                    </a>
                </li>

                <li class="uc-has-sub">
                    <a class="uc-nav__item" href="javascript:;">
                        <span class="material-icons-outlined">storefront</span><?php echo t("店铺");?>

                        <span class="material-icons-outlined uc-caret">expand_more</span>
                    </a>
                    <div class="uc-submenu">
                        <a class="uc-subitem" href="/user/business/index" data-match="/user/business/index">
                            <span class="material-icons-outlined">store</span><?php echo t("我的店铺");?>

                            <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']) {?><span class="uc-subitem__badge"><?php echo lang($_smarty_tpl->tpl_vars['user']->value['businessLevel']['name']);?>
</span><?php }?>
                        </a>
                        <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel'] && $_smarty_tpl->tpl_vars['user']->value['businessLevel']['supplier'] == 1) {?>
                        <a class="uc-subitem" href="/user/category/index" data-match="/user/category/index">
                            <span class="material-icons-outlined">category</span><?php echo t("商品分类");?>

                        </a>
                        <a class="uc-subitem" href="/user/commodity/index" data-match="/user/commodity/index">
                            <span class="material-icons-outlined">inventory_2</span><?php echo t("我的商品");?>

                        </a>
                        <a class="uc-subitem" href="/user/card/index" data-match="/user/card/index">
                            <span class="material-icons-outlined">vpn_key</span><?php echo t("卡密管理");?>

                        </a>
                        <a class="uc-subitem" href="/user/coupon/index" data-match="/user/coupon/index">
                            <span class="material-icons-outlined">local_offer</span><?php echo t("代卷管理");?>

                        </a>
                        <a class="uc-subitem" href="/user/order/index" data-match="/user/order/index">
                            <span class="material-icons-outlined">receipt_long</span><?php echo t("商品订单");?>

                        </a>
                        <?php }?>
                    </div>
                </li>

                <li class="uc-has-sub">
                    <a class="uc-nav__item" href="javascript:;">
                        <span class="material-icons-outlined">account_balance_wallet</span><?php echo t("财务");?>

                        <span class="material-icons-outlined uc-caret">expand_more</span>
                    </a>
                    <div class="uc-submenu">
                        <a class="uc-subitem" href="/user/recharge/index" data-match="/user/recharge/index">
                            <span class="material-icons-outlined">add_card</span><?php echo t("充值中心");?>

                        </a>
                        <a class="uc-subitem" href="/user/cash/index" data-match="/user/cash/index">
                            <span class="material-icons-outlined">paid</span><?php echo t("硬币兑现");?>

                        </a>
                        <a class="uc-subitem" href="/user/personal/purchaseRecord" data-match="/user/personal/purchaseRecord">
                            <span class="material-icons-outlined">shopping_bag</span><?php echo t("购买记录");?>

                        </a>
                        <a class="uc-subitem" href="/user/bill/index" data-match="/user/bill/index">
                            <span class="material-icons-outlined">description</span><?php echo t("我的账单");?>

                        </a>
                    </div>
                </li>

                <li class="uc-has-sub">
                    <a class="uc-nav__item" href="javascript:;">
                        <span class="material-icons-outlined">campaign</span><?php echo t("推广");?>

                        <span class="material-icons-outlined uc-caret">expand_more</span>
                    </a>
                    <div class="uc-submenu">
                        <?php if ($_smarty_tpl->tpl_vars['config']->value['promote_state'] != '0') {?>
                        <a class="uc-subitem" href="/user/agent/promote" data-match="/user/agent/promote">
                            <span class="material-icons-outlined">share</span><?php echo t("推广中心");?>

                        </a>
                        <?php }?>
                        <a class="uc-subitem" href="/user/agent/member" data-match="/user/agent/member">
                            <span class="material-icons-outlined">groups</span><?php echo t("我的下级");?>

                        </a>
                    </div>
                </li>

                <!--start::HOOK-->
                <?php echo hook(\App\Consts\Hook::USER_VIEW_MENU);?>

                <!--end::HOOK-->
            </ul>

            <div class="uc-nav__right">
                <a class="uc-nav__link" href="/" target="_blank">
                    <span class="material-icons-outlined">shopping_cart</span><?php echo t("购买商品");?>

                </a>
                <a class="uc-nav__link uc-ticket-nav-link" href="/user/ticket/index" data-match="/user/ticket">
                    <span class="material-icons-outlined">support_agent</span><?php echo t("我的工单");?>

                    <span class="uc-ticket-nav-badge is-empty" aria-label="<?php echo t('未读工单消息');?>
">0</span>
                </a>
                <div class="uc-message-center">
                    <button class="uc-message-btn" type="button" title="<?php echo t('消息通知');?>
" aria-label="<?php echo t('没有未读消息');?>
" aria-expanded="false" aria-controls="uc-message-dropdown">
                        <span class="material-icons-outlined uc-message-btn__icon">notifications_none</span>
                        <span class="uc-message-badge is-empty" aria-hidden="true">0</span>
                    </button>
                    <div class="uc-message-dropdown" id="uc-message-dropdown" role="dialog" aria-label="<?php echo t('最近消息');?>
">
                        <div class="uc-message-dropdown__head">
                            <span><span class="material-icons-outlined">notifications_active</span><?php echo t("消息通知");?>
</span>
                            <em class="uc-message-dropdown__count"><?php echo t("暂无未读");?>
</em>
                        </div>
                        <div class="uc-message-recent" aria-live="polite">
                            <div class="uc-message-recent__loading"><i></i><i></i><i></i></div>
                        </div>
                        <a class="uc-message-dropdown__all" href="/user/message/index" data-match="/user/message">
                            <span><?php echo t("查看全部消息");?>
</span><span class="material-icons-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
                <button class="uc-theme-btn" type="button" title="<?php echo t('主题模式');?>
"><span class="material-icons-outlined uc-theme-ico">brightness_auto</span></button>
                <div class="uc-user">
                    <button class="uc-user__btn" type="button">
                        <span class="uc-user__lv"><img src="<?php echo $_smarty_tpl->tpl_vars['user']->value['group']['icon'];?>
"><?php echo $_smarty_tpl->tpl_vars['user']->value['username'];?>
</span>
                        <img class="uc-user__avatar" src="<?php echo $_smarty_tpl->tpl_vars['user']->value['avatar'];?>
">
                    </button>
                    <div class="uc-submenu">
                        <a class="uc-subitem" href="/user/security/personal">
                            <span class="material-icons-outlined">badge</span><?php echo t("个人资料");?>

                        </a>
                        <a class="uc-subitem" href="/user/security/password">
                            <span class="material-icons-outlined">password</span><?php echo t("修改密码");?>

                        </a>
                        <div class="uc-submenu__sep"></div>
                        <div class="uc-subitem uc-lang-parent" tabindex="0" role="button" aria-haspopup="true" aria-expanded="false">
                            <span class="material-icons-outlined">translate</span><?php echo t("语言");?>

                            <span class="material-icons-outlined uc-lang-caret">chevron_right</span>
                            <div class="uc-submenu uc-lang-child">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['langs']->value, 'l');
$_smarty_tpl->tpl_vars['l']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['l']->value) {
$_smarty_tpl->tpl_vars['l']->do_else = false;
?>
                                    <a class="uc-subitem" href="javascript:;" data-lang-value="<?php echo $_smarty_tpl->tpl_vars['l']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['l']->value['name'];?>
</a>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                        </div>
                        <div class="uc-submenu__sep"></div>
                        <a class="uc-subitem logout" href="javascript:void(0);">
                            <span class="material-icons-outlined">logout</span><?php echo t("安全注销");?>

                        </a>
                    </div>
                </div>
            </div>

            <button class="uc-burger" type="button" aria-label="menu">
                <span class="material-icons-outlined">menu</span>
            </button>
        </nav>
    </div>

    <!-- ===== 移动抽屉(镜像顶部菜单) ===== -->
    <div class="uc-drawer">
        <a class="uc-brand" href="/user/dashboard/index" style="padding:4px 8px 16px;">
            <img class="uc-brand__logo" src="<?php echo $_smarty_tpl->tpl_vars['favicon']->value;?>
">
            <span class="uc-brand__name" style="display:inline"><?php echo $_smarty_tpl->tpl_vars['config']->value['shop_name'];?>
</span>
        </a>
        <div class="uc-drawer__group">
            <a class="uc-drawer__link" href="/user/dashboard/index" data-match="/user/dashboard/index"><span class="material-icons-outlined">space_dashboard</span><?php echo t("我的主页");?>
</a>
        </div>
        <div class="uc-drawer__group">
            <div class="uc-drawer__gtitle"><?php echo t("店铺");?>
</div>
            <a class="uc-drawer__link" href="/user/business/index" data-match="/user/business/index"><span class="material-icons-outlined">store</span><?php echo t("我的店铺");?>
</a>
            <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel'] && $_smarty_tpl->tpl_vars['user']->value['businessLevel']['supplier'] == 1) {?>
            <a class="uc-drawer__link" href="/user/category/index" data-match="/user/category/index"><span class="material-icons-outlined">category</span><?php echo t("商品分类");?>
</a>
            <a class="uc-drawer__link" href="/user/commodity/index" data-match="/user/commodity/index"><span class="material-icons-outlined">inventory_2</span><?php echo t("我的商品");?>
</a>
            <a class="uc-drawer__link" href="/user/card/index" data-match="/user/card/index"><span class="material-icons-outlined">vpn_key</span><?php echo t("卡密管理");?>
</a>
            <a class="uc-drawer__link" href="/user/coupon/index" data-match="/user/coupon/index"><span class="material-icons-outlined">local_offer</span><?php echo t("代卷管理");?>
</a>
            <a class="uc-drawer__link" href="/user/order/index" data-match="/user/order/index"><span class="material-icons-outlined">receipt_long</span><?php echo t("商品订单");?>
</a>
            <?php }?>
        </div>
        <div class="uc-drawer__group">
            <div class="uc-drawer__gtitle"><?php echo t("财务");?>
</div>
            <a class="uc-drawer__link" href="/user/recharge/index" data-match="/user/recharge/index"><span class="material-icons-outlined">add_card</span><?php echo t("充值中心");?>
</a>
            <a class="uc-drawer__link" href="/user/cash/index" data-match="/user/cash/index"><span class="material-icons-outlined">paid</span><?php echo t("硬币兑现");?>
</a>
            <a class="uc-drawer__link" href="/user/personal/purchaseRecord" data-match="/user/personal/purchaseRecord"><span class="material-icons-outlined">shopping_bag</span><?php echo t("购买记录");?>
</a>
            <a class="uc-drawer__link" href="/user/bill/index" data-match="/user/bill/index"><span class="material-icons-outlined">description</span><?php echo t("我的账单");?>
</a>
        </div>
        <div class="uc-drawer__group">
            <div class="uc-drawer__gtitle"><?php echo t("推广");?>
</div>
            <?php if ($_smarty_tpl->tpl_vars['config']->value['promote_state'] != '0') {?><a class="uc-drawer__link" href="/user/agent/promote" data-match="/user/agent/promote"><span class="material-icons-outlined">share</span><?php echo t("推广中心");?>
</a><?php }?>
            <a class="uc-drawer__link" href="/user/agent/member" data-match="/user/agent/member"><span class="material-icons-outlined">groups</span><?php echo t("我的下级");?>
</a>
        </div>
        <div class="uc-drawer__group">
            <a class="uc-drawer__link" href="/user/security/personal" data-match="/user/security/personal"><span class="material-icons-outlined">badge</span><?php echo t("个人资料");?>
</a>
            <a class="uc-drawer__link" href="/user/security/password" data-match="/user/security/password"><span class="material-icons-outlined">password</span><?php echo t("修改密码");?>
</a>
            <a class="uc-drawer__link" href="/" target="_blank"><span class="material-icons-outlined">shopping_cart</span><?php echo t("购买商品");?>
</a>
            <a class="uc-drawer__link uc-ticket-nav-link" href="/user/ticket/index" data-match="/user/ticket"><span class="material-icons-outlined">support_agent</span><?php echo t("我的工单");?>
<span class="uc-ticket-nav-badge is-empty" aria-label="<?php echo t('未读工单消息');?>
">0</span></a>
            <a class="uc-drawer__link" href="/user/message/index" data-match="/user/message"><span class="material-icons-outlined">notifications</span><?php echo t("消息中心");?>
<span class="uc-message-drawer-badge is-empty" aria-label="<?php echo t('未读消息');?>
">0</span></a>
            <a class="uc-drawer__link logout" href="javascript:void(0);"><span class="material-icons-outlined">logout</span><?php echo t("安全注销");?>
</a>
        </div>
    </div>
    <div class="uc-drawer__shade"></div>

    <?php echo '<script'; ?>
>
    (function () {
        var html = document.documentElement;
        var nav = document.querySelector('.uc-nav');
        if (!nav) return;
        var mqMobile = window.matchMedia ? window.matchMedia('(max-width: 992px)') : null;

        function fit() {
            // ≤992px 由主题原有的媒体查询接管，这里只管更宽屏幕下的“放不下就收起”
            if (mqMobile && mqMobile.matches) {
                if (html.classList.contains('uc-force-compact')) {
                    html.classList.remove('uc-force-compact');
                    document.body && document.body.classList.remove('uc-drawer-open');
                }
                return;
            }
            // 先还原成完整横向导航再量真实宽度；同一帧内完成，不会闪
            html.classList.remove('uc-force-compact');
            var overflow = nav.scrollWidth > nav.clientWidth + 2;
            if (overflow) {
                html.classList.add('uc-force-compact');
            } else if (document.body) {
                document.body.classList.remove('uc-drawer-open');
            }
        }

        fit();
        var timer;
        window.addEventListener('resize', function () {
            clearTimeout(timer);
            timer = setTimeout(fit, 120);
        });
        window.addEventListener('load', fit);
        if (document.fonts && document.fonts.ready && typeof document.fonts.ready.then === 'function') {
            document.fonts.ready.then(fit).catch(function () {});
        }
        if (window.jQuery) {
            jQuery(document).on('pjax:complete', function () { setTimeout(fit, 0); });
        }
    })();
    <?php echo '</script'; ?>
>

    <div id="pjax-container">
<?php }
}
