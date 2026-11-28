<?php
/* Smarty version 3.1.46, created on 2026-11-27 23:10:21
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Agent/Promote.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6b099d5d4756d1_19658831',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fd5bd036691e9809420701b77bbfb1efd6e4475c' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Agent/Promote.html',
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
function content_6b099d5d4756d1_19658831 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">

    <!-- 推广链接 hero:链接 + 复制 + 二维码 + 分成规则 -->
    <div class="uc-card">
        <div class="uc-card__body">
            <div class="uc-promo">
                <div class="uc-promo__main">
                    <div class="uc-promo__title"><span class="material-icons-outlined">share</span><?php echo t("我的推广链接");?>
</div>
                    <div class="uc-promo__link">
                        <span class="uc-promo__url"><?php echo $_smarty_tpl->tpl_vars['share_url']->value;?>
</span>
                        <button type="button" class="uc-cta uc-promo__copy clipboard" data-text="<?php echo $_smarty_tpl->tpl_vars['share_url']->value;?>
"><span class="material-icons-outlined">content_copy</span><?php echo t("复制链接");?>
</button>
                    </div>
                    <div class="uc-promo__rule">
                        <span class="material-icons-outlined">auto_awesome</span>
                        <div>
                            <?php echo t("好友通过链接购买（或注册成为你的下级）后，每笔订单你都会获得分成，以硬币入账。");?>
<br>
                            <?php echo t("分成 = 成交价 − 你的拿货价");
if ($_smarty_tpl->tpl_vars['group']->value) {
echo t("，你当前等级");?>
 <b><?php echo lang($_smarty_tpl->tpl_vars['group']->value['name']);?>
</b> <?php echo t("的拿货价见下表");
}?>。
                        </div>
                    </div>
                </div>
                <div class="uc-promo__qr">
                    <div id="share-qrcode" data-url="<?php echo $_smarty_tpl->tpl_vars['share_url']->value;?>
"></div>
                    <div class="uc-promo__qrhint"><?php echo t("扫码直达");?>
</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 推广统计 -->
    <div class="uc-stats">
        <div class="uc-stat uc-stat--primary">
            <div class="uc-stat__label"><span class="material-icons-outlined">groups</span><?php echo t("推广人数");?>
</div>
            <div class="uc-stat__value"><?php echo $_smarty_tpl->tpl_vars['children']->value;?>
<span class="uc-stat__unit"><?php echo t("人");?>
</span></div>
        </div>
        <div class="uc-stat uc-stat--info">
            <div class="uc-stat__label"><span class="material-icons-outlined">receipt_long</span><?php echo t("推广订单");?>
</div>
            <div class="uc-stat__value"><?php echo $_smarty_tpl->tpl_vars['promote_orders']->value;?>
<span class="uc-stat__unit"><?php echo t("单");?>
</span></div>
        </div>
        <div class="uc-stat uc-stat--warning">
            <div class="uc-stat__label"><span class="material-icons-outlined">calendar_month</span><?php echo t("本月收益");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['promote_month']->value;?>
</div>
        </div>
        <div class="uc-stat uc-stat--success">
            <div class="uc-stat__label"><span class="material-icons-outlined">savings</span><?php echo t("累计收益");?>
</div>
            <div class="uc-stat__value"><span class="cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['promote_total']->value;?>
</div>
        </div>
    </div>

    <!-- 商品预计收益表 -->
    <div class="uc-card">
        <div class="uc-card__head">
            <span class="material-icons-outlined">payments</span>
            <span class="uc-card__title"><?php echo t("商品预计收益");?>
</span>
            <span class="uc-card__tools uc-hint"><?php echo t("按游客价成交估算 · 会员购买时实际分成会略低");?>
</span>
        </div>
        <div class="uc-card__body">
            <table id="promote-table"></table>
        </div>
    </div>

    <!-- 最近推广订单 -->
    <div class="uc-card">
        <div class="uc-card__head">
            <span class="material-icons-outlined">history</span>
            <span class="uc-card__title"><?php echo t("最近推广订单");?>
</span>
        </div>
        <div class="uc-card__body">
            <?php if (count($_smarty_tpl->tpl_vars['recent']->value) > 0) {?>
            <div class="uc-list">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['recent']->value, 'o');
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
                        <?php if ($_smarty_tpl->tpl_vars['o']->value['divide_amount'] > 0) {?><div class="uc-list__gain"><?php echo t("分成");?>
 <?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['o']->value['divide_amount'];?>
</div><?php }?>
                    </div>
                </div>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
            <?php } else { ?>
            <div class="uc-blank"><span class="material-icons-outlined">share</span><p><?php echo t("还没有推广订单，把链接分享给朋友吧");?>
</p></div>
            <?php }?>
        </div>
    </div>

</div>

<?php echo ready("/assets/user/controller/user/promote.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
