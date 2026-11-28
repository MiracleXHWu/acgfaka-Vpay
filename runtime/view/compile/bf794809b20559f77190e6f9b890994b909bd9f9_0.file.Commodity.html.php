<?php
/* Smarty version 3.1.46, created on 2026-11-16 22:40:29
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Commodity.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6afb15dd29c5a5_00595512',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bf794809b20559f77190e6f9b890994b909bd9f9' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Trade/Commodity.html',
      1 => 1794710396,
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
function content_6afb15dd29c5a5_00595512 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--end::Toolbar-->
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-fluid">
            <!--begin::Row-->
            <h2 class="admin-mobile-only-section"><?php echo t("商品概览");?>
</h2>
            <div class="md-stat-grid" data-admin-mobile-stats="mini" role="region" aria-label="<?php echo t('商品数据概览');?>
">
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"primary",'icon'=>"fa-box",'label'=>"总商品",'value'=>$_smarty_tpl->tpl_vars['all']->value), 0, false);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-boxes",'label'=>"已上架",'value'=>$_smarty_tpl->tpl_vars['shelves']->value), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"danger",'icon'=>"fa-box",'label'=>"未上架",'value'=>$_smarty_tpl->tpl_vars['not']->value), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"info",'icon'=>"fa-shop",'label'=>"主站商品",'value'=>$_smarty_tpl->tpl_vars['main']->value), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"secondary",'icon'=>"fa-store",'label'=>"子站商品",'value'=>$_smarty_tpl->tpl_vars['child']->value), 0, true);
?>
                <?php $_smarty_tpl->_subTemplateRender("file:../Component/StatCard.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('accent'=>"success",'icon'=>"fa-cart-shopping",'label'=>"子站上架",'value'=>$_smarty_tpl->tpl_vars['child_shelves']->value), 0, true);
?>
            </div>
            <!--end::Row-->

            <!--begin::Tables Widget 9-->
            <h2 class="admin-mobile-only-section"><?php echo t("商品列表");?>
</h2>
            <!-- 左侧分类树（category-tree.js 渲染）；手机版收成列表上方的「分类」按钮 -->
            <div class="md-commodity-layout" id="commodity-layout">
            <aside class="card md-cat-panel" id="commodity-category-panel" aria-label="<?php echo t('商品分类');?>
"></aside>
            <div class="md-commodity-layout__main">
            <div class="md-cat-bar" id="commodity-category-bar"></div>
            <div class="card mb-5 mb-xl-8">
                <!--begin::Header-->
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary btn-app-create me-3"><i class="fa-duotone fa-regular fa-circle-plus"></i>
                            <?php echo t("添加商品");?>

                        </button>
                        <button class="btn btn-sm btn-light-success listed me-3"><i class="fa-duotone fa-regular fa-up-from-bracket"></i>
                            <?php echo t("上架选中商品");?>

                        </button>
                        <button class="btn btn-sm btn-light-dark delist me-3"><i class="fa-duotone fa-regular fa-down-to-bracket"></i>
                            <?php echo t("下架选中商品");?>

                        </button>
                        <button class="btn btn-sm btn-light-primary handle me-3"><i class="fa-duotone fa-regular fa-rotate"></i>
                            <?php echo t("一键操作选中商品");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-app-del me-3"><i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("移除选中商品");?>

                        </button>
                        <!--start::HOOK-->
                        <?php echo hook(\App\Consts\Hook::ADMIN_VIEW_COMMODITY_TOOLBAR);?>

                        <!--end::HOOK-->
                    </div>
                </div>
                <!--end::Header-->
                <div class="card-body py-3">
                    <table id="commodity-table"></table>
                </div>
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
<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_COMMODITY_FOOTER);?>

<!--end::HOOK-->
<?php echo ready("/assets/admin/controller/trade/drag-sort.js?rev=mobile-1");?>

<?php echo ready("/assets/admin/controller/trade/category-actions.js?rev=2");?>

<?php echo ready("/assets/admin/controller/trade/category-tree.js?rev=manage-1");?>

<?php echo ready("/assets/admin/controller/trade/card-file-upload.js?rev=1");?>

<?php echo ready("/assets/admin/controller/trade/commodity.js?rev=1159-batch-template-3");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
