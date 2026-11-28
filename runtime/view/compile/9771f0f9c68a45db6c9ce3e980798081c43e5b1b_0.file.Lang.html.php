<?php
/* Smarty version 3.1.46, created on 2026-11-12 18:53:34
  from '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Config/Lang.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af59aae538fd9_49106791',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9771f0f9c68a45db6c9ce3e980798081c43e5b1b' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/app/View/Admin/Config/Lang.html',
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
function content_6af59aae538fd9_49106791 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-fluid">

            <div class="card mb-5">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1"><?php echo t("站点语言");?>
</span>
                        <span class="text-muted mt-1 fw-semibold fs-7"><?php echo t("停用的语言不再对访客提供，也不会再花钱翻译；自定义语言由 AI 翻译插件补全");?>
</span>
                    </h3>
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-primary btn-lang-add">
                            <i class="fa-duotone fa-regular fa-plus"></i> <?php echo t("添加语言");?>

                        </button>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div class="row g-5" id="lang-stat"></div>
                </div>
            </div>

            <div class="card mb-5 mb-xl-8">
                <div class="card-header border-0">
                    <div class="card-toolbar">
                        <button class="btn btn-sm btn-light-primary btn-lang-rebuild me-3">
                            <i class="fa-duotone fa-regular fa-rotate"></i> <?php echo t("重建缓存");?>

                        </button>
                        <button class="btn btn-sm btn-light-warning btn-lang-retranslate me-3">
                            <i class="fa-duotone fa-regular fa-language"></i> <?php echo t("标记重译选中");?>

                        </button>
                        <button class="btn btn-sm btn-light-info btn-lang-resend me-3">
                            <i class="fa-duotone fa-regular fa-paper-plane"></i> <?php echo t("补投待翻条目");?>

                        </button>
                        <button class="btn btn-sm btn-light-success btn-lang-scan me-3">
                            <i class="fa-duotone fa-regular fa-folder-magnifying-glass"></i> <?php echo t("扫描扩展词包");?>

                        </button>
                        <button class="btn btn-sm btn-light-dark btn-lang-recycle me-3">
                            <i class="fa-duotone fa-regular fa-broom-wide"></i> <?php echo t("清理废弃词条");?>

                        </button>
                        <button class="btn btn-sm btn-light-danger btn-lang-del me-3">
                            <i class="fa-duotone fa-regular fa-trash-can"></i> <?php echo t("删除选中");?>

                        </button>
                    </div>
                </div>
                <div class="card-body py-3">
                    <table id="lang-table"></table>
                </div>
            </div>

        </div>
    </div>
</div>
<?php echo ready("/assets/admin/controller/config/lang.js?rev=lang-888-recycle2");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
