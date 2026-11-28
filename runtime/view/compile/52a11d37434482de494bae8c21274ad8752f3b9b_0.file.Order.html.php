<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:37:16
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Order.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72eac4e0251_81321519',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '52a11d37434482de494bae8c21274ad8752f3b9b' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Order.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Header.html' => 1,
    'file:../Toolbar.html' => 1,
    'file:../Component/StatCard.html' => 2,
    'file:../Footer.html' => 1,
  ),
),false)) {
function content_6af72eac4e0251_81321519 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--end::Toolbar-->
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-fluid">
            <!--begin::Row-->
            <h2 class="admin-mobile-only-section"><?php echo t("充值概览");?>
</h2>
            <div class="md-stat-grid" data-admin-mobile-stats="mini" role="region" aria-label="<?php echo t('会员订单数据概览');?>
">
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"primary",'icon'=>"fa-receipt",'label'=>"订单数量",'vclass'=>"order_count",'value'=>"—"), 0, false);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-circle-dollar",'label'=>"订单金额",'vclass'=>"order_amount",'value'=>"—"), 0, true);
?>
            </div>
            <!--end::Row-->

            <!--begin::Tables Widget 9-->
            <h2 class="admin-mobile-only-section"><?php echo t("充值订单");?>
</h2>
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary clear me-3">
                            <i class="fa-duotone fa-regular fa-trash-can-clock"></i> <?php echo t("一键清理无用订单");?>

                        </button>
                        <button class="btn btn-sm btn-light-success btn-app-export me-3"><i class="fa-duotone fa-regular fa-down-to-line"></i>
                            <?php echo t("导出筛选订单");?>

                        </button>
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="recharge-order-table" ></table>
                </div>
            </div>
            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/user/recharge.order.js");?>

<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_ORDER_FOOTER);?>

<!--end::HOOK-->
<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
