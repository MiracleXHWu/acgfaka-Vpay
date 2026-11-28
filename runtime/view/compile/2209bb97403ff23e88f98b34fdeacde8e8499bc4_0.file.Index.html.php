<?php
/* Smarty version 3.1.46, created on 2026-11-13 16:09:00
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Dashboard/Index.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af6c59c39d299_95250178',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2209bb97403ff23e88f98b34fdeacde8e8499bc4' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/Dashboard/Index.html',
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
function content_6af6c59c39d299_95250178 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo js("/assets/static/echarts.min.js");?>


<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--end::Toolbar-->

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-fluid">
            <div class="dash">
                <div class="dash__grid">
                    <aside class="dash__side">
                        <!--begin::Announcements-->
                        <section class="dash-card dash-news" aria-labelledby="dash-news-title">
                            <header class="dash-card__head">
                                <h2 class="dash-card__title dash-news__title" id="dash-news-title"><span class="material-icons-outlined" aria-hidden="true">campaign</span><?php echo t("官方公告");?>
</h2>
                                <button type="button" class="dash-news__toggle" aria-expanded="true" aria-controls="dash-news-list" aria-label="<?php echo t('收起官方公告');?>
">
                                    <span class="material-icons-outlined" aria-hidden="true">expand_less</span>
                                </button>
                            </header>
                            <div class="dash-news__list" id="dash-news-list" data-dash-news>
                                <span class="dash-news__item"><span class="dash-skel dash-skel--line"></span></span>
                                <span class="dash-news__item"><span class="dash-skel dash-skel--line"></span></span>
                                <span class="dash-news__item"><span class="dash-skel dash-skel--line"></span></span>
                            </div>
                        </section>
                        <!--end::Announcements-->

                        <!--begin::Account-->
                        <section class="dash-card dash-account" aria-label="<?php echo t('登录信息');?>
">
                            <div class="dash-account__who">
                                <img src="<?php if ($_smarty_tpl->tpl_vars['user']->value['avatar']) {
echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['avatar'], ENT_QUOTES, 'UTF-8', false);
} else { ?>/favicon.ico<?php }?>" alt="" class="dash-account__avatar">
                                <div class="dash-account__id">
                                    <strong class="dash-account__name"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['nickname'], ENT_QUOTES, 'UTF-8', false);?>
</strong>
                                    <span class="dash-account__email"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['email'], ENT_QUOTES, 'UTF-8', false);?>
</span>
                                </div>
                            </div>
                            <dl class="dash-account__list">
                                <div class="dash-account__row">
                                    <dt><?php echo t("本次登录 IP");?>
</dt>
                                    <dd class="dash-num"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['login_ip'], ENT_QUOTES, 'UTF-8', false);?>
</dd>
                                </div>
                                <div class="dash-account__row">
                                    <dt><?php echo t("上次登录");?>
</dt>
                                    <?php if ($_smarty_tpl->tpl_vars['user']->value['last_login_ip']) {?>
                                    <dd class="dash-num"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['last_login_ip'], ENT_QUOTES, 'UTF-8', false);?>
<small><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['user']->value['last_login_time'], ENT_QUOTES, 'UTF-8', false);?>
</small></dd>
                                    <?php } else { ?>
                                    <dd class="dash-account__muted"><?php echo t("暂无记录");?>
</dd>
                                    <?php }?>
                                </div>
                            </dl>
                        </section>
                        <!--end::Account-->
                    </aside>
                    <div class="dash__main">
                        <!--begin::Earnings-->
                        <section class="dash-card dash-earn" aria-label="<?php echo t('利润');?>
">
                            <div class="dash-feedback" data-dash-feedback="overview" role="status" aria-live="polite" hidden></div>
                            <div class="dash-earn__grid" data-dash-earn-grid aria-busy="true">
                                <div class="dash-earn__item dash-earn__item--today" data-dash-earn="today">
                                    <div class="dash-earn__head">
                                        <span class="dash-earn__label"><?php echo t("今日利润");?>
</span>
                                    </div>
                                    <strong class="dash-earn__value dash-num" data-dash-value><span class="dash-skel dash-skel--value"></span></strong>
                                    <span class="dash-earn__delta" data-dash-delta><span class="dash-skel"></span></span>
                                    <span class="dash-earn__meta" data-dash-meta></span>
                                </div>
                                <div class="dash-earn__item" data-dash-earn="yesterday">
                                    <div class="dash-earn__head">
                                        <span class="dash-earn__label"><?php echo t("昨日利润");?>
</span>
                                    </div>
                                    <strong class="dash-earn__value dash-num" data-dash-value><span class="dash-skel dash-skel--value"></span></strong>
                                    <span class="dash-earn__delta" data-dash-delta><span class="dash-skel"></span></span>
                                    <span class="dash-earn__meta" data-dash-meta></span>
                                </div>
                                <div class="dash-earn__item" data-dash-earn="month">
                                    <div class="dash-earn__head">
                                        <span class="dash-earn__label"><?php echo t("本月利润");?>
</span>
                                        <span class="dash-earn__aside" data-dash-last-month hidden></span>
                                    </div>
                                    <strong class="dash-earn__value dash-num" data-dash-value><span class="dash-skel dash-skel--value"></span></strong>
                                    <span class="dash-earn__delta" data-dash-delta><span class="dash-skel"></span></span>
                                    <span class="dash-earn__meta" data-dash-meta></span>
                                </div>
                            </div>
                        </section>
                        <!--end::Earnings-->

                        <!--begin::Todo-->
                        <section class="dash-card dash-todo" aria-labelledby="dash-todo-title">
                            <header class="dash-card__head">
                                <h2 class="dash-card__title" id="dash-todo-title"><?php echo t("待处理");?>
</h2>
                            </header>
                            <ul class="dash-todo__list" data-dash-todo aria-busy="true">
                                <li class="dash-todo__item"><span class="dash-todo__row"><span class="dash-skel dash-skel--line"></span></span></li>
                                <li class="dash-todo__item"><span class="dash-todo__row"><span class="dash-skel dash-skel--line"></span></span></li>
                                <li class="dash-todo__item"><span class="dash-todo__row"><span class="dash-skel dash-skel--line"></span></span></li>
                            </ul>
                        </section>
                        <!--end::Todo-->

                        <!--begin::Trend-->
                        <section class="dash-card dash-trend" aria-labelledby="dash-trend-title">
                            <header class="dash-card__head">
                                <div class="dash-card__heading">
                                    <h2 class="dash-card__title" id="dash-trend-title"><?php echo t("趋势");?>
</h2>
                                    <span class="dash-card__caption dash-num" data-trend-caption></span>
                                </div>
                                <div class="dash-seg" role="group" aria-label="<?php echo t('时间范围');?>
">
                                    <button type="button" class="dash-seg__btn is-active" data-trend-days="7" aria-pressed="true"><?php echo t("7 天");?>
</button>
                                    <button type="button" class="dash-seg__btn" data-trend-days="30" aria-pressed="false"><?php echo t("30 天");?>
</button>
                                </div>
                            </header>
                            <div class="dash-feedback" data-dash-feedback="trend" role="status" aria-live="polite" hidden></div>
                            <div class="dash-trend__tabs" role="tablist" aria-label="<?php echo t('指标');?>
">
                                <button type="button" role="tab" class="dash-trend__tab is-active" data-trend-metric="profit" aria-selected="true">
                                    <span class="dash-trend__tab-label"><?php echo t("利润");?>
</span>
                                    <span class="dash-trend__tab-value dash-num" data-trend-value="profit"><span class="dash-skel"></span></span>
                                </button>
                                <button type="button" role="tab" class="dash-trend__tab" data-trend-metric="turnover" aria-selected="false" tabindex="-1">
                                    <span class="dash-trend__tab-label"><?php echo t("成交额");?>
</span>
                                    <span class="dash-trend__tab-value dash-num" data-trend-value="turnover"><span class="dash-skel"></span></span>
                                </button>
                                <button type="button" role="tab" class="dash-trend__tab" data-trend-metric="orders" aria-selected="false" tabindex="-1">
                                    <span class="dash-trend__tab-label"><?php echo t("订单");?>
</span>
                                    <span class="dash-trend__tab-value dash-num" data-trend-value="orders"><span class="dash-skel"></span></span>
                                </button>
                                <button type="button" role="tab" class="dash-trend__tab" data-trend-metric="recharge" aria-selected="false" tabindex="-1">
                                    <span class="dash-trend__tab-label"><?php echo t("充值");?>
</span>
                                    <span class="dash-trend__tab-value dash-num" data-trend-value="recharge"><span class="dash-skel"></span></span>
                                </button>
                            </div>
                            <div class="dash-trend__stage">
                                <div class="dash-trend__chart" data-trend-chart data-chart aria-hidden="true"></div>
                                <p class="dash-trend__empty" data-trend-empty hidden><?php echo t("暂无数据");?>
</p>
                            </div>
                        </section>
                        <!--end::Trend-->

                        <!--begin::Business data-->
                        <section class="dash-card dash-data" aria-labelledby="dash-data-title">
                            <header class="dash-card__head">
                                <div class="dash-card__heading">
                                    <h2 class="dash-card__title" id="dash-data-title"><?php echo t("经营数据");?>
</h2>
                                    <span class="dash-card__caption dash-num" data-dash-range></span>
                                </div>
                                <div class="dash-seg" role="tablist" aria-label="<?php echo t('统计周期');?>
" data-dash-periods>
                                    <button type="button" role="tab" class="dash-seg__btn is-active" data-period="0" aria-selected="true"><?php echo t("今日");?>
</button>
                                    <button type="button" role="tab" class="dash-seg__btn" data-period="1" aria-selected="false" tabindex="-1"><?php echo t("昨日");?>
</button>
                                    <button type="button" role="tab" class="dash-seg__btn" data-period="2" aria-selected="false" tabindex="-1"><?php echo t("本周");?>
</button>
                                    <button type="button" role="tab" class="dash-seg__btn" data-period="3" aria-selected="false" tabindex="-1"><?php echo t("本月");?>
</button>
                                    <button type="button" role="tab" class="dash-seg__btn" data-period="4" aria-selected="false" tabindex="-1"><?php echo t("全部");?>
</button>
                                </div>
                            </header>
                            <div class="dash-feedback" data-dash-feedback="data" role="status" aria-live="polite" hidden></div>
                            <div class="dash-data__body" data-dash-detail aria-busy="true">
                                <div class="dash-kpis">
                                    <div class="dash-kpi">
                                        <span class="dash-kpi__label"><?php echo t("成交额");?>
</span>
                                        <strong class="dash-kpi__value dash-num" data-kpi="turnover"><span class="dash-skel dash-skel--kpi"></span></strong>
                                        <span class="dash-kpi__sub" data-kpi-sub="turnover"></span>
                                    </div>
                                    <div class="dash-kpi">
                                        <span class="dash-kpi__label"><?php echo t("利润");?>
</span>
                                        <strong class="dash-kpi__value dash-num" data-kpi="profit"><span class="dash-skel dash-skel--kpi"></span></strong>
                                        <span class="dash-kpi__sub" data-kpi-sub="profit"></span>
                                    </div>
                                    <div class="dash-kpi">
                                        <span class="dash-kpi__label"><?php echo t("成交订单");?>
</span>
                                        <strong class="dash-kpi__value dash-num" data-kpi="orders"><span class="dash-skel dash-skel--kpi"></span></strong>
                                        <span class="dash-kpi__sub" data-kpi-sub="orders"></span>
                                    </div>
                                    <div class="dash-kpi">
                                        <span class="dash-kpi__label"><?php echo t("客单价");?>
</span>
                                        <strong class="dash-kpi__value dash-num" data-kpi="avg"><span class="dash-skel dash-skel--kpi"></span></strong>
                                        <span class="dash-kpi__sub" data-kpi-sub="avg"></span>
                                    </div>
                                </div>

                                <div class="dash-panels">
                                    <section class="dash-panel" aria-labelledby="dash-flow-title">
                                        <h3 class="dash-panel__title" id="dash-flow-title"><?php echo t("利润构成");?>
</h3>
                                        <table class="dash-bars dash-bars--flow">
                                            <tbody>
                                                <tr class="dash-bars__row" data-flow="whole" data-flow-field="turnover">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("成交额");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                                <tr class="dash-bars__row" data-flow="deduct" data-flow-field="pay_cost">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("支付手续费");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                                <tr class="dash-bars__row" data-flow="deduct" data-flow-field="rent">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("成本");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                                <tr class="dash-bars__row" data-flow="deduct" data-flow-field="rebate_merchant">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("商户分成");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                                <tr class="dash-bars__row" data-flow="deduct" data-flow-field="rebate_substation">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("分站分成");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                                <tr class="dash-bars__row" data-flow="deduct" data-flow-field="divide_amount">
                                                    <th scope="row" class="dash-bars__name"><?php echo t("推广佣金");?>
</th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr class="dash-bars__row" data-flow="profit" data-flow-field="profit">
                                                    <th scope="row" class="dash-bars__name"><span data-dash-result-label><?php echo t("利润");?>
</span></th>
                                                    <td class="dash-bars__amount dash-num" data-flow-amount>—</td>
                                                    <td class="dash-bars__bar" aria-hidden="true"><span class="dash-bars__track"><span class="dash-bars__fill" data-flow-fill></span></span></td>
                                                    <td class="dash-bars__pct dash-num" data-flow-pct></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <p class="dash-panel__note" data-dash-commission hidden></p>
                                    </section>

                                    <div class="dash-panel-stack">
                                        <section class="dash-panel" aria-labelledby="dash-pay-title" data-dash-channels>
                                            <h3 class="dash-panel__title" id="dash-pay-title"><?php echo t("支付通道");?>
</h3>
                                            <table class="dash-bars dash-bars--channels" data-dash-channel-table></table>
                                            <p class="dash-panel__empty" data-dash-channel-empty hidden><?php echo t("暂无收款");?>
</p>
                                        </section>

                                        <section class="dash-panel" aria-labelledby="dash-minis-title">
                                            <h3 class="dash-panel__title" id="dash-minis-title"><?php echo t("会员与提现");?>
</h3>
                                            <dl class="dash-minis">
                                                <div class="dash-mini"><dt><?php echo t("新增会员");?>
</dt><dd class="dash-num" data-dash-field="user_register_num" data-dash-kind="count">—</dd></div>
                                                <div class="dash-mini"><dt><?php echo t("新开分站");?>
</dt><dd class="dash-num" data-dash-field="business" data-dash-kind="count">—</dd></div>
                                                <div class="dash-mini"><dt><?php echo t("会员充值");?>
</dt><dd class="dash-num" data-dash-field="recharge_amount">—</dd></div>
                                                <div class="dash-mini"><dt><?php echo t("提现打款");?>
</dt><dd class="dash-num" data-dash-field="cash_paid_out">—</dd></div>
                                                <div class="dash-mini"><dt><?php echo t("兑现到余额");?>
</dt><dd class="dash-num" data-dash-field="cash_to_balance">—</dd></div>
                                                <div class="dash-mini"><dt><?php echo t("提现手续费");?>
</dt><dd class="dash-num" data-dash-field="cash_fee_income">—</dd></div>
                                            </dl>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!--end::Business data-->
                    </div>

                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
<!--end::Content-->

<?php echo ready("/assets/admin/controller/dashboard/index.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
