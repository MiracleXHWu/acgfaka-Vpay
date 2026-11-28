<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:37:57
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Group.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72ed5825fc4_48593295',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f49ca3dd3b4dc0330fde738551a618c9e7f0e573' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Group.html',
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
function content_6af72ed5825fc4_48593295 (Smarty_Internal_Template $_smarty_tpl) {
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
            <div class="row">
                <h2 class="admin-mobile-only-section"><?php echo t("会员等级列表");?>
</h2>
                <div class="card mb-5 mb-xl-8 col-md-6 p-0">
                    <!--begin::Header-->
                    <div class="card-header border-0">
                        <h3 class="card-title text-primary"><i class="fa-duotone fa-regular fa-users-gear me-2"></i> <?php echo t("会员等级");?>
</h3>
                        <div class="card-toolbar">
                            <button class="btn btn-sm btn-light-primary btn-group-create me-3"><i
                                        class="fa-duotone fa-regular fa-circle-plus"></i><?php echo t("新增等级");?>

                            </button>
                        </div>
                    </div>
                    <!--end::Header-->
                    <div class="card-body py-3">
                        <table id="user-group"></table>
                    </div>
                </div>
                <!--end::Tables Widget 9-->

                <!--begin::Tables Widget 9-->
                <h2 class="admin-mobile-only-section"><?php echo t("商品分组");?>
</h2>
                <div class="card mb-5 mb-xl-8 col-md-5 p-0 ms-md-2">
                    <!--begin::Header-->
                    <div class="card-header border-0">
                        <h3 class="card-title text-info"><i class="fa-duotone fa-regular fa-group-arrows-rotate me-2"></i> <?php echo t("商品分组");?>
</h3>
                        <div class="card-toolbar">
                            <button class="btn btn-sm btn-light-primary btn-commodity-group-create me-3"><i
                                        class="fa-duotone fa-regular fa-circle-plus"></i>
                                <?php echo t("添加分组");?>

                            </button>
                        </div>
                    </div>
                    <!--end::Header-->

                    <div class="card-body py-3">
                        <form class="search-query"></form>
                        <table id="commodity-group" ></table>
                    </div>
                </div>
            </div>
            <!--end::Tables Widget 9-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/user/group.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
