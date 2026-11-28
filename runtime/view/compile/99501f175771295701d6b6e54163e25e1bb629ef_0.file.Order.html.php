<?php
/* Smarty version 3.1.46, created on 2026-11-15 11:59:19
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Order.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af92e17855465_05592524',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '99501f175771295701d6b6e54163e25e1bb629ef' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Order.html',
      1 => 1794710396,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Header.html' => 1,
    'file:../Toolbar.html' => 1,
    'file:../Component/StatCard.html' => 3,
    'file:../Footer.html' => 1,
  ),
),false)) {
function content_6af92e17855465_05592524 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<style>
    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-order-secret-layer .md-secret {
            gap: 18px;
            padding: 2px 0 0;
        }

        html[data-admin-layout="mobile"] .md-order-secret-layer .md-secret__code {
            max-height: min(46dvh, 380px);
            border: 0;
            border-radius: 16px;
            padding: 16px;
        }

        html[data-admin-layout="mobile"] .md-order-secret-layer .md-secret__bar {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
        }

        html[data-admin-layout="mobile"] .md-order-secret-layer .md-secret__btn {
            min-height: 50px;
            justify-content: center;
            padding-inline: 10px;
        }

        html[data-admin-layout="mobile"] .md-order-widget-detail .md-detail__row {
            grid-template-columns: minmax(82px, 32%) minmax(0, 1fr);
        }
    }
</style>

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
            <h2 class="admin-mobile-only-section"><?php echo t("订单概览");?>
</h2>
            <div class="md-stat-grid" data-admin-mobile-stats="mini" role="region" aria-label="<?php echo t('订单数据概览');?>
">
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"primary",'icon'=>"fa-receipt",'label'=>"订单数量",'vclass'=>"order_count",'value'=>"—"), 0, false);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-circle-dollar",'label'=>"订单金额",'vclass'=>"order_amount",'value'=>"—"), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"danger",'icon'=>"fa-filter-circle-dollar",'label'=>"手续费",'vclass'=>"order_cost",'value'=>"—"), 0, true);
?>
            </div>
            <!--end::Row-->

            <!--begin::Tables Widget 9-->
            <h2 class="admin-mobile-only-section"><?php echo t("订单列表");?>
</h2>
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary clear me-3"><i class="fa-duotone fa-regular fa-trash-can-clock"></i>
                            <?php echo t("一键清理无用订单");?>

                        </button>
                        <button class="btn btn-sm btn-light-success btn-app-export me-3"><i class="fa-duotone fa-regular fa-down-to-line"></i>
                            <?php echo t("导出筛选订单");?>

                        </button>
                        <!--start::HOOK-->
                        <?php echo hook(\App\Consts\Hook::ADMIN_VIEW_ORDER_TOOLBAR);?>

                        <!--end::HOOK-->
                        <span class="badge badge-light-primary fs-8"><?php echo t("Tips：上方订单数据显示会根据下方的查询条件进行筛选显示。");?>
</span>
                    </div>
                </div>
                <!--end::Header-->

                <div class="card-body py-3">
                    <table id="order-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_ORDER_FOOTER);?>

<!--end::HOOK-->
<?php echo ready("/assets/admin/controller/trade/order.js?rev=1172-shared-retry-2");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
