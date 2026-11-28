<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:10:06
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Plugin.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c5de3c46f5_81358930',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7c6c6a876d63e0e68c797b2b304d8140f7fcf348' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Plugin.html',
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
function content_6af6c5de3c46f5_81358930 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-plugin-log-layer .log-textarea {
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
                        <button class="btn btn-sm btn-light-success plugin-start me-3"><i
                                    class="fa-duotone fa-regular fa-circle-play"></i>
                            <span><?php echo t("启动插件");?>
</span>
                        </button>
                        <button class="btn btn-sm btn-light-dark plugin-stop me-3"><i
                                    class="fa-duotone fa-regular fa-circle-stop"></i>
                            <span><?php echo t("停止插件");?>
</span>
                        </button>
                        <button class="btn btn-sm btn-light-warning plugin-restart me-3"><i
                                    class="fa-duotone fa-regular fa-arrows-rotate"></i>
                            <span><?php echo t("重启插件");?>
</span>
                        </button>
                        <button class="btn btn-sm btn-light-success plugin-update-all me-3"><i class="fa-duotone fa-regular fa-sparkles"></i>
                            <span><?php echo t("一键更新全部插件");?>
</span>
                        </button>
                    </div>
                </div>
                <!--end::Header-->

                <div class="card-body py-3">
                    <table id="plugin-table" class="rowSameHeight"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/config/plugin.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
