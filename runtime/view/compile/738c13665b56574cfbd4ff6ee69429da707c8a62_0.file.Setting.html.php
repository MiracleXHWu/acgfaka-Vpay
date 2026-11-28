<?php
/* Smarty version 3.1.46, created on 2026-11-14 00:02:03
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Setting.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af7347b3c8107_40495750',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '738c13665b56574cfbd4ff6ee69429da707c8a62' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Setting.html',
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
function content_6af7347b3c8107_40495750 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<textarea id="md-config-notice-source" hidden aria-hidden="true"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['notice'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
<textarea id="md-config-themes-source" hidden aria-hidden="true"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['themes_json']->value, ENT_QUOTES, 'UTF-8', false);?>
</textarea>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--end::Toolbar-->
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl md-settings">
            <!--begin::Basic info-->
            <div class="card mb-5 mb-xl-10">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0"><?php echo t("基本设置");?>
</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form id="data-form" method="post" class="form" data-admin-mobile-settings-page="website">
                        <nav class="admin-mobile-settings-nav" aria-label="<?php echo t('网站设置分区');?>
">
                            <a href="#mobile-setting-brand"><?php echo t("品牌与安全");?>
</a>
                            <a href="#mobile-setting-theme"><?php echo t("模板与网络");?>
</a>
                            <a href="#mobile-setting-content"><?php echo t("网站内容");?>
</a>
                            <a href="#mobile-setting-register"><?php echo t("注册与验证");?>
</a>
                            <a href="#mobile-setting-card-file"><?php echo t("文件卡密");?>
</a>
                            <a href="#mobile-setting-access"><?php echo t("访问状态");?>
</a>
                        </nav>
                        <!--begin::Card body-->
                        <div class="card-body  p-9">
                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-brand"
                                data-admin-mobile-description="设置网站 LOGO 与站点标识。安全相关选项已移至「安全设置」。"><?php echo t("品牌");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">LOGO</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Image input-->
                                    <div class="image-input image-input-outline w-125px h-125px admin-mobile-image-input admin-mobile-image-input--logo" data-kt-image-input="true"
                                         style="background-image: url(/assets/admin/images/setting/blank.png)">
                                        <!--begin::Preview existing logo-->
                                        <div class="image-input-wrapper w-125px h-125px"
                                             style="background-image: url(/favicon.ico)"></div>
                                        <!--end::Preview existing logo-->
                                        <!--begin::Label-->
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                               data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                               data-admin-mobile-action-placement="inline"
                                               aria-label="<?php echo t('更换网站 LOGO');?>
" title="<?php echo t('更换网站 LOGO');?>
">
                                            <i class="fa-duotone fa-regular fa-pen"></i>
                                            <!--begin::Inputs-->
                                            <input type="file" class="upload-logo"
                                                   accept=".png, .jpg, .jpeg, .ico"/>
                                            <input type="hidden" name="logo" value="/favicon.ico"/>
                                            <!--end::Inputs-->
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Cancel-->
                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                              data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                              aria-label="<?php echo t('取消更换网站 LOGO');?>
" title="<?php echo t('取消更换网站 LOGO');?>
">
																<i class="fa-duotone fa-regular fa-xmark"></i>
															</span>
                                        <!--end::Cancel-->
                                    </div>
                                    <!--end::Image input-->
                                    <!--begin::Hint-->
                                    <div class="form-text"><?php echo t("支持文件格式: png, jpg, jpeg,
                                        ico，更换后，记得强制刷新浏览器，否则你看到的还是缓存。");?>

                                    </div>
                                    <!--end::Hint-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            

                            

                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-theme"
                                data-admin-mobile-description="选择 PC、手机及会员中心模板，并配置 IP 获取方式和背景图片。"><?php echo t("模板与网络");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("PC模板");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <!--begin::Input-->
                                    <select name="user_theme" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="false">
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['themes']->value, 'theme');
$_smarty_tpl->tpl_vars['theme']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['theme']->value) {
$_smarty_tpl->tpl_vars['theme']->do_else = false;
?>
                                            <option value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'], ENT_QUOTES, 'UTF-8', false);?>
" <?php if ($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'] == $_smarty_tpl->tpl_vars['config']->value['user_theme']) {?> selected <?php }?>>
                                                <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['NAME'], ENT_QUOTES, 'UTF-8', false);?>
 (v<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['VERSION'], ENT_QUOTES, 'UTF-8', false);?>
)
                                            </option>
                                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("手机模板");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <!--begin::Input-->
                                    <select name="user_mobile_theme"
                                            class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="false">
                                        <option value="0" <?php if ("0" == $_smarty_tpl->tpl_vars['config']->value['user_mobile_theme']) {?>selected <?php }?>><?php echo t("跟随PC模板");?>

                                        </option>
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['themes']->value, 'theme');
$_smarty_tpl->tpl_vars['theme']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['theme']->value) {
$_smarty_tpl->tpl_vars['theme']->do_else = false;
?>
                                            <option value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'], ENT_QUOTES, 'UTF-8', false);?>
" <?php if ($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'] == $_smarty_tpl->tpl_vars['config']->value['user_mobile_theme']) {?>
                                            selected <?php }?>><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['NAME'], ENT_QUOTES, 'UTF-8', false);?>
 (v<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['VERSION'], ENT_QUOTES, 'UTF-8', false);?>
)
                                            </option>
                                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("PC会员中心");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <!--begin::Input-->
                                    <select name="user_center_theme" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="false">
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['themes']->value, 'theme');
$_smarty_tpl->tpl_vars['theme']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['theme']->value) {
$_smarty_tpl->tpl_vars['theme']->do_else = false;
?>
                                            <option value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'], ENT_QUOTES, 'UTF-8', false);?>
" <?php if ($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'] == $_smarty_tpl->tpl_vars['config']->value['user_center_theme']) {?> selected <?php }?>>
                                                <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['NAME'], ENT_QUOTES, 'UTF-8', false);?>
 (v<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['VERSION'], ENT_QUOTES, 'UTF-8', false);?>
)
                                            </option>
                                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("手机会员中心");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <!--begin::Input-->
                                    <select name="user_center_mobile_theme"
                                            class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="false">
                                        <option value="0" <?php if ("0" == $_smarty_tpl->tpl_vars['user_center_mobile_theme']->value) {?> selected <?php }?>><?php echo t("跟随PC会员中心模版");?>
</option>
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['themes']->value, 'theme');
$_smarty_tpl->tpl_vars['theme']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['theme']->value) {
$_smarty_tpl->tpl_vars['theme']->do_else = false;
?>
                                            <option value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'], ENT_QUOTES, 'UTF-8', false);?>
" <?php if ($_smarty_tpl->tpl_vars['theme']->value['info']['KEY'] == $_smarty_tpl->tpl_vars['user_center_mobile_theme']->value) {?> selected <?php }?>>
                                                <?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['NAME'], ENT_QUOTES, 'UTF-8', false);?>
 (v<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['theme']->value['info']['VERSION'], ENT_QUOTES, 'UTF-8', false);?>
)
                                            </option>
                                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--end::Input group-->
                            

                            

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">
                                    <span class="admin-mobile-setting-label-mobile"><?php echo t("PC背景图片");?>
</span>
                                    <span class="admin-mobile-setting-label-desktop"><?php echo t("PC背景图片(支持http地址或者图床api)");?>
</span>
                                    <small class="admin-mobile-setting-label-description"><?php echo t("支持直接填写图片网址或上传本地图片。");?>
</small>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <input type="text" name="background_url"
                                           inputmode="url"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入背景图床地址，可以是url');?>
"
                                           value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['background_url'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <div class="col-lg-2 fv-row">
                                    <!--begin::Input-->
                                    <input type="file" class="background-upload" style="display: none;"
                                           accept=".png, .jpg, .jpeg, .gif"/>
                                    <button type="button" class="btn btn-light background-upload"
                                            data-admin-mobile-action-placement="inline"
                                            aria-label="<?php echo t('上传 PC 网站背景图片');?>
" title="<?php echo t('上传 PC 网站背景图片');?>
"
                                            data-acg-proxy=".background-upload">
                                        <i class="fa-duotone fa-regular fa-cloud-arrow-up"></i> <?php echo t("上传图片");?>

                                    </button>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <?php echo t("手机背景图片");?>

                                    <small class="admin-mobile-setting-label-description"><?php echo t("留空时跟随 PC 背景图片。");?>
</small>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-6 fv-row">
                                    <input type="text" name="background_mobile_url"
                                           inputmode="url"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('不设置则使用PC版配置');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['background_mobile_url'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <div class="col-lg-2 fv-row">
                                    <!--begin::Input-->
                                    <input type="file" class="background-mobile-upload" style="display: none;"
                                           accept=".png, .jpg, .jpeg, .gif"/>
                                    <button type="button" class="btn btn-light background-mb-upload"
                                            data-admin-mobile-action-placement="inline"
                                            aria-label="<?php echo t('上传手机网站背景图片');?>
" title="<?php echo t('上传手机网站背景图片');?>
"
                                            data-acg-proxy=".background-mobile-upload">
                                        <i class="fa-duotone fa-regular fa-cloud-arrow-up"></i> <?php echo t("上传图片");?>

                                    </button>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-content"
                                data-admin-mobile-description="设置店铺名称、网站标题、搜索信息和店铺公告。"><?php echo t("网站内容");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("店铺名称");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="shop_name"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入店铺名称');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['shop_name'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("网站标题");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="title"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入网站标题');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['title'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("关键词");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="keywords"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入网站关键词');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['keywords'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("网站描述");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea name="description"
                                              class="form-control form-control-lg form-control-solid"
                                              placeholder="<?php echo t('请输入网站描述');?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['description'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("店铺公告");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <div class="notice-editor"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-register"
                                data-admin-mobile-description="设置注册、找回密码、验证码、用户名长度和会话时间。"><?php echo t("注册与验证");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("注册方式");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Input-->
                                    <select name="registered_type" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="true">
                                        <option value="0" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 0) {?> selected <?php }?>><?php echo t("用户名");?>

                                        </option>
                                        <option value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 1) {?> selected <?php }?>><?php echo t("用户名+手机");?>

                                        </option>
                                        <option value="2" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_type'] == 2) {?> selected <?php }?>><?php echo t("用户名+邮箱");?>

                                        </option>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("找回密码方式");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Input-->
                                    <select name="forget_type" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="true">
                                        <option value="0" <?php if ($_smarty_tpl->tpl_vars['config']->value['forget_type'] == 0) {?> selected <?php }?>><?php echo t("邮箱验证码");?>

                                        </option>
                                        <option value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['forget_type'] == 1) {?> selected <?php }?>><?php echo t("手机验证码");?>

                                        </option>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("注册验证码");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Options-->
                                    <div class="d-flex align-items-center mt-3">
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="registered_verification"
                                                   type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_verification'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("人机验证");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid">
                                            <input class="form-check-input" name="registered_phone_verification"
                                                   type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_phone_verification'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("手机验证码");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid">
                                            <input class="form-check-input" name="registered_email_verification"
                                                   type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_email_verification'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("邮箱验证码");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                    </div>
                                    <!--end::Options-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("其他验证码");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Options-->
                                    <div class="d-flex align-items-center mt-3">
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="login_verification" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['login_verification'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("登录验证码");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="trade_verification" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['trade_verification'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("下单验证码");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="admin_login_verification" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['admin_login_verification'] != '0') {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("后台登录验证码");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                    </div>
                                    <!--end::Options-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("注册用户名长度");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="number" name="username_len"
                                           inputmode="numeric"
                                           min="1" max="32" step="1"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入限制注册用户名长度');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['username_len'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->



                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("会话保持时间");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="number" name="session_expire"
                                           inputmode="numeric"
                                           min="0" max="31536000" step="1"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入会话保持时间，单位/秒');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['session_expire'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-card-file"
                                data-admin-mobile-description="设置文件卡密单个压缩包的大小上限。"><?php echo t("文件卡密");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6" for="setting-card-file-max-size"><?php echo t("压缩包大小上限");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="number" name="card_file_max_size" id="setting-card-file-max-size"
                                               inputmode="numeric"
                                               min="1" max="1024" step="1"
                                               class="form-control form-control-lg form-control-solid"
                                               style="max-width:180px;"
                                               aria-describedby="setting-card-file-max-size-help"
                                               placeholder="100" value="<?php echo htmlspecialchars((($tmp = @$_smarty_tpl->tpl_vars['config']->value['card_file_max_size'])===null||$tmp==='' ? '100' : $tmp), ENT_QUOTES, 'UTF-8', false);?>
"/>
                                        <span class="fw-bold fs-6 text-muted">MB</span>
                                    </div>
                                    <div class="form-text" id="setting-card-file-max-size-help"><?php echo t("范围 1–1024 MB，默认 100 MB。大文件会自动分片上传，不受服务器单次上传大小的限制。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-setting-access"
                                data-admin-mobile-description="控制会员注册、店铺维护状态及维护公告。"><?php echo t("访问状态");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("注册开关");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               name="registered_state"
                                               value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['registered_state'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("店铺维护");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               name="closed" value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['closed'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("店铺维护公告");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea name="closed_message"
                                              class="form-control form-control-lg form-control-solid"
                                              placeholder="<?php echo t('请输入店铺维护公告');?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['closed_message'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-center py-6 px-9">
                            <button type="button" class="btn btn-primary save-data"><i class="fa-duotone fa-regular fa-floppy-disk me-2"></i><?php echo t("保存设置");?>
</button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Basic info-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/config/index.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
