<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:37:39
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Shared/PriceTemplate.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72ec31ac874_39550325',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '82037c2ddfc668edf225bd720e46b76676139de1' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Shared/PriceTemplate.html',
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
function content_6af72ec31ac874_39550325 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    /* 应用预览的确认框：style.bundle.css 给所有 Swal 正文写死了 max-height:200px，
       预览表格会被压成三四行只能内滚，这里只对本页的预览框放开高度。 */
    .swal2-container .swal2-html-container.md-price-preview {
        max-height: min(56vh, 520px);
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

            <div class="alert alert-primary d-flex align-items-center mb-5">
                <i class="fa-duotone fa-regular fa-circle-info fs-2 me-3"></i>
                <div>
                    <b><?php echo t("加价模板");?>
</b>
                    <?php echo t("：先定好一套定价规则（在成本价或当前售价基础上，按百分比或固定金额加价，并可为每个会员等级单独设定），再一键套用到一批商品。对接商品上游调价后，用它批量重算最省事。");?>

                </div>
            </div>

            <div class="card mb-5 mb-xl-8">
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary btn-tpl-create me-3">
                            <i class="fa-duotone fa-regular fa-circle-plus"></i> <?php echo t("新建模板");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-tpl-del me-3">
                            <i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("删除选中模板");?>

                        </button>
                    </div>
                </div>

                <div class="card-body py-3">
                    <table id="price-template-table"></table>
                </div>
            </div>

        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/shared/priceTemplate.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
