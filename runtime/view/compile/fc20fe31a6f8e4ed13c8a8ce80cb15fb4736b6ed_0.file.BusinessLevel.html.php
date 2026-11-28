<?php
/* Smarty version 3.1.46, created on 2026-11-16 23:34:58
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/BusinessLevel.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6afb22a21ef5f8_48614304',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fc20fe31a6f8e4ed13c8a8ce80cb15fb4736b6ed' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/BusinessLevel.html',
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
function content_6afb22a21ef5f8_48614304 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    .layui-popup .layui-layer-content {
        position: relative !important;
        overflow: auto !important;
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
                <div class="card-header">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary btn-app-create me-3"><i class="fa-duotone fa-regular fa-circle-plus"></i>
                            <?php echo t("新增等级");?>

                        </button>
                        <div class="layui-form layui-switch-text d-flex flex-wrap align-items-center">
                            <span class="fw-semibold me-2"><?php echo t("向会员显示手续费");?>
</span>
                            <input lay-filter="business-fee-visible" type="checkbox" lay-skin="switch" lay-text="ON|OFF"<?php if ($_smarty_tpl->tpl_vars['feeVisible']->value) {?> checked<?php }?>>
                            <small class="text-muted ms-2"><?php echo t("关闭后，会员中心不再显示供货手续费，实际仍照常扣除");?>
</small>
                        </div>
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="business-level-table"></table>
                </div>
            </div>

            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->


<?php echo ready("/assets/admin/controller/user/business.level.js?rev=1164-fee-visible-2");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
