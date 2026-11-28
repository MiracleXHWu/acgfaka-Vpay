<?php
/* Smarty version 3.1.46, created on 2026-11-14 15:43:57
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Sms.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af8113da7c3a6_96622627',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b75eafb2b10f6a51c042024c6a5e459a3ffd6c6f' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Sms.html',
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
function content_6af8113da7c3a6_96622627 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<style>
    :root[data-theme] .md-config-send-test {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        direction: ltr;
    }

    :root[data-theme] .md-config-send-test .md-message-send-icon {
        margin: 0;
        vertical-align: 0;
    }

    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-config-test-layer .layui-layer-input {
            box-sizing: border-box;
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 16px;
            padding: 0 16px;
            background: var(--admin-mobile-surface-2);
            color: var(--admin-mobile-text);
            font-size: 16px;
            outline: 0;
        }

        html[data-admin-layout="mobile"] .md-config-test-layer .layui-layer-input:focus {
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--admin-mobile-primary) 20%, transparent);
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
        <div id="kt_content_container" class="container-xxl md-settings">
            <!--begin::Basic info-->
            <div class="card mb-5 mb-xl-10">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0"><a href="https://dysms.console.aliyun.com/dysms.htm" target="_blank"><?php echo t("短信配置");?>
</a>
                        </h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form id="data-form" method="post" class="form" data-admin-mobile-settings-page="sms">
                        <!--begin::Card body-->
                        <div class="card-body p-9">
                            <h2 class="admin-mobile-settings-section-title" id="mobile-sms-service"
                                data-admin-mobile-description="选择短信平台，并填写当前平台发送验证码所需的配置信息。"><?php echo t("短信服务配置");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("短信平台");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Input-->
                                    <select name="platform" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="true">
                                        <option value="0" <?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] == 0) {?> selected <?php }?>><?php echo t("阿里云");?>
</option>
                                        <option value="1" <?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] == 1) {?> selected <?php }?>><?php echo t("腾讯云");?>
</option>
                                        <option value="2" <?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] == 2) {?> selected <?php }?>><?php echo t("短信宝");?>
</option>
                                    </select>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6 aliyun" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 0) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">AccessKeyId</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="accessKeyId_secret"
                                           class="form-control form-control-lg form-control-solid"
                                           autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                           maxlength="256"
                                           placeholder="<?php echo t('留空则保留现有 AccessKeyId');?>
" value=""/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 aliyun" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 0) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">AccessKeySecret</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="accessKeySecret"
                                           class="form-control form-control-lg form-control-solid"
                                           autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                           maxlength="512"
                                           placeholder="<?php echo t('留空则保留现有 AccessKeySecret');?>
" value=""/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 aliyun" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 0) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("签名名称");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="signName"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入签名名称');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['signName'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 aliyun" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 0) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("模版CODE");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="templateCode"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入模板CODE');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['templateCode'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6 tencent" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 1) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">secretId</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="tencentSecretId"
                                           class="form-control form-control-lg form-control-solid"
                                           autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                           maxlength="256"
                                           placeholder="<?php echo t('留空则保留现有 SecretId');?>
" value=""/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 tencent" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 1) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">secretKey</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="tencentSecretKey"
                                           class="form-control form-control-lg form-control-solid"
                                           autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                           maxlength="512"
                                           placeholder="<?php echo t('留空则保留现有 SecretKey');?>
" value=""/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 tencent" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 1) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">sdkAppId</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="tencentSdkAppId"
                                           inputmode="numeric"
                                           pattern="[0-9]+"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入sdkAppId');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['tencentSdkAppId'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 tencent" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 1) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("签名名称");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="tencentSignName"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入签名名称');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['tencentSignName'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 tencent" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 1) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("模板ID");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="tencentTemplateId"
                                           inputmode="numeric"
                                           pattern="[0-9]+"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入模板ID');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['tencentTemplateId'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6 dxbao" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 2) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("账号");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="dxbao_username"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('请输入短信宝账号');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['dxbao_username'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6 dxbao" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 2) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("密码");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="dxbao_password"
                                           class="form-control form-control-lg form-control-solid"
                                           autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                           maxlength="512"
                                           placeholder="<?php echo t('留空则保留现有短信宝密码');?>
" value=""/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6 dxbao" style="<?php if ($_smarty_tpl->tpl_vars['sms']->value['platform'] != 2) {?> display: none; <?php }?>">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("短信模板");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="dxbao_template"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('模板，如：【XXX】您的验证码为');?>
{code}<?php echo t('，在5分钟内有效。');?>
"
                                           value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['sms']->value['dxbao_template'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-center py-6 px-9">
                            <button type="button" class="btn btn-success send-test-message md-config-send-test m-1"><svg class="md-message-send-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3.5 6.5h10a2 2 0 0 1 2 2v2.25M3.5 7l5 4 5-4M3.5 6.5v9a2 2 0 0 0 2 2h7.25M14 14h6m-2.5-2.5L20 14l-2.5 2.5"/></svg><span><?php echo t("发送测试短信");?>
</span>
                            </button>
                            <button type="button" class="btn btn-primary save-data m-1"><i class="fa-duotone fa-regular fa-floppy-disk me-2"></i><?php echo t("保存设置");?>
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

<?php echo ready("/assets/admin/controller/config/sms.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
