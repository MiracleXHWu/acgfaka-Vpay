<?php
/* Smarty version 3.1.46, created on 2026-11-15 14:11:40
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Category.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af94d1c153821_53999405',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fe97e06a0b1e1b413a7c727fd18862459d9a5107' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Category.html',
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
function content_6af94d1c153821_53999405 (Smarty_Internal_Template $_smarty_tpl) {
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
                        <button class="btn btn-sm btn-light-primary btn-app-create me-3"><i
                                    class="fa-duotone fa-regular fa-circle-plus"></i>
                            <?php echo t("添加分类");?>

                        </button>
                        <button class="btn btn-sm btn-light-success start me-3"><i
                                    class="fa-duotone fa-regular fa-circle-play"></i>
                            <?php echo t("启用选中分类");?>

                        </button>
                        <button class="btn btn-sm btn-light-dark stop me-3"><i
                                    class="fa-duotone fa-regular fa-circle-stop"></i>
                            <?php echo t("停用选中分类");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-app-del me-3"><i
                                    class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("移除选中分类");?>

                        </button>
                        <!--start::HOOK-->
                        <?php echo hook(\App\Consts\Hook::ADMIN_VIEW_CATEGORY_TOOLBAR);?>

                        <!--end::HOOK-->
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="category-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/trade/drag-sort.js?rev=mobile-1");?>

<?php echo ready("/assets/admin/controller/trade/category-actions.js?rev=2");?>

<?php echo ready("/assets/admin/controller/trade/category.js?rev=shared-actions-1");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
