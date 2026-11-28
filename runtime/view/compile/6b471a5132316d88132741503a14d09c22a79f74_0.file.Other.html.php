<?php
/* Smarty version 3.1.46, created on 2026-11-14 15:44:07
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Other.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af81147b99f78_10361060',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6b471a5132316d88132741503a14d09c22a79f74' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Config/Other.html',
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
function content_6af81147b99f78_10361060 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<textarea id="md-config-substation-source" hidden aria-hidden="true"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['substation_display_list'], ENT_QUOTES, 'UTF-8', false);?>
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
                        <h3 class="fw-bolder m-0"><?php echo t("其他设置");?>
</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form id="data-form" method="post" class="form" data-admin-mobile-settings-page="other">
                        <nav class="admin-mobile-settings-nav" aria-label="<?php echo t('其他设置分区');?>
">
                            <a href="#mobile-other-domain"><?php echo t("域名与主站");?>
</a>
                            <a href="#mobile-other-currency"><?php echo t("货币");?>
</a>
                            <a href="#mobile-other-recharge"><?php echo t("充值");?>
</a>
                            <a href="#mobile-other-support"><?php echo t("客服");?>
</a>
                            <a href="#mobile-other-cash"><?php echo t("提现");?>
</a>
                            <a href="#mobile-other-home"><?php echo t("首页展示");?>
</a>
                        </nav>
                        <!--begin::Card body-->
                        <div class="card-body p-9">

                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-domain"
                                data-admin-mobile-description="设置支付回调、主站域名、DNS 解析和主站商家展示。"><?php echo t("域名与主站");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("自定义支付回调域名(");?>
<a
                                            href="https://faka.wiki/zh-cn/guide/settings.html#自定义支付回调域名" target="_blank" style="color: red;"><?php echo t("详细教程");?>
</a>)</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="callback_domain"
                                           inputmode="url"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('自定义支付回调域名，需要带http://');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['callback_domain'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6" for="callback-ip-whitelist">
                                    <?php echo t("支付回调白名单 IP");?>

                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px"
                                               type="checkbox"
                                               id="callback-ip-whitelist"
                                               name="callback_ip_whitelist"
                                               value="1"
                                               aria-controls="callback-ip-whitelist-rules-row"
                                               aria-expanded="<?php if ($_smarty_tpl->tpl_vars['config']->value['callback_ip_whitelist'] == 1) {?>true<?php } else { ?>false<?php }?>"
                                               <?php if ($_smarty_tpl->tpl_vars['config']->value['callback_ip_whitelist'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label" for="callback-ip-whitelist"></label>
                                    </div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6"
                                 id="callback-ip-whitelist-rules-row"
                                 data-callback-ip-rules
                                 <?php if ($_smarty_tpl->tpl_vars['config']->value['callback_ip_whitelist'] != 1) {?> hidden <?php }?>>
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6 required"
                                       for="callback-ip-whitelist-rules">
                                    <?php echo t("回调白名单 IP 规则");?>

                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea name="callback_ip_whitelist_rules"
                                              id="callback-ip-whitelist-rules"
                                              rows="6"
                                              inputmode="text"
                                              spellcheck="false"
                                              autocapitalize="off"
                                              autocomplete="off"
                                              class="form-control form-control-lg form-control-solid"
                                              aria-describedby="callback-ip-whitelist-rules-help"
                                              placeholder="<?php echo t('每行一条，例如：&#10;203.0.113.10&#10;203.0.113.0/24&#10;203.0.113.*&#10;2001:db8::/32');?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['callback_ip_whitelist_rules'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
                                    <div class="form-text" id="callback-ip-whitelist-rules-help">
                                        <?php echo t("每行一条，支持精确 IPv4/IPv6、CIDR 和末尾 IPv4 通配规则。使用 CDN
                                        或反向代理时，以“受信代理 IP”设置解析后的来源 IP 为准。");?>

                                    </div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6 required"><?php echo t("主站域名配置(支持多域名,使用逗号分割)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea name="domain"
                                              inputmode="url"
                                              class="form-control form-control-lg form-control-solid"
                                              placeholder="<?php echo t('多个域名使用逗号分割');?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['domain'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("DNS-CNAME(域名解析)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="cname"
                                           inputmode="url"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('CNAME域名');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['cname'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6" for="force-login"><?php echo t("游客下单强制登录");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               id="force-login"
                                               name="force_login"
                                               value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['force_login'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label" for="force-login"></label>
                                    </div>
                                    <div class="form-text ms-4 mt-0"><?php echo t("开启后，未登录用户无法下单购买任何商品，下单时会提示先登录。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label fw-bold fs-6" for="promote-state"><?php echo t("推广功能");?>
</label>
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               id="promote-state"
                                               name="promote_state"
                                               value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['promote_state'] != '0') {?> checked <?php }?>/>
                                        <label class="form-check-label" for="promote-state"></label>
                                    </div>
                                    <div class="form-text ms-4 mt-0"><?php echo t("关闭后，会员中心不再显示推广中心，推广链接不再记录来源，新订单不再产生推广分成；已有的上下级关系和历史分成不受影响。");?>
</div>
                                </div>
                            </div>

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6 required"><?php echo t("主站显示其他商家商品");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               name="substation_display"
                                               value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['substation_display'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("你想要显示那些供货商到主站");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <table id="substation_display_list"></table>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->


                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-currency"
                                data-admin-mobile-description="设置站点货币、符号与对人民币的汇率，汇率只在提交支付时换算。"><?php echo t("货币");?>
</h2>

                            <div class="alert alert-primary d-flex align-items-center mb-5">
                                <i class="fa-duotone fa-regular fa-circle-info fs-2 me-3"></i>
                                <div>
                                    <b><?php echo t("切换币种是纯重标注");?>
</b>
                                    <?php echo t("：不会换算商品价格、余额、历史订单里的任何数字，只是换个符号按新货币理解它们；商品定价请自行按新币种调整。汇率唯一的用途，是在提交给支付接口那一刻把订单金额换算成人民币（支付插件都按 CNY 结算），换算结果会快照到订单上，之后改汇率不影响已下单的订单。");?>

                                </div>
                            </div>

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6" for="currency-preset"><?php echo t("常用货币");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--无 name：仅前端联动回填下面三项，不随表单提交-->
                                    <!--select2 与本页其它下拉一致：普通 select 不会触发浮动标签上浮，标签会压住选中项文字-->
                                    <select id="currency-preset" class="form-select form-select-solid form-select-lg"
                                            data-control="select2"></select>
                                    <div class="form-text"><?php echo t("选择预设自动填入代码、符号与小数位，也可以在下方完全自定义。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("货币代码");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="currency_code"
                                           pattern="[A-Za-z0-9]{1,8}"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('如 CNY、USD、JPY，1-8 位字母或数字');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['currency_code'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("货币符号");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="currency_symbol"
                                           maxlength="8"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('全站显示在金额前的符号，如 ¥、$、€、円');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['currency_symbol'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("汇率(1 站点货币 = ? 人民币)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="currency_rate"
                                           inputmode="decimal"
                                           pattern="(?:0|[1-9][0-9]{0,5})(?:\.[0-9]{1,6})?"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('如美元填 7.25，日元填 0.05；人民币填 1');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['currency_rate'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                    <div class="form-text"><?php echo t("提交支付时：订单金额 × 汇率 = 传给支付接口的人民币金额。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("显示小数位");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <select name="currency_decimals" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="true">
                                        <option value="2" <?php if ($_smarty_tpl->tpl_vars['config']->value['currency_decimals'] != '0') {?>selected<?php }?>><?php echo t("2 位小数（如 10.00）");?>
</option>
                                        <option value="0" <?php if ($_smarty_tpl->tpl_vars['config']->value['currency_decimals'] == '0') {?>selected<?php }?>><?php echo t("无小数（日元、韩元等）");?>
</option>
                                    </select>
                                    <div class="form-text"><?php echo t("只影响页面显示，不影响存储与计算精度。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("全站数据换算");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <button type="button" class="btn btn-light-danger text-nowrap" id="currency-convert-btn" data-current-code="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['currency_code'], ENT_QUOTES, 'UTF-8', false);?>
" data-current-rate="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['currency_rate'], ENT_QUOTES, 'UTF-8', false);?>
">
                                        <i class="fa-duotone fa-regular fa-arrow-right-arrow-left"></i>
                                        <?php echo t("切换并按汇率换算全站金额");?>

                                    </button>
                                    <div class="form-text mt-2"><?php echo t("把余额、账单、历史订单、商品定价等全站金额按上方汇率一次性换算成新币种，已配置好的站点可直接迁移。不可逆，换算前请先备份数据库。");?>
</div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-recharge"
                                data-admin-mobile-description="设置单次充值金额范围和充值赠送规则。"><?php echo t("充值");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("单次最低充值金额");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="recharge_min"
                                           inputmode="decimal"
                                           pattern="(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,2})?"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('单次最低充值金额，0代表不限制，默认10元');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['recharge_min'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("单次最高充值金额");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="recharge_max"
                                           inputmode="decimal"
                                           pattern="(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,2})?"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('单次最高充值金额，0代表不限制');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['recharge_max'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("充值赠送");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               name="recharge_welfare" value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['recharge_welfare'] == 1) {?>
                                        checked <?php }?>/>
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("充值赠送配置");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea name="recharge_welfare_config" style="height: 100px;"
                                              class="form-control form-control-lg form-control-solid"
                                              placeholder="<?php echo t('配置规则：假如充值100元赠送5元的情况下：
100-5
一行一个规则。');?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['recharge_welfare_config'], ENT_QUOTES, 'UTF-8', false);?>
</textarea>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-support"
                                data-admin-mobile-description="设置主站客服 QQ 和网页客服地址。"><?php echo t("客服");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("客服QQ(主站)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="service_qq"
                                           inputmode="numeric"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('客服QQ');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['service_qq'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("网页客服地址(主站)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="service_url"
                                           inputmode="url"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('网页客服地址');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['service_url'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-cash"
                                data-admin-mobile-description="设置可用提现方式、单笔手续费和最低提现金额。"><?php echo t("提现");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("提现方式");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Options-->
                                    <div class="d-flex align-items-center mt-3">
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="cash_type_alipay" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['cash_type_alipay'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("支付宝");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="cash_type_wechat" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['cash_type_wechat'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("微信");?>
</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="cash_type_usdt" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['cash_type_usdt'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6">USDT(TRC20)</span>
                                        </label>
                                        <!--end::Option-->
                                        <!--begin::Option-->
                                        <label class="form-check form-check-inline form-check-solid me-5">
                                            <input class="form-check-input" name="cash_type_balance" type="checkbox"
                                                   value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['cash_type_balance'] == 1) {?> checked <?php }?>>
                                            <span class="fw-bold ps-2 fs-6"><?php echo t("钱包余额");?>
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
                                <label class="col-lg-4 col-form-label required fw-bold fs-6"><?php echo t("提现手续费(单笔固定)");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="cash_cost"
                                           inputmode="decimal"
                                           pattern="(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,2})?"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('提现手续费');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['cash_cost'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required  fw-bold fs-6"><?php echo t("最低提现金额");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="cash_min"
                                           inputmode="decimal"
                                           pattern="(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,2})?"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="<?php echo t('最低提现金额');?>
" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['cash_min'], ENT_QUOTES, 'UTF-8', false);?>
"/>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <h2 class="admin-mobile-settings-section-title" id="mobile-other-home"
                                data-admin-mobile-description="设置默认展开分类、首页商品推荐和推荐分类名称。"><?php echo t("首页展示");?>
</h2>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("默认展开分类");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <!--begin::Input-->
                                    <select name="default_category" class="form-select form-select-solid form-select-lg"
                                            data-control="select2" data-hide-search="true">
                                        <option value="0" <?php if ($_smarty_tpl->tpl_vars['config']->value['default_category'] == 0) {?> selected <?php }?>><?php echo t("不展开");?>

                                        </option>
                                        <option value="recommend" <?php if ($_smarty_tpl->tpl_vars['config']->value['default_category'] == "recommend") {?> selected <?php }?>><?php echo t("推荐");?>

                                        </option>
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['category']->value, 'cate');
$_smarty_tpl->tpl_vars['cate']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cate']->value) {
$_smarty_tpl->tpl_vars['cate']->do_else = false;
?>
                                            <option value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['cate']->value['id'], ENT_QUOTES, 'UTF-8', false);?>
" <?php if ($_smarty_tpl->tpl_vars['config']->value['default_category'] == $_smarty_tpl->tpl_vars['cate']->value['id']) {?> selected <?php }?>><?php echo htmlspecialchars(preg_replace('!\s+!u', ' ',preg_replace('!<[^>]*?>!', ' ', htmlspecialchars_decode($_smarty_tpl->tpl_vars['cate']->value['name'], ENT_QUOTES))), ENT_QUOTES, 'UTF-8', false);?>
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
                                <label class="col-lg-4 col-form-label fw-bold fs-6"><?php echo t("首页商品推荐");?>
</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <div class="form-check form-check-solid form-switch fv-row">
                                        <input class="form-check-input w-45px h-30px" type="checkbox"
                                               name="commodity_recommend"
                                               value="1" <?php if ($_smarty_tpl->tpl_vars['config']->value['commodity_recommend'] == 1) {?> checked <?php }?>/>
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label  fw-bold fs-6"><?php echo t("推荐分类名称");?>
</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row">
                                    <textarea class="form-control form-control-lg form-control-solid"   name="commodity_name" placeholder="<?php echo t('首页推荐分类名称');?>
"   rows="1"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['config']->value['commodity_name'], ENT_QUOTES, 'UTF-8', false);?>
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

<?php echo ready("/assets/admin/controller/config/other.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
