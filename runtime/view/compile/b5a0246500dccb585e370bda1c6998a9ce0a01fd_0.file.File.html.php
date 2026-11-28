<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:38:50
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Manage/File.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72f0a381705_04234624',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b5a0246500dccb585e370bda1c6998a9ce0a01fd' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Manage/File.html',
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
function content_6af72f0a381705_04234624 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-file-preview-layer .layui-layer-content {
            padding: 0 !important;
            background: #0f1419;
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
            <div class="card mb-5 mb-xl-8">

                <!--begin::Header-->
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-light-primary file-upload-btn me-3">
                            <i class="fa-duotone fa-regular fa-cloud-arrow-up"></i> <?php echo t("上传文件");?>

                        </button>
                        <button type="button" class="btn btn-sm btn-light-danger file-batch-del me-3">
                            <i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("移除选中文件");?>

                        </button>
                        <input type="file" id="file-upload-input" class="file-upload-input" style="display:none">
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="file-table"></table>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/file/index.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
