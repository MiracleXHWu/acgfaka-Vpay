<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:34:02
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Ticket.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72dea55bbc1_72306507',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0b74b49ad10d099a6c59f63d9ac4dd0d379ad1e2' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Ticket.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6af72dea55bbc1_72306507 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main uc-ticket-page">
    <section class="uc-ticket-hero">
        <div class="uc-ticket-hero__copy">
            <span class="uc-ticket-eyebrow"><span class="material-icons-outlined">verified_user</span><?php echo t("专属支持中心");?>
</span>
            <h1><?php echo t("我的工单");?>
</h1>
            <p><?php echo t("购买前有疑问，或购买后需要帮助，都可以在这里和客服持续沟通。");?>
</p>
        </div>
        <a class="uc-ticket-primary" href="/user/ticket/create">
            <span class="material-icons-outlined">add_comment</span>
            <span><strong><?php echo t("创建工单");?>
</strong><small><?php echo t("通常很快会收到回复");?>
</small></span>
            <span class="material-icons-outlined uc-ticket-primary__arrow">arrow_forward</span>
        </a>
    </section>

    <section class="uc-ticket-stats" aria-label="<?php echo t('工单状态概览');?>
">
        <button type="button" class="uc-ticket-stat is-active" data-status="">
            <span class="uc-ticket-stat__icon"><span class="material-icons-outlined">inbox</span></span>
            <span class="uc-ticket-stat__copy"><small><?php echo t("全部工单");?>
</small><strong data-stat="all">0</strong></span>
        </button>
        <button type="button" class="uc-ticket-stat" data-status="0">
            <span class="uc-ticket-stat__icon uc-ticket-stat__icon--waiting"><span class="material-icons-outlined">support_agent</span></span>
            <span class="uc-ticket-stat__copy"><small><?php echo t("待客服回复");?>
</small><strong data-stat="pending_admin">0</strong></span>
        </button>
        <button type="button" class="uc-ticket-stat" data-status="1">
            <span class="uc-ticket-stat__icon uc-ticket-stat__icon--reply"><span class="material-icons-outlined">mark_chat_unread</span></span>
            <span class="uc-ticket-stat__copy"><small><?php echo t("待我回复");?>
</small><strong data-stat="pending_user">0</strong></span>
        </button>
        <button type="button" class="uc-ticket-stat" data-status="2">
            <span class="uc-ticket-stat__icon uc-ticket-stat__icon--done"><span class="material-icons-outlined">task_alt</span></span>
            <span class="uc-ticket-stat__copy"><small><?php echo t("已经解决");?>
</small><strong data-stat="resolved">0</strong></span>
        </button>
        <button type="button" class="uc-ticket-stat" data-status="3">
            <span class="uc-ticket-stat__icon uc-ticket-stat__icon--closed"><span class="material-icons-outlined">lock</span></span>
            <span class="uc-ticket-stat__copy"><small><?php echo t("已经关闭");?>
</small><strong data-stat="closed">0</strong></span>
        </button>
    </section>

    <section class="uc-card uc-ticket-board">
        <div class="uc-ticket-toolbar">
            <div class="uc-ticket-toolbar__title">
                <span class="material-icons-outlined">forum</span>
                <div><strong><?php echo t("工单记录");?>
</strong><small><?php echo t("点击任意工单即可查看完整沟通记录");?>
</small></div>
            </div>
            <div class="uc-ticket-tools">
                <label class="uc-ticket-search">
                    <span class="material-icons-outlined">search</span>
                    <input type="search" name="ticket-keyword" placeholder="<?php echo t('搜索工单号或标题');?>
" autocomplete="off">
                    <button type="button" class="uc-ticket-search__clear" aria-label="<?php echo t('清空搜索');?>
"><span class="material-icons-outlined">close</span></button>
                </label>
                <label class="uc-ticket-select">
                    <span class="uc-ticket-select__label"><?php echo t("类型");?>
</span>
                    <select name="ticket-type" aria-label="<?php echo t('按工单类型筛选');?>
">
                        <option value=""><?php echo t("全部类型");?>
</option>
                        <option value="0"><?php echo t("售前咨询");?>
</option>
                        <option value="1"><?php echo t("售后支持");?>
</option>
                    </select>
                    <span class="material-icons-outlined">expand_more</span>
                </label>
            </div>
        </div>

        <div class="uc-ticket-loading" aria-live="polite">
            <div class="uc-ticket-skeleton"></div>
            <div class="uc-ticket-skeleton"></div>
            <div class="uc-ticket-skeleton"></div>
        </div>
        <div class="uc-ticket-list" aria-live="polite"></div>
        <div class="uc-ticket-empty" hidden>
            <span class="uc-ticket-empty__art"><span class="material-icons-outlined">mark_chat_read</span></span>
            <strong><?php echo t("这里还没有工单");?>
</strong>
            <p><?php echo t("遇到疑问时，不必反复寻找客服入口，创建一张工单就能持续跟进。");?>
</p>
            <a href="/user/ticket/create"><span class="material-icons-outlined">add</span><?php echo t("创建第一张工单");?>
</a>
        </div>
        <div class="uc-ticket-error" hidden>
            <span class="material-icons-outlined">cloud_off</span>
            <div><strong><?php echo t("暂时无法读取工单");?>
</strong><small><?php echo t("请检查网络后再试一次");?>
</small></div>
            <button type="button"><?php echo t("重新加载");?>
</button>
        </div>
        <div class="uc-ticket-pagination" hidden>
            <button type="button" data-page-action="prev"><span class="material-icons-outlined">chevron_left</span><?php echo t("上一页");?>
</button>
            <span class="uc-ticket-pagination__meta"></span>
            <button type="button" data-page-action="next"><?php echo t("下一页");?>
<span class="material-icons-outlined">chevron_right</span></button>
        </div>
    </section>
</div>

<?php echo ready("/assets/user/controller/user/ticket.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
