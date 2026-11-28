<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:40:07
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Recharge.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72f57de9f95_00157512',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f49ceb006f8a7fdc6168803b7368d85eda008cd3' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Recharge.html',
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
function content_6af72f57de9f95_00157512 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">
    <div class="uc-topup" data-balance="<?php echo $_smarty_tpl->tpl_vars['user']->value['balance'];?>
" data-energy="<?php echo $_smarty_tpl->tpl_vars['user']->value['recharge'];?>
" data-min="<?php echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
" data-max="<?php echo $_smarty_tpl->tpl_vars['config']->value['recharge_max'];?>
">
        <section class="uc-card uc-topup-overview">
            <div class="uc-card__body">
                <span class="uc-topup-overview__glow"></span>
                <div class="uc-topup-balance">
                    <span class="uc-topup-balance__icon"><span class="material-icons-outlined">account_balance_wallet</span></span>
                    <div class="uc-topup-balance__copy">
                        <span class="uc-topup-balance__eyebrow"><span class="material-icons-outlined">add_card</span><?php echo t("充值中心");?>
</span>
                        <span class="uc-topup-balance__label"><?php echo t("账户余额");?>
</span>
                        <div class="uc-topup-balance__value"><small><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</small><?php echo $_smarty_tpl->tpl_vars['user']->value['balance'];?>
</div>
                        <span class="uc-topup-balance__hint"><?php echo t("充值成功后余额即时更新，可用于购买商品");?>
</span>
                    </div>
                </div>

                <div class="uc-topup-progress">
                    <div class="uc-topup-progress__head">
                        <div>
                            <span class="uc-topup-progress__label"><?php echo t("会员成长");?>
</span>
                            <span class="uc-topup-progress__level"><img src="<?php echo $_smarty_tpl->tpl_vars['user']->value['group']['icon'];?>
" alt=""><?php echo lang($_smarty_tpl->tpl_vars['user']->value['group']['name']);?>
</span>
                        </div>
                        <strong><?php echo $_smarty_tpl->tpl_vars['user']->value['recharge'];?>
<small><?php echo t("元气");?>
</small></strong>
                    </div>
                    <div class="uc-topup-progress__track"><span style="width:<?php echo $_smarty_tpl->tpl_vars['progress']->value;?>
%;"></span></div>
                    <div class="uc-topup-progress__foot">
                        <?php if ($_smarty_tpl->tpl_vars['groupNext']->value) {?>
                        <span><span class="material-icons-outlined">trending_up</span><?php echo t("距离");?>
 <b><?php echo lang($_smarty_tpl->tpl_vars['groupNext']->value['name']);?>
</b></span>
                        <span><?php echo t("还需");?>
 <b><?php echo $_smarty_tpl->tpl_vars['groupNext']->value['recharge']-$_smarty_tpl->tpl_vars['user']->value['recharge'];?>
</b> <?php echo t("元气");?>
</span>
                        <?php } else { ?>
                        <span><span class="material-icons-outlined">workspace_premium</span><?php echo t("已达到最高等级");?>
</span>
                        <span><?php echo t("全部会员权益已解锁");?>
</span>
                        <?php }?>
                    </div>
                </div>
            </div>
        </section>

        <div class="uc-topup-grid">
            <section class="uc-card uc-topup-form">
                <div class="uc-card__head">
                    <span class="material-icons-outlined">payments</span>
                    <div class="uc-topup-cardtitle">
                        <span class="uc-card__title"><?php echo t("为账户充值");?>
</span>
                        <span class="uc-card__sub"><?php echo t("选择金额与支付方式");?>
</span>
                    </div>
                </div>
                <div class="uc-card__body">
                    <form class="layui-form" action="">
                        <div class="uc-topup-section">
                            <div class="uc-topup-section__head">
                                <div><strong><?php echo t("充值金额");?>
</strong><span><?php echo t("可选择推荐金额，也可以手动输入");?>
</span></div>
                                <span class="uc-topup-section__step">01</span>
                            </div>
                            <div class="uc-topup-presets">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['presets']->value, 'p');
$_smarty_tpl->tpl_vars['p']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['p']->value) {
$_smarty_tpl->tpl_vars['p']->do_else = false;
?>
                                <button type="button" class="uc-topup-preset" data-amount="<?php echo $_smarty_tpl->tpl_vars['p']->value;?>
"><small><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</small><?php echo $_smarty_tpl->tpl_vars['p']->value;?>
</button>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                            <div class="uc-topup-amount">
                                <span class="uc-topup-amount__cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span>
                                <input type="text" name="amount" required value="<?php echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
" inputmode="decimal" autocomplete="off" aria-label="<?php echo t('充值金额');?>
" class="layui-input">
                                <span class="uc-topup-amount__unit"><?php echo t("人民币");?>
</span>
                            </div>
                            <div class="uc-topup-limit">
                                <span class="material-icons-outlined">info</span>
                                <?php echo t("单次最低");?>
 <b><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
</b><?php if ($_smarty_tpl->tpl_vars['config']->value['recharge_max'] > 0 && $_smarty_tpl->tpl_vars['config']->value['recharge_max'] > $_smarty_tpl->tpl_vars['presets']->value[0]) {?><span>·</span><?php echo t("单次最高");?>
 <b><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['config']->value['recharge_max'];?>
</b><?php } else { ?><span>·</span><?php echo t("充值金额不设上限");
}?>
                            </div>
                            <?php if ($_smarty_tpl->tpl_vars['config']->value['recharge_welfare'] == 1 && count($_smarty_tpl->tpl_vars['welfareConfig']->value) > 0) {?>
                            <div class="uc-topup-bonuses">
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['welfareConfig']->value, 'wc');
$_smarty_tpl->tpl_vars['wc']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['wc']->value) {
$_smarty_tpl->tpl_vars['wc']->do_else = false;
?>
                                <span class="uc-topup-bonus" data-threshold="<?php echo $_smarty_tpl->tpl_vars['wc']->value['recharge'];?>
" data-bonus="<?php echo $_smarty_tpl->tpl_vars['wc']->value['amount'];?>
"><span class="material-icons-outlined">redeem</span><?php echo t("满");?>
 <b><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['wc']->value['recharge'];?>
</b> <?php echo t("赠");?>
 <b><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['wc']->value['amount'];?>
</b></span>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            </div>
                            <?php }?>
                        </div>

                        <div class="uc-topup-section uc-topup-section--pay">
                            <div class="uc-topup-section__head">
                                <div><strong><?php echo t("支付方式");?>
</strong><span><?php echo t("请选择本次使用的支付渠道");?>
</span></div>
                                <span class="uc-topup-section__step">02</span>
                            </div>
                            <div class="pay-list uc-topup-methods"></div>
                        </div>

                        <div class="uc-topup-submit">
                            <button type="button" class="uc-cta payButton" disabled aria-disabled="true">
                                <span class="material-icons-outlined">arrow_outward</span>
                                <span class="uc-topup-submit__label"><?php echo t("请选择支付方式");?>
</span>
                            </button>
                            <span><span class="material-icons-outlined">verified_user</span><?php echo t("支付过程由对应渠道安全处理");?>
</span>
                        </div>
                    </form>
                </div>
            </section>

            <aside class="uc-card uc-topup-summary">
                <div class="uc-card__head">
                    <span class="material-icons-outlined">receipt_long</span>
                    <div class="uc-topup-cardtitle">
                        <span class="uc-card__title"><?php echo t("充值确认");?>
</span>
                        <span class="uc-card__sub"><?php echo t("提交前请核对本次信息");?>
</span>
                    </div>
                </div>
                <div class="uc-card__body">
                    <div class="uc-topup-summary__hero">
                        <span><?php echo t("预计入账");?>
</span>
                        <strong><small><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</small><span class="uc-topup-total"><?php echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
</span></strong>
                        <em><?php echo t("含符合条件的活动赠送");?>
</em>
                    </div>
                    <div class="uc-topup-summary__rows">
                        <div><span><?php echo t("充值金额");?>
</span><strong><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
<span class="uc-topup-principal"><?php echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
</span></strong></div>
                        <div><span><?php echo t("活动赠送");?>
</span><strong class="uc-topup-gift">+<?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
0</strong></div>
                        <div><span><?php echo t("获得元气");?>
</span><strong><span class="uc-topup-energy"><?php echo $_smarty_tpl->tpl_vars['presets']->value[0];?>
</span> <?php echo t("元气");?>
</strong></div>
                        <div><span><?php echo t("支付方式");?>
</span><strong class="uc-topup-method-name"><?php echo t("待选择");?>
</strong></div>
                    </div>
                    <div class="uc-topup-summary__status is-waiting">
                        <span class="material-icons-outlined">touch_app</span>
                        <span class="uc-topup-status-text"><?php echo t("请选择一种支付方式");?>
</span>
                    </div>
                    <div class="uc-topup-summary__note">
                        <span class="material-icons-outlined">info</span>
                        <div><strong><?php echo t("温馨提示");?>
</strong><span><?php echo t("支付渠道可能收取服务费，最终支付金额以收银台展示为准。");?>
</span></div>
                    </div>
                    <div class="uc-topup-summary__safe">
                        <span class="material-icons-outlined">shield</span>
                        <span><?php echo t("支付完成后请勿重复提交；页面会自动更新充值结果。");?>
</span>
                    </div>
                </div>
            </aside>
        </div>

        <section class="uc-card uc-topup-growth">
            <div class="uc-card__head">
                <span class="material-icons-outlined">workspace_premium</span>
                <div class="uc-topup-cardtitle">
                    <span class="uc-card__title"><?php echo t("等级成长路径");?>
</span>
                    <span class="uc-card__sub"><?php echo t("充值或消费均可获得元气，比例 1:1");?>
</span>
                </div>
                <span class="uc-topup-growth__current"><?php echo t("当前：");
echo lang($_smarty_tpl->tpl_vars['user']->value['group']['name']);?>
</span>
                <span class="uc-topup-growth__swipe"><span class="material-icons-outlined">swipe</span><?php echo t("左右滑动");?>
</span>
            </div>
            <div class="uc-card__body">
                <div class="uc-topup-levels">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['groups']->value, 'g');
$_smarty_tpl->tpl_vars['g']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['g']->value) {
$_smarty_tpl->tpl_vars['g']->do_else = false;
?>
                    <div class="uc-topup-level<?php if ($_smarty_tpl->tpl_vars['user']->value['recharge'] >= $_smarty_tpl->tpl_vars['g']->value['recharge']) {?> is-unlocked<?php }
if ($_smarty_tpl->tpl_vars['g']->value['id'] == $_smarty_tpl->tpl_vars['user']->value['group']['id']) {?> is-current<?php }?>">
                        <span class="uc-topup-level__mark">
                            <img src="<?php echo $_smarty_tpl->tpl_vars['g']->value['icon'];?>
" alt="">
                            <span class="material-icons-outlined">check</span>
                        </span>
                        <strong><?php echo lang($_smarty_tpl->tpl_vars['g']->value['name']);?>
</strong>
                        <small><?php echo $_smarty_tpl->tpl_vars['g']->value['recharge'];?>
 <?php echo t("元气");?>
</small>
                        <?php if ($_smarty_tpl->tpl_vars['g']->value['id'] == $_smarty_tpl->tpl_vars['user']->value['group']['id']) {?><em><?php echo t("当前");?>
</em><?php }?>
                    </div>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            </div>
        </section>
    </div>
</div>

<?php echo ready("/assets/user/controller/user/recharge.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
