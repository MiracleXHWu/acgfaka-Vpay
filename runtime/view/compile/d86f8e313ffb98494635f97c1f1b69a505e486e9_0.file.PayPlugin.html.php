<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:09:34
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/PayPlugin.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c5beab5f79_18141321',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd86f8e313ffb98494635f97c1f1b69a505e486e9' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/PayPlugin.html',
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
function content_6af6c5beab5f79_18141321 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-pay-plugin-log-layer .log-textarea {
            box-sizing: border-box;
            min-height: 100%;
            border-radius: 16px;
            padding: 14px !important;
            background: var(--admin-mobile-surface-2);
            color: var(--admin-mobile-text) !important;
            font: 12px/1.65 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            resize: none;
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
            <!--begin::Tables Widget 9-->
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <a href="/admin/store/home" class="btn btn-sm btn-light-primary btn-app-create me-3"><i
                                    class="fa-duotone fa-regular fa-rectangle-history-circle-plus"></i>
                            <?php echo t("安装更多插件");?>

                        </a>
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="pay-plugin-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->
<?php echo ready("/assets/admin/controller/pay/plugin.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
