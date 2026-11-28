<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:35:06
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Dashboard/Index.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72e2a90bb63_10029209',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7bacd176c0d12e831382c0107940f7d88e48724d' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Dashboard/Index.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6af72e2a90bb63_10029209 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">

    <!-- 资产 -->
    <div class="uc-subhead"><?php echo t("资产数据");?>
</div>
    <div class="uc-stats">
        <div class="uc-stat uc-stat--primary">
            <div class="uc-stat__label"><span class="material-icons-outlined">account_balance_wallet</span><?php echo t("余额");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['user']->value['balance'];?>
</div>
        </div>
        <div class="uc-stat uc-stat--coin">
            <div class="uc-stat__label"><span class="material-icons-outlined">paid</span><?php echo t("硬币");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['user']->value['coin'];?>
</div>
        </div>
        <div class="uc-stat uc-stat--info">
            <div class="uc-stat__label"><span class="material-icons-outlined">savings</span><?php echo t("元气（总充值）");?>
</div>
            <div class="uc-stat__value"><?php echo $_smarty_tpl->tpl_vars['user']->value['recharge'];?>
</div>
        </div>
        <div class="uc-stat uc-stat--success">
            <div class="uc-stat__label"><span class="material-icons-outlined">trending_up</span><?php echo t("总收入（硬币）");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['user']->value['total_coin'];?>
</div>
        </div>
    </div>

    <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']) {?>
    <!-- 经营(商家) -->
    <div class="uc-subhead"><?php echo t("经营数据");?>
</div>
    <div class="uc-stats">
        <div class="uc-stat uc-stat--success">
            <div class="uc-stat__label"><span class="material-icons-outlined">today</span><?php echo t("今日收入");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['today_income']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--info">
            <div class="uc-stat__label"><span class="material-icons-outlined">event</span><?php echo t("昨日收入");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['yesterday_income']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--warning">
            <div class="uc-stat__label"><span class="material-icons-outlined">date_range</span><?php echo t("本月收入");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['month_income']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--primary">
            <div class="uc-stat__label"><span class="material-icons-outlined">insights</span><?php echo t("总交易");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['trade']->value;?>
</div>
        </div>
    </div>
    <div class="uc-strip">
        <a class="uc-strip__item" href="/user/order/index">
            <span class="material-icons-outlined">receipt_long</span>
            <span class="uc-strip__k"><?php echo t("今日订单");?>
</span>
            <span class="uc-strip__v"><?php echo $_smarty_tpl->tpl_vars['today_orders']->value;?>
<span class="uc-stat__unit"><?php echo t("单");?>
</span></span>
        </a>
        <a class="uc-strip__item <?php if ($_smarty_tpl->tpl_vars['pending_delivery']->value > 0) {?>uc-strip__item--alert<?php }?>" href="/user/order/index">
            <span class="material-icons-outlined">local_shipping</span>
            <span class="uc-strip__k"><?php echo t("待发货");?>
</span>
            <span class="uc-strip__v"><?php echo $_smarty_tpl->tpl_vars['pending_delivery']->value;?>
<span class="uc-stat__unit"><?php echo t("单");?>
</span></span>
        </a>
        <a class="uc-strip__item" href="/user/card/index">
            <span class="material-icons-outlined">vpn_key</span>
            <span class="uc-strip__k"><?php echo t("未售卡密");?>
</span>
            <span class="uc-strip__v"><?php echo $_smarty_tpl->tpl_vars['card_unsold']->value;?>
<span class="uc-stat__unit"><?php echo t("张");?>
</span></span>
        </a>
        <a class="uc-strip__item" href="/user/commodity/index">
            <span class="material-icons-outlined">inventory_2</span>
            <span class="uc-strip__k"><?php echo t("在售商品");?>
</span>
            <span class="uc-strip__v"><?php echo $_smarty_tpl->tpl_vars['commodity_online']->value;?>
<span class="uc-stat__unit">/ <?php echo $_smarty_tpl->tpl_vars['commodity_count']->value;?>
</span></span>
        </a>
    </div>

    <div class="uc-cols">
        <div class="uc-card uc-col">
            <div class="uc-card__head">
                <span class="material-icons-outlined">bar_chart</span>
                <span class="uc-card__title"><?php echo t("近 7 日收入");?>
</span>
                <span class="uc-card__tools uc-hint"><?php echo t("峰值");?>
 <?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['week_series_max']->value;?>
</span>
            </div>
            <div class="uc-card__body">
                <div class="uc-spark">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['week_series']->value, 'd');
$_smarty_tpl->tpl_vars['d']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['d']->value) {
$_smarty_tpl->tpl_vars['d']->do_else = false;
?>
                    <div class="uc-spark__col" title="<?php echo $_smarty_tpl->tpl_vars['d']->value['label'];?>
：<?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['d']->value['amount'];?>
">
                        <div class="uc-spark__bar" style="height: <?php echo $_smarty_tpl->tpl_vars['d']->value['pct'];?>
%"></div>
                        <div class="uc-spark__label"><?php echo $_smarty_tpl->tpl_vars['d']->value['label'];?>
</div>
                    </div>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            </div>
        </div>
        <div class="uc-card uc-col">
            <div class="uc-card__head">
                <span class="material-icons-outlined">storefront</span>
                <span class="uc-card__title"><?php echo t("最近卖出");?>
</span>
                <a class="uc-card__tools uc-more" href="/user/order/index"><?php echo t("全部订单");?>
<span class="material-icons-outlined">chevron_right</span></a>
            </div>
            <div class="uc-card__body">
                <?php if (count($_smarty_tpl->tpl_vars['recent_sales']->value) > 0) {?>
                <div class="uc-list">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['recent_sales']->value, 'o');
$_smarty_tpl->tpl_vars['o']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['o']->value) {
$_smarty_tpl->tpl_vars['o']->do_else = false;
?>
                    <div class="uc-list__row">
                        <img class="uc-list__icon" src="<?php echo $_smarty_tpl->tpl_vars['o']->value['commodity']['cover'];?>
" alt="">
                        <div class="uc-list__main">
                            <div class="uc-list__name"><?php echo $_smarty_tpl->tpl_vars['o']->value['commodity']['name'];?>
</div>
                            <div class="uc-list__time"><?php echo $_smarty_tpl->tpl_vars['o']->value['create_time'];?>
</div>
                        </div>
                        <div class="uc-list__end">
                            <div class="uc-list__amount"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['o']->value['amount'];?>
</div>
                            <?php if ($_smarty_tpl->tpl_vars['o']->value['rebate'] > 0) {?><div class="uc-list__gain"><?php echo t("赚");?>
 <?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['o']->value['rebate'];?>
</div><?php }?>
                        </div>
                    </div>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
                <?php } else { ?>
                <div class="uc-blank"><span class="material-icons-outlined">storefront</span><p><?php echo t("还没有卖出记录，把商品分享出去吧");?>
</p></div>
                <?php }?>
            </div>
        </div>
    </div>
    <?php }?>

    <!-- 消费(所有人) -->
    <div class="uc-subhead"><?php echo t("消费数据");?>

        <span class="uc-subhead__tools">
            <a class="uc-quick" href="/" target="_blank"><span class="material-icons-outlined">shopping_cart</span><?php echo t("去购物");?>
</a>
            <a class="uc-quick uc-quick--ghost" href="/user/recharge/index"><span class="material-icons-outlined">bolt</span><?php echo t("去充值");?>
</a>
        </span>
    </div>
    <div class="uc-stats uc-stats--3">
        <div class="uc-stat uc-stat--info">
            <div class="uc-stat__label"><span class="material-icons-outlined">calendar_month</span><?php echo t("本月购物");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['buy_month']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--primary">
            <div class="uc-stat__label"><span class="material-icons-outlined">shopping_bag</span><?php echo t("累计购物");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['buy_total']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--success">
            <div class="uc-stat__label"><span class="material-icons-outlined">receipt</span><?php echo t("累计订单");?>
</div>
            <div class="uc-stat__value"><?php echo $_smarty_tpl->tpl_vars['buy_count']->value;?>
<span class="uc-stat__unit"><?php echo t("单");?>
</span></div>
        </div>
    </div>

    <div class="uc-card uc-recent-buys">
        <div class="uc-card__head">
            <span class="material-icons-outlined">history</span>
            <span class="uc-card__title"><?php echo t("最近购买");?>
</span>
            <a class="uc-card__tools uc-more" href="/user/personal/purchaseRecord"><?php echo t("全部记录");?>
<span class="material-icons-outlined">chevron_right</span></a>
        </div>
        <div class="uc-card__body">
            <table id="recent-buy-table"></table>
        </div>
    </div>

</div>

<?php echo ready("/assets/user/controller/dashboard/index.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
