<?php
/* Smarty version 3.1.46, created on 2026-11-15 14:59:05
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Business.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af958398b41f5_17526814',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fafc69a80f5cc23231dba074168a8a11308f2f18' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Business.html',
      1 => 1794710396,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6af958398b41f5_17526814 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo set_script_var(array("_business_notice_var"=>$_smarty_tpl->tpl_vars['business']->value['notice']));?>

<div class="uc-main">
    <?php if (!$_smarty_tpl->tpl_vars['business']->value || $_smarty_tpl->tpl_vars['purchase']->value == 1 && $_smarty_tpl->tpl_vars['business']->value) {?>
        <div class="uc-card">
            <div class="uc-card__head">
                <span class="material-icons-outlined"><?php if (!$_smarty_tpl->tpl_vars['business']->value) {?>add_business<?php } else { ?>workspace_premium<?php }?></span>
                <span class="uc-card__title"><?php if (!$_smarty_tpl->tpl_vars['business']->value) {
echo t("开通店铺");
} else {
echo t("升级店铺");
}?></span>
            </div>
            <div class="uc-card__body">
                <?php if (!$_smarty_tpl->tpl_vars['business']->value) {?><blockquote class="elem-quote"><?php echo t("您还没有开通店铺，选择下面的套餐即可立即开通。");?>
</blockquote><?php }?>
                <?php if ($_smarty_tpl->tpl_vars['purchase']->value == 1) {?><blockquote class="elem-quote"><?php echo t("升级您的店铺，享受更多权益。");?>
</blockquote><?php }?>

                <form class="layui-form" action="">
                    <div class="uc-subhead"><?php echo t("选择套餐");?>
 <span class="uc-hint" style="font-weight:400;"><?php echo t("点击卡片选择，一次性开通、永久有效");?>
</span></div>
                    <div class="uc-plans">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['level']->value, 'le', true);
$_smarty_tpl->tpl_vars['le']->iteration = 0;
$_smarty_tpl->tpl_vars['le']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['le']->value) {
$_smarty_tpl->tpl_vars['le']->do_else = false;
$_smarty_tpl->tpl_vars['le']->iteration++;
$_smarty_tpl->tpl_vars['le']->last = $_smarty_tpl->tpl_vars['le']->iteration === $_smarty_tpl->tpl_vars['le']->total;
$__foreach_le_0_saved = $_smarty_tpl->tpl_vars['le'];
?>
                        <a class="uc-plan business-group <?php if ($_smarty_tpl->tpl_vars['le']->last && $_smarty_tpl->tpl_vars['le']->total > 1) {?>uc-plan--reco<?php }?>" data-id="<?php echo $_smarty_tpl->tpl_vars['le']->value['id'];?>
" href="javascript:;">
                            <span class="uc-plan__pick"><span class="material-icons-outlined">check</span></span>
                            <div class="uc-plan__head">
                                <img class="uc-plan__icon" src="<?php echo $_smarty_tpl->tpl_vars['le']->value['icon'];?>
">
                                <span class="uc-plan__name"><?php echo lang($_smarty_tpl->tpl_vars['le']->value['name']);?>
</span>
                                <?php if ($_smarty_tpl->tpl_vars['le']->last && $_smarty_tpl->tpl_vars['le']->total > 1) {?><span class="uc-plan__badge"><?php echo t("推荐");?>
</span><?php }?>
                            </div>
                            <div class="uc-plan__price"><span class="uc-plan__cur"><?php echo $_smarty_tpl->tpl_vars['config']->value['currency_symbol'];?>
</span><?php echo $_smarty_tpl->tpl_vars['le']->value['price'];?>
</div>
                            <div class="uc-plan__sub"><?php echo t("一次性开通 · 永久有效");?>
</div>
                            <div class="uc-plan__feats">
                                <div class="uc-plan__feat <?php if ($_smarty_tpl->tpl_vars['le']->value['substation'] != 1) {?>off<?php }?>"><span class="material-icons-outlined"><?php if ($_smarty_tpl->tpl_vars['le']->value['substation'] == 1) {?>check_circle<?php } else { ?>cancel<?php }?></span><?php echo t("分站功能");?>
</div>
                                <div class="uc-plan__feat"><span class="material-icons-outlined">check_circle</span><?php echo t("分站返佣");?>
</div>
                                <div class="uc-plan__feat <?php if ($_smarty_tpl->tpl_vars['le']->value['top_domain'] != 1) {?>off<?php }?>"><span class="material-icons-outlined"><?php if ($_smarty_tpl->tpl_vars['le']->value['top_domain'] == 1) {?>check_circle<?php } else { ?>cancel<?php }?></span><?php echo t("独立域名");?>
</div>
                                <div class="uc-plan__feat <?php if ($_smarty_tpl->tpl_vars['le']->value['supplier'] != 1) {?>off<?php }?>"><span class="material-icons-outlined"><?php if ($_smarty_tpl->tpl_vars['le']->value['supplier'] == 1) {?>check_circle<?php } else { ?>cancel<?php }?></span><?php echo t("供货权限");?>
</div>
                                <?php if ($_smarty_tpl->tpl_vars['config']->value['business_fee_hidden'] != 1) {?><div class="uc-plan__feat uc-plan__feat--fee"><span><?php echo t("供货手续费");?>
</span><b><?php if ($_smarty_tpl->tpl_vars['le']->value['supplier'] == 1) {
echo $_smarty_tpl->tpl_vars['le']->value['cost']*100;?>
%<?php } else { ?>—<?php }?></b></div><?php }?>
                            </div>
                        </a>
                        <?php
$_smarty_tpl->tpl_vars['le'] = $__foreach_le_0_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    </div>

                    <div class="uc-benefits">
                        <div class="uc-benefit"><span class="material-icons-outlined">hub</span><div><b><?php echo t("分站返佣");?>
</b><?php echo t("开通分站后，您在分站售出的主站商品，将按差价返还佣金（实际成交金额 − 您的拿货价 = 您的佣金）。");?>
</div></div>
                        <div class="uc-benefit"><span class="material-icons-outlined">language</span><div><b><?php echo t("独立域名");?>
</b><?php echo t("开通分站后，您可绑定自己的顶级域名，无需使用系统默认分配的子域名。");?>
</div></div>
                        <div class="uc-benefit"><span class="material-icons-outlined">inventory_2</span><div><b><?php echo t("供货权限");?>
</b><?php echo t("您可自建商品分类并上架商品进行销售，主站也将协助推广与售卖。");?>
</div></div>
                        <?php if ($_smarty_tpl->tpl_vars['config']->value['business_fee_hidden'] != 1) {?><div class="uc-benefit"><span class="material-icons-outlined">receipt_long</span><div><b><?php echo t("供货手续费");?>
</b><?php echo t("针对您自主上架的商品，每笔成功交易将收取一定比例的手续费。");?>
</div></div><?php }?>
                    </div>

                    <div class="uc-plan-actions">
                        <button type="button" class="uc-cta payButton"><span class="material-icons-outlined"><?php if (!$_smarty_tpl->tpl_vars['business']->value) {?>rocket_launch<?php } else { ?>workspace_premium<?php }?></span><?php if (!$_smarty_tpl->tpl_vars['business']->value) {
echo t("立即开通");
}
if ($_smarty_tpl->tpl_vars['purchase']->value == 1) {
echo t("立即升级");
}?></button>
                        <?php if ($_smarty_tpl->tpl_vars['purchase']->value == 1) {?><a href="/user/business/index" class="uc-cta uc-cta--ghost"><span class="material-icons-outlined">arrow_back</span><?php echo t("返回店铺");?>
</a><?php }?>
                    </div>
                </form>
            </div>
        </div>
    <?php } else { ?>
        <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['substation'] == 1) {?>
            <div class="uc-card uc-mstatus">
                <div class="uc-mstatus__id">
                    <span class="uc-mstatus__crown"><img src="<?php echo $_smarty_tpl->tpl_vars['user']->value['businessLevel']['icon'];?>
" alt=""></span>
                    <div class="uc-mstatus__meta">
                        <div class="uc-mstatus__label"><?php echo t("当前商户等级");?>
</div>
                        <div class="uc-mstatus__name"><?php echo lang($_smarty_tpl->tpl_vars['user']->value['businessLevel']['name']);?>
</div>
                    </div>
                </div>
                <div class="uc-mstatus__feats">
                    <div class="uc-mstatus__feat <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['top_domain'] == 1) {?>ok<?php } else { ?>no<?php }?>">
                        <span class="material-icons-outlined"><?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['top_domain'] == 1) {?>check_circle<?php } else { ?>cancel<?php }?></span><?php echo t("独立域名");?>

                    </div>
                    <div class="uc-mstatus__feat <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['supplier'] == 1) {?>ok<?php } else { ?>no<?php }?>">
                        <span class="material-icons-outlined"><?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['supplier'] == 1) {?>check_circle<?php } else { ?>cancel<?php }?></span><?php echo t("供货权限");?>

                    </div>
                    <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['supplier'] == 1 && $_smarty_tpl->tpl_vars['config']->value['business_fee_hidden'] != 1) {?>
                    <div class="uc-mstatus__feat fee">
                        <span class="material-icons-outlined">receipt_long</span><?php echo t("供货手续费");?>
<b><?php echo $_smarty_tpl->tpl_vars['user']->value['businessLevel']['cost']*100;?>
%</b>
                    </div>
                    <?php }?>
                </div>
                <?php if (count($_smarty_tpl->tpl_vars['level']->value) > 0) {?>
                <a class="uc-mstatus__up" href="/user/business/index?purchase=1">
                    <span class="material-icons-outlined">rocket_launch</span><?php echo t("我要升级");?>

                </a>
                <?php }?>
            </div>

            <form class="layui-form form-data">
                <div class="uc-card">
                    <div class="uc-tabs">
                        <button type="button" class="uc-tab active" data-tab="info"><span class="material-icons-outlined">storefront</span><?php echo t("店铺信息");?>
</button>
                        <button type="button" class="uc-tab" data-tab="commodity"><span class="material-icons-outlined">inventory_2</span><?php echo t("商品设置");?>
</button>
                        <button type="button" class="uc-tab" data-tab="domain"><span class="material-icons-outlined">language</span><?php echo t("域名绑定");?>
</button>
                    </div>
                    <div class="uc-card__body">

                        <div class="uc-tabpanel active" data-panel="info">
                            <div>
                                <div class="form-header"><?php echo t("店铺名称");?>
</div>
                                <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['business']->value['shop_name'];?>
" name="shop_name" required autocomplete="off" placeholder="<?php echo t('请输入店铺名称');?>
" class="layui-input"></div>
                            </div>
                            <div>
                                <div class="form-header"><?php echo t("网站标题");?>
</div>
                                <div class="form-body"><input type="text" value="<?php echo lang($_smarty_tpl->tpl_vars['business']->value['title']);?>
" name="title" required autocomplete="off" placeholder="<?php echo t('用于显示浏览器标题');?>
" class="layui-input"></div>
                            </div>
                            <div>
                                <div class="form-header"><?php echo t("店铺公告");?>
</div>
                                <div class="form-body">
                                    <div class="notice-editor"></div>
                                </div>
                            </div>
                            <div>
                                <div class="uc-domain-row">
                                    <div style="flex:1 1 auto; min-width:0;">
                                        <div class="form-header"><?php echo t("客服链接");?>
</div>
                                        <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['business']->value['service_url'];?>
" name="service_url" autocomplete="off" inputmode="url" placeholder="<?php echo t('https:// 网址或 @Telegram 用户名');?>
" class="layui-input"></div>
                                    </div>
                                    <div style="flex:0 0 170px;">
                                        <div class="form-header"><?php echo t("客服 QQ");?>
</div>
                                        <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['business']->value['service_qq'];?>
" name="service_qq" autocomplete="off" inputmode="numeric" placeholder="<?php echo t('选填');?>
" class="layui-input"></div>
                                    </div>
                                </div>
                                <div class="uc-domain-hint"><?php echo t("显示在店铺顶栏的「联系客服」；两项都不填时显示主站的客服");?>
</div>
                            </div>
                            <div>
                                <div class="form-header"><?php echo t("显示主站商品 [全局]");?>
</div>
                                <div class="form-body">
                                    <label style="display:inline-flex;align-items:center;cursor:pointer;">
                                        <input type="checkbox" name="master_display" lay-ignore value="1" <?php if ($_smarty_tpl->tpl_vars['business']->value['master_display'] == 1) {?>checked<?php }?>>
                                        <span class="uc-hint" style="margin-left:9px;"><?php echo t("开启后，在你的店铺同时展示主站的商品");?>
</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="uc-tabpanel" data-panel="commodity">
                            <div>
                                <div class="form-header"><?php echo t("主站分类");?>

                                    <span class="a-badge a-badge-success category-show" data-state="1" style="cursor:pointer;"><?php echo t("全部显示");?>
</span>
                                    <span class="a-badge a-badge-danger category-show" data-state="0" style="cursor:pointer;"><?php echo t("全部隐藏");?>
</span>
                                </div>
                                <div class="form-body"><table id="master_category" lay-filter="master_category"></table></div>
                            </div>
                            <div>
                                <div class="form-header"><?php echo t("主站商品");?>
 <a id="commodity"></a>
                                    <span class="a-badge a-badge-success commodity-show" data-state="1" style="cursor:pointer;"><?php echo t("全部显示");?>
</span>
                                    <span class="a-badge a-badge-danger commodity-show" data-state="0" style="cursor:pointer;"><?php echo t("全部隐藏");?>
</span>
                                    <span class="a-badge a-badge-primary commodity-premium" style="cursor:pointer;"><?php echo t("加价");?>
</span>
                                </div>
                                <div class="form-body"><table id="master_commodity" lay-filter="master_commodity"></table></div>
                            </div>
                        </div>

                        <div class="uc-tabpanel" data-panel="domain">
                            <div class="uc-domain-row">
                                <div style="flex:1 1 auto; min-width:0;">
                                    <div class="form-header"><?php echo t("子域名前缀");?>
</div>
                                    <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['business']->value['subdomain'];?>
" name="subdomain" autocomplete="off" placeholder="myshop" class="layui-input" <?php if ($_smarty_tpl->tpl_vars['business']->value['subdomain']) {?> disabled <?php }?>></div>
                                </div>
                                <div style="flex:0 0 170px;">
                                    <div class="form-header"><?php echo t("后缀域名");?>
</div>
                                    <div class="form-body"><select name="suffix" lay-ignore <?php if ($_smarty_tpl->tpl_vars['business']->value['subdomain']) {?> disabled <?php }?>><?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['domain']->value, 'd');
$_smarty_tpl->tpl_vars['d']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['d']->value) {
$_smarty_tpl->tpl_vars['d']->do_else = false;
?><option value="<?php echo $_smarty_tpl->tpl_vars['d']->value;?>
">.<?php echo $_smarty_tpl->tpl_vars['d']->value;?>
</option><?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?></select></div>
                                </div>
                            </div>
                            <div class="uc-domain-hint"><?php echo t("绑定后可通过");?>
 <b><?php echo t("前缀 . 后缀");?>
</b> <?php echo t("访问你的店铺");
if ($_smarty_tpl->tpl_vars['business']->value['subdomain']) {?> <span class="uc-tag uc-tag--ok"><?php echo t("已绑定");?>
</span><a class="unbind-subdomain uc-unbind"><?php echo t("解绑");?>
</a><?php }?></div>

                            <?php if ($_smarty_tpl->tpl_vars['user']->value['businessLevel']['top_domain'] == 1) {?>
                            <div style="max-width:520px; margin-top:22px;">
                                <div class="form-header"><?php echo t("独立域名");?>
</div>
                                <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['business']->value['topdomain'];?>
" name="topdomain" autocomplete="off" placeholder="shop.yourdomain.com" class="layui-input" <?php if ($_smarty_tpl->tpl_vars['business']->value['topdomain']) {?> disabled <?php }?>></div>
                            </div>
                            <div class="uc-domain-hint"><?php echo t("请将该域名 CNAME 解析到");?>
 <span class="uc-cname clipboard" data-text="<?php echo $_smarty_tpl->tpl_vars['config']->value['cname'];?>
"><code><?php echo $_smarty_tpl->tpl_vars['config']->value['cname'];?>
</code><span class="material-icons-outlined">content_copy</span></span><?php if ($_smarty_tpl->tpl_vars['business']->value['topdomain']) {?> <?php if (gethostbyname($_smarty_tpl->tpl_vars['config']->value['cname']) == gethostbyname($_smarty_tpl->tpl_vars['business']->value['topdomain'])) {?><span class="uc-tag uc-tag--ok"><?php echo t("解析正常");?>
</span><?php } else { ?><span class="uc-tag uc-tag--warn"><?php echo t("未检测到解析");?>
</span><?php }?><a class="unbind-topdomain uc-unbind"><?php echo t("解绑");?>
</a><?php }?></div>
                            <?php }?>
                        </div>

                        <div class="uc-save-row">
                            <button type="button" class="uc-cta save-config"><span class="material-icons-outlined">save</span><?php echo t("保存设置");?>
</button>
                        </div>
                    </div>
                </div>
            </form>
        <?php } else { ?>
            <div class="uc-card">
                <div class="uc-card__body">
                    <blockquote class="elem-quote" style="margin-bottom:0;"><?php echo t("您当前商户等级暂不支持店铺功能，");?>
<a href="/user/business/index?purchase=1" style="color:var(--md-primary);font-weight:700;"><?php echo t("立即升级");?>
</a></blockquote>
                </div>
            </div>
        <?php }?>
    <?php }?>
</div>

<?php echo ready("/assets/user/controller/business/business.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
