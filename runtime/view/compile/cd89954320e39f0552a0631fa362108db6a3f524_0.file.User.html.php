<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:36:07
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/User.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72e67b08bd3_26880679',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cd89954320e39f0552a0631fa362108db6a3f524' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/User.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Header.html' => 1,
    'file:../Toolbar.html' => 1,
    'file:../Component/StatCard.html' => 6,
    'file:../Footer.html' => 1,
  ),
),false)) {
function content_6af72e67b08bd3_26880679 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    .layui-popup .layui-layer-content {
        position: relative !important;
        overflow: auto !important;
    }

    .md-user-wechat-qr {
        display: grid;
        min-height: 245px;
        place-items: center;
        overflow: hidden;
    }

    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-user-qr-layer .layui-layer-content {
            display: grid;
            place-items: center;
        }

        html[data-admin-layout="mobile"] .md-user-wechat-qr {
            width: 100%;
            min-height: 220px;
        }

        html[data-admin-layout="mobile"] .md-user-business-detail .md-detail__row {
            grid-template-columns: minmax(82px, 32%) minmax(0, 1fr);
        }

        html[data-admin-layout="mobile"] .md-user-wechat-qr-trigger {
            min-width: 72px;
            min-height: 44px;
        }
    }
</style>
<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_USER_HEADER);?>

<!--end::HOOK-->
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
            <h2 class="admin-mobile-only-section"><?php echo t("会员概览");?>
</h2>
            <div class="md-stat-grid" data-admin-mobile-stats="mini" role="region" aria-label="<?php echo t('会员数据概览');?>
">
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"primary",'icon'=>"fa-users",'label'=>"总用户",'value'=>$_smarty_tpl->tpl_vars['userCount']->value), 0, false);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-shop",'label'=>"商家",'value'=>$_smarty_tpl->tpl_vars['businessCount']->value), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"primary",'icon'=>"fa-wallet",'label'=>"当前余额",'value'=>$_smarty_tpl->tpl_vars['balance']->value,'itemClass'=>"md-stat-grid__item--wide"), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-money-bill-wave",'label'=>"总充值",'value'=>$_smarty_tpl->tpl_vars['recharge']->value,'itemClass'=>"md-stat-grid__item--wide"), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"warning",'icon'=>"fa-coins",'label'=>"当前硬币",'value'=>$_smarty_tpl->tpl_vars['coin']->value,'itemClass'=>"md-stat-grid__item--wide"), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-coins",'label'=>"总获得硬币",'value'=>$_smarty_tpl->tpl_vars['totalCoin']->value,'itemClass'=>"md-stat-grid__item--wide"), 0, true);
?>
            </div>
            <!--end::Row-->

            <!--begin::Tables Widget 9-->
            <h2 class="admin-mobile-only-section"><?php echo t("会员列表");?>
</h2>
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary handle me-3"><i class="fa-duotone fa-regular fa-user-pen"></i><?php echo t("修改会员等级");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-app-del me-3"><i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("移除选中用户");?>
 </button>
                        <!--start::HOOK-->
                        <?php echo hook(\App\Consts\Hook::ADMIN_VIEW_USER_TOOLBAR);?>

                        <!--end::HOOK-->
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="user-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/user/index.js");?>

<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_USER_FOOTER);?>

<!--end::HOOK-->
<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
