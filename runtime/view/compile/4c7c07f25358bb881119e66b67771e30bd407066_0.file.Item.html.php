<?php
/* Smarty version 3.1.46, created on 2026-11-15 11:10:30
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Index/Item.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af922a6b15617_66104585',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4c7c07f25358bb881119e66b67771e30bd407066' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/Index/Item.html',
      1 => 1794710396,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./Header.html' => 1,
    'file:./Footer.html' => 1,
  ),
),false)) {
function content_6af922a6b15617_66104585 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:./Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo item_var($_smarty_tpl->tpl_vars['item']->value);?>

<main class="container py-4">

    <div class="panel mt-3 item-panel">
        <div class="panel-body">
            <div class="row g-4 align-items-stretch">

                <div class="col-12 col-lg-6 d-flex">
                    <div class="acg-card w-100 acg-cover">
                        <img src="<?php echo $_smarty_tpl->tpl_vars['item']->value['cover'];?>
" class="item-cover">
                    </div>
                </div>


                <div class="col-12 col-lg-6 d-flex">
                    <div class="flex-fill item-buy">
                        <h4><?php echo lang($_smarty_tpl->tpl_vars['item']->value['name']);?>
</h4>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <?php if ($_smarty_tpl->tpl_vars['item']->value['seckill_status'] == 1) {?>
                                <span class="badge-soft snap-up" style="display: none;"></span>
                            <?php }?>
                            <span class="badge-soft badge-soft-success"><?php if ($_smarty_tpl->tpl_vars['item']->value['delivery_way'] == 0) {
echo t("自动发货");
} else {
echo t("在线发货");
}?></span>
                            <span class="badge-soft badge-soft-primary"><?php echo t("已售");?>
 <?php echo $_smarty_tpl->tpl_vars['item']->value['order_sold'];?>
</span>
                            <span class="badge-soft badge-soft-success item-stock"><?php echo t("库存");?>
 <?php echo $_smarty_tpl->tpl_vars['item']->value['stock'];?>
</span>
                            <span class="badge-soft badge-soft-info shared-button"><i
                                        class="fa-duotone fa-regular fa-share-from-square"></i></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-3 abacus">
                            <div class="price"><i class="fa-duotone fa-regular fa-spinner-third icon-spin fs-6"></i></div>
                        </div>
                        <div class="buy-divider"></div>
                        <form method="post" class="vstack gap-3">
                            <?php if (!empty($_smarty_tpl->tpl_vars['item']->value['config']['category'])) {?>
                                <div>
                                    <label class="form-label mb-1"><?php echo t("宝贝类型");?>
</label>
                                    <div class="sku-list">
                                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['item']->value['config']['category'], 'price', false, 'race');
$_smarty_tpl->tpl_vars['price']->index = -1;
$_smarty_tpl->tpl_vars['price']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['race']->value => $_smarty_tpl->tpl_vars['price']->value) {
$_smarty_tpl->tpl_vars['price']->do_else = false;
$_smarty_tpl->tpl_vars['price']->index++;
$_smarty_tpl->tpl_vars['price']->first = !$_smarty_tpl->tpl_vars['price']->index;
$__foreach_price_0_saved = $_smarty_tpl->tpl_vars['price'];
?>
                                                                                        <a class="switch-race sku <?php if ($_smarty_tpl->tpl_vars['price']->first) {?>is-primary<?php }?>"
                                               data-sku="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['race']->value, ENT_QUOTES, 'UTF-8', false);?>
"
                                               data-price="<?php echo $_smarty_tpl->tpl_vars['price']->value;?>
"
                                               href="javascript:void(0);"><?php echo lang($_smarty_tpl->tpl_vars['race']->value);?>
<span
                                                        class="badge-money"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['price']->value;?>
</span></a>
                                        <?php
$_smarty_tpl->tpl_vars['price'] = $__foreach_price_0_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                    </div>
                                </div>
                            <?php }?>

                            <?php if (!empty($_smarty_tpl->tpl_vars['item']->value['config']['sku'])) {?>
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['item']->value['config']['sku'], 'sku', false, 'name');
$_smarty_tpl->tpl_vars['sku']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['name']->value => $_smarty_tpl->tpl_vars['sku']->value) {
$_smarty_tpl->tpl_vars['sku']->do_else = false;
?>
                                    <div>
                                        <label class="form-label mb-1"><?php echo lang($_smarty_tpl->tpl_vars['name']->value);?>
</label>
                                        <div class="sku-list">
                                            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['sku']->value, 'price', false, 'key');
$_smarty_tpl->tpl_vars['price']->index = -1;
$_smarty_tpl->tpl_vars['price']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['price']->value) {
$_smarty_tpl->tpl_vars['price']->do_else = false;
$_smarty_tpl->tpl_vars['price']->index++;
$_smarty_tpl->tpl_vars['price']->first = !$_smarty_tpl->tpl_vars['price']->index;
$__foreach_price_2_saved = $_smarty_tpl->tpl_vars['price'];
?>
                                                                                                <a class="switch-sku sku <?php if ($_smarty_tpl->tpl_vars['price']->first) {?>is-primary<?php }?>"
                                                   data-sku="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['name']->value, ENT_QUOTES, 'UTF-8', false);?>
"
                                                   data-value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['key']->value, ENT_QUOTES, 'UTF-8', false);?>
" data-price="<?php echo $_smarty_tpl->tpl_vars['price']->value;?>
"
                                                   href="javascript:void(0);"><?php echo lang($_smarty_tpl->tpl_vars['key']->value);
if ($_smarty_tpl->tpl_vars['price']->value > 0) {?><span
                                                            class="badge-money">
                                                        +<?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];
echo $_smarty_tpl->tpl_vars['price']->value;?>
</span><?php }?></a>
                                            <?php
$_smarty_tpl->tpl_vars['price'] = $__foreach_price_2_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                        </div>
                                    </div>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            <?php }?>

                            <?php if ($_smarty_tpl->tpl_vars['item']->value['draft_status'] == 1) {?>
                                <div>
                                    <input type="hidden" name="card_id" class="form-control">
                                    <label class="form-label mb-1"><?php echo t("自选账号");?>
</label>
                                    <button type="button" class="optional-card"><?php echo t("未自选,将随机发货");?>
</button>
                                </div>
                            <?php }?>

                            <?php if (!$_smarty_tpl->tpl_vars['user']->value) {?>
                                <div>
                                    <label class="form-label mb-1"><?php echo contact_type_msg($_smarty_tpl->tpl_vars['item']->value['contact_type']);?>
</label>
                                    <input type="text" name="contact" class="form-control"
                                           placeholder="<?php echo t('请输入您的');
echo contact_type_msg($_smarty_tpl->tpl_vars['item']->value['contact_type']);?>
">
                                </div>
                            <?php }?>

                            <?php if ($_smarty_tpl->tpl_vars['item']->value['coupon'] == 1) {?>
                                <div>
                                    <label class="form-label mb-1"><?php echo t("优惠券");?>
</label>
                                    <input type="text" class="form-control" name="coupon"
                                           placeholder="<?php echo t('优惠券代码，没有则不填');?>
">
                                </div>
                            <?php }?>

                            <?php echo widget_render($_smarty_tpl->tpl_vars['item']->value['widget']);?>


                            <?php if ($_smarty_tpl->tpl_vars['item']->value['password_status'] == 1) {?>
                                <div>
                                    <label class="form-label mb-1"><?php echo t("查询密码");?>
</label>
                                    <input type="password" class="form-control" name="password"
                                           placeholder="<?php echo t('设置查询订单的密码');?>
">
                                </div>
                            <?php }?>

                            <div>
                                <label class="form-label mb-1"><?php echo t("购买数量");?>
</label>
                                <div class="input-group qty-group">
                                    <button type="button" class="change-num-sub">-</button>
                                    <input type="number" class="form-control text-center" name="num"
                                           value="<?php if ($_smarty_tpl->tpl_vars['item']->value['minimum'] > 0) {
echo $_smarty_tpl->tpl_vars['item']->value['minimum'];
} else { ?>1<?php }?>">
                                    <button type="button" class="change-num-add">+</button>
                                </div>
                            </div>

                            <?php if ($_smarty_tpl->tpl_vars['item']->value['trade_captcha'] == 1) {?>
                                <div>
                                    <label class="form-label mb-1"><?php echo t("人机验证");?>
</label>
                                    <div class="input-group captcha-group" style="width: 240px;">
                                        <input type="text" class="form-control captcha-input" placeholder="<?php echo t('图形验证码');?>
"
                                               name="captcha">
                                        <div class="input-group-append">
                                            <img class="input-group-text captcha-img"
                                                 src="/user/captcha/image?action=trade"/>
                                        </div>
                                    </div>
                                </div>
                            <?php }?>

                            <div class="cash-pay" style="display: none;">
                                <label class="form-label mb-2"><i class="fa-duotone fa-regular fa-cart-shopping"></i>
                                    <?php echo t("付款");?>
</label>
                                <div class="pay-list">
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>


    <div class="panel mt-3 item-detail">
        <div class="panel-header">
            <span class="icon"><i class="fa-duotone fa-regular fa-memo-circle-info"></i></span>
            <h6 class="panel-title"><?php echo t("宝贝详情");?>
</h6>
        </div>
        <div class="panel-body">
            <?php echo lang($_smarty_tpl->tpl_vars['item']->value['description']);?>

        </div>
    </div>


</main>
<?php echo ready("/assets/user/controller/index/item.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:./Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
