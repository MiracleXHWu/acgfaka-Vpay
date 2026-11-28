<?php
/* Smarty version 3.1.46, created on 2026-10-31 17:06:18
  from '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Trade/Card.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6ae5af8a0470b1_84976710',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c3de70b2c87c58c0593dd7316c90289dc25cce58' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Trade/Card.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Header.html' => 1,
    'file:../Toolbar.html' => 1,
    'file:../Footer.html' => 1,
  ),
),false)) {
function content_6ae5af8a0470b1_84976710 (Smarty_Internal_Template $_smarty_tpl) {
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
            <!--begin::Tables Widget 9-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary btn-app-create me-3"><i class="fa-duotone fa-regular fa-cloud-arrow-up"></i>
                            <?php echo t("上传卡密");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-app-del me-3"><i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("移除选中卡密");?>

                        </button>
                        <button class="btn btn-sm btn-light-dark btn-app-lock me-3"><i class="fa-duotone fa-regular fa-lock-hashtag"></i> <?php echo t("锁定选中卡密");?>

                        </button>
                        <button class="btn btn-sm btn-light-success btn-app-unlock me-3"><i class="fa-duotone fa-regular fa-unlock-keyhole"></i>
                            <?php echo t("解锁选中卡密");?>

                        </button>
                        <button class="btn btn-sm btn-light-success btn-app-sell me-3"><i class="fa-duotone fa-regular fa-arrows-spin"></i>
                            <?php echo t("将卡密更改为已出售");?>

                        </button>
                        <button class="btn btn-sm btn-light-primary btn-app-export me-3"><i class="fa-duotone fa-regular fa-down-to-line"></i>
                            <?php echo t("导出筛选卡密");?>

                        </button>
                        <?php echo hook(\App\Consts\Hook::ADMIN_VIEW_CARD_TOOLBAR);?>

                    </div>
                </div>
                <!--end::Header-->

                <div class="card-body py-3">
                    <table id="card-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/trade/card-file-upload.js?rev=1");?>

<?php echo ready("/assets/admin/controller/trade/card.js?rev=file-card-1");?>

<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_CARD_FOOTER);?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
