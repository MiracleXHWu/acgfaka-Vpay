<?php
/* Smarty version 3.1.46, created on 2026-11-15 14:11:41
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Shared/Store.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af94d1d351778_04057955',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c516c3b8759f158d29ca8a2a59127b0a55a50e94' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Shared/Store.html',
      1 => 1794710396,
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
function content_6af94d1d351778_04057955 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    .btn-import-tasks .import-task-count {
        display: inline-grid;
        min-width: 24px;
        height: 24px;
        place-items: center;
        box-sizing: border-box;
        border: 2px solid rgba(var(--md-success-rgb), .24) !important;
        border-radius: 999px !important;
        padding: 0 7px;
        background: #fff !important;
        box-shadow: 0 2px 5px rgb(0 0 0 / 18%);
        color: #146c43 !important;
        font-size: 12px;
        font-variant-numeric: tabular-nums;
        font-weight: 800 !important;
        line-height: 1;
    }

    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-store-sync-log-layer .log-textarea {
            box-sizing: border-box;
            min-height: 100%;
            border-radius: 16px;
            padding: 14px !important;
            background: var(--admin-mobile-surface-2);
            color: var(--admin-mobile-text) !important;
            font: 12px/1.65 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            resize: none;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-sync-log-layer .layui-layer-btn {
            grid-template-columns: 1fr 1fr;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-sync-log-layer .layui-layer-btn .layui-layer-btn0 {
            grid-column: 1 / -1;
            grid-row: 1;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-sync-log-layer .layui-layer-btn .layui-layer-btn1 {
            grid-column: 1;
            grid-row: 2;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-sync-log-layer .layui-layer-btn .layui-layer-btn2 {
            display: grid;
            height: 52px;
            grid-column: 2;
            grid-row: 2;
            place-items: center;
            border: 0;
            border-radius: 16px;
            background: var(--admin-mobile-surface-2);
            color: var(--admin-mobile-text);
            font-weight: 750;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-import-log-layer .layui-layer-btn {
            grid-template-columns: 1fr;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-import-log-layer .layui-layer-btn .layui-layer-btn0,
        html[data-admin-layout="mobile"] .layui-layer.md-store-import-log-layer .layui-layer-btn .layui-layer-btn1 {
            grid-column: 1 / -1 !important;
        }

        html[data-admin-layout="mobile"] .layui-layer.md-store-import-log-layer:not(.has-failed-import-retry) .layui-layer-btn .layui-layer-btn1 {
            grid-row: 1 !important;
        }
    }
</style>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content" data-manage-id="<?php echo $_smarty_tpl->tpl_vars['user']->value['id'];?>
">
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
                        <button type="button" class="btn btn-sm btn-light-success btn-import-tasks me-3" hidden>
                            <i class="fa-duotone fa-regular fa-list-check"></i>
                            <?php echo t("入库任务");?>

                            <span class="badge ms-1 import-task-count">0</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-light-primary btn-app-create me-3"><i class="fa-duotone fa-regular fa-circle-plus"></i><?php echo t("新增店铺");?>
</button>
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="shared-store-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/shared/store.js?rev=1158-factory-base");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
