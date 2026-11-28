<?php
/* Smarty version 3.1.46, created on 2026-10-31 17:04:55
  from '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Mobile/BottomNav.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6ae5af37c5adf7_55022776',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '84990a7b33f38e0d4a001e2a48bb04f5b783be98' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Mobile/BottomNav.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6ae5af37c5adf7_55022776 (Smarty_Internal_Template $_smarty_tpl) {
?><nav class="admin-mobile-bottom-nav" data-admin-mobile-bottom-nav aria-label="<?php echo t('后台主要导航');?>
">
    <a href="/admin/dashboard/index" data-admin-mobile-nav="home"><span class="material-icons-outlined" aria-hidden="true">space_dashboard</span><span><?php echo t("首页");?>
</span></a>
    <a href="/admin/order/index" data-admin-mobile-nav="orders"><span class="material-icons-outlined" aria-hidden="true">receipt_long</span><span><?php echo t("订单");?>
</span></a>
    <a href="/admin/ticket/index" data-admin-mobile-nav="tickets"><span class="admin-mobile-nav-icon"><span class="material-icons-outlined" aria-hidden="true">support_agent</span><span class="admin-mobile-ticket-badge ticket-admin-badge" aria-label="<?php echo t('没有待处理工单');?>
" hidden>0</span></span><span><?php echo t("工单");?>
</span></a>
    <a href="/admin/user/index" data-admin-mobile-nav="members"><span class="material-icons-outlined" aria-hidden="true">group</span><span><?php echo t("会员");?>
</span></a>
    <button type="button" data-admin-mobile-all aria-haspopup="dialog" aria-expanded="false"><span class="material-icons-outlined" aria-hidden="true">apps</span><span><?php echo t("全部");?>
</span></button>
</nav>
<?php }
}
