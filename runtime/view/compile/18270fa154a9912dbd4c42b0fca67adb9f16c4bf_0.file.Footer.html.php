<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:09:00
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Footer.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c59c43f005_82587744',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '18270fa154a9912dbd4c42b0fca67adb9f16c4bf' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Footer.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./Mobile/Shell.html' => 1,
  ),
),false)) {
function content_6af6c59c43f005_82587744 (Smarty_Internal_Template $_smarty_tpl) {
?></div>
</div>
<!--end::Wrapper-->
</div>
<!--end::Page-->
</div>
<!--end::Root-->

<?php $_smarty_tpl->_subTemplateRender("file:./Mobile/Shell.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true"><i class="fa-duotone fa-regular fa-arrow-up text-white"></i></div>

<?php echo js(array("/assets/common/js/_.js","/assets/admin/js/_admin.js","/assets/admin/js/_material.js","/assets/static/codemirror/lib/codemirror.js","/assets/static/codemirror/mode/markdown/markdown.js","/assets/common/js/editor/markdown/marked.min.js","/assets/common/js/editor/markdown/turndown.min.js","/assets/common/js/editor/markdown/_editorv2.js","/assets/admin/js/_mobile.js"),array("/assets/common/js/util/dict.js","/assets/common/js/jquery.min.js","/assets/common/js/toastr.min.js","/assets/common/js/component/loading.js","/assets/common/js/util.js","/assets/common/js/layer/layer.js","/assets/common/js/jquery.pjax.min.js","/assets/common/js/jquery.qrcode.min.js","/assets/common/js/format.js","/assets/common/js/message.js","/assets/common/js/component.js","/assets/common/js/layui/layui.js","/assets/common/js/jquery.treegrid.min.js","/assets/common/js/bootstrap/bootstrap.bundle.min.js","/assets/common/js/table/bootstrap-table.min.js","/assets/common/js/table/bootstrap-table-treegrid.min.js","/assets/static/codemirror/lib/codemirror.js","/assets/static/codemirror/mode/markdown/markdown.js","/assets/common/js/editor/markdown/marked.min.js","/assets/common/js/editor/markdown/turndown.min.js","/assets/common/js/editor/markdown/editorv2.js","/assets/common/js/component/form.js","/assets/common/js/component/search.js","/assets/common/js/component/xm-select.js","/assets/common/js/component/tree.select.js","/assets/common/js/component/authtree.js","/assets/common/js/component/table.js","/assets/common/js/component/select2.min.js","/assets/common/js/cache.js","/assets/common/js/editor/editor.js","/assets/common/js/editor/code/code.js","/assets/common/js/component/decimal.js","/assets/admin/js/dict.js","/assets/admin/js/menu.js","/assets/admin/controller/global.js","/assets/admin/js/material.js","/assets/admin/js/mobile/viewport.js","/assets/admin/js/mobile/lifecycle.js","/assets/admin/js/mobile/shell.js","/assets/admin/js/mobile/navigation.js","/assets/admin/js/mobile/overlay.js","/assets/admin/js/mobile/fallback.js","/assets/admin/js/mobile/recipes.js","/assets/admin/js/mobile/workflows.js"));?>


<?php echo js(array("/assets/admin/js/webauthn.js","/assets/admin/js/lock.js"),array("/assets/admin/js/webauthn.js","/assets/admin/js/lock.js"));?>


<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_BODY);?>

<!--end::HOOK-->
</body>
<!--end::Body-->
<!--start::HOOK-->
<?php echo hook(\App\Consts\Hook::ADMIN_VIEW_FOOTER);?>

<!--end::HOOK-->
</html>
<?php }
}
