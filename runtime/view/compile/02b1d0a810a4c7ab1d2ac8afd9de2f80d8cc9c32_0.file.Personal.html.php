<?php
/* Smarty version 3.1.46, created on 2026-11-27 23:08:39
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Personal.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6b099cf74ab3e4_44857521',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '02b1d0a810a4c7ab1d2ac8afd9de2f80d8cc9c32' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/User/Theme/Cartoon/User/Personal.html',
      1 => 1793173112,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:../Common/Header.html' => 1,
    'file:../Common/SecurityNav.html' => 1,
    'file:../Common/Footer.html' => 1,
  ),
),false)) {
function content_6b099cf74ab3e4_44857521 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Common/Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div class="uc-main">
    <div class="uc-card">
        <div class="uc-card__body">
            <?php $_smarty_tpl->_subTemplateRender("file:../Common/SecurityNav.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

            <div class="uc-tabpanel" data-panel="profile">
            <form class="layui-form form-data">
                <div class="form-block">
                    <div>
                        <div class="form-header"><?php echo t("头像");?>
</div>
                        <div class="form-body">
                            <input type="file" class="avatar-input" style="display:none;">
                            <input type="text" name="avatar" style="display:none;" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['avatar'];?>
">
                            <img class="avatar-img uc-avatar-edit" data-acg-proxy=".avatar-input" src="<?php echo $_smarty_tpl->tpl_vars['user']->value['avatar'];?>
" alt="<?php echo t('点击修改');?>
">
                        </div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("QQ 号");?>
</div>
                        <div class="form-body"><input type="number" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['qq'];?>
" name="qq" autocomplete="off" placeholder="<?php echo t('请输入 QQ 号');?>
" class="layui-input"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("真实姓名（提现）");?>
</div>
                        <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['nicename'];?>
" name="nicename" autocomplete="off" placeholder="<?php echo t('请输入您的真实姓名');?>
" class="layui-input"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("自动结算方式");?>
</div>
                        <div class="form-body">
                            <select name="settlement" lay-ignore>
                                <option value="0" <?php if ($_smarty_tpl->tpl_vars['user']->value['settlement'] == 0) {?> selected <?php }?>><?php echo t("支付宝");?>
</option>
                                <option value="1" <?php if ($_smarty_tpl->tpl_vars['user']->value['settlement'] == 1) {?> selected <?php }?>><?php echo t("微信");?>
</option>
                                <option value="3" <?php if ($_smarty_tpl->tpl_vars['user']->value['settlement'] == 3) {?> selected <?php }?>>USDT (TRC20)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("支付宝账号（提现）");?>
</div>
                        <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['alipay'];?>
" name="alipay" autocomplete="off" placeholder="<?php echo t('兑现使用的支付宝账号');?>
" class="layui-input"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("钱包地址（TRC20）");?>
</div>
                        <div class="form-body"><input type="text" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['wallet_address'];?>
" name="wallet_address" autocomplete="off" placeholder="<?php echo t('兑现使用的钱包地址');?>
" class="layui-input"></div>
                    </div>
                    <div>
                        <div class="form-header"><?php echo t("微信收款二维码（提现）");?>
</div>
                        <div class="form-body">
                            <input type="file" class="wechat-input" style="display:none;">
                            <input type="text" name="wechat" style="display:none;" value="">
                            <?php if ($_smarty_tpl->tpl_vars['user']->value['wechat'] == '') {?>
                            <i class="layui-icon wx_qrcode_temp" data-acg-proxy=".wechat-input">&#xe681;</i>
                            <?php } else { ?>
                            <div class="wx_qrcode" data-acg-proxy=".wechat-input"></div>
                            <?php }?>
                        </div>
                    </div>

                    <!--start::HOOK-->
                    <?php echo hook(\App\Consts\Hook::USER_VIEW_PERSONAL_FORM);?>

                    <!--end::HOOK-->

                    <div style="margin-top:24px;">
                        <button type="button" class="uc-cta save-data"><span class="material-icons-outlined">save</span><?php echo t("保存修改");?>
</button>
                    </div>
                </div>
            </form>
            </div>

            <div class="uc-tabpanel active" data-panel="security">
                <div class="uc-info">
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("登录 IP 地址");?>
</div>
                        <div class="uc-info__v"><span class="uc-ip"><?php echo $_smarty_tpl->tpl_vars['user']->value['login_ip'];?>
</span></div>
                    </div>
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("登录时间");?>
</div>
                        <div class="uc-info__v"><?php echo $_smarty_tpl->tpl_vars['user']->value['login_time'];?>
</div>
                    </div>
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("上次登录 IP");?>
</div>
                        <div class="uc-info__v">
                            <?php if ($_smarty_tpl->tpl_vars['user']->value['last_login_ip']) {?><span class="uc-ip"><?php echo $_smarty_tpl->tpl_vars['user']->value['last_login_ip'];?>
</span><?php if ($_smarty_tpl->tpl_vars['user']->value['login_ip'] != $_smarty_tpl->tpl_vars['user']->value['last_login_ip']) {?> <span class="uc-warn"><?php echo t("（异地登录）");?>
</span><?php }
} else { ?>-<?php }?>
                        </div>
                    </div>
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("上次登录时间");?>
</div>
                        <div class="uc-info__v"><?php if ($_smarty_tpl->tpl_vars['user']->value['last_login_time']) {
echo $_smarty_tpl->tpl_vars['user']->value['last_login_time'];
} else { ?>-<?php }?></div>
                    </div>
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("商户 ID");?>
</div>
                        <div class="uc-info__v"><span class="uc-chip"><?php echo $_smarty_tpl->tpl_vars['user']->value['id'];?>
</span></div>
                    </div>
                    <div class="uc-info__row">
                        <div class="uc-info__k"><?php echo t("商户密钥");?>
</div>
                        <div class="uc-info__v">
                            <span class="uc-chip app-key"><?php echo $_smarty_tpl->tpl_vars['user']->value['app_key'];?>
</span>
                            <span class="uc-minibtn uc-minibtn--reset reset-key"><span class="material-icons-outlined">refresh</span><?php echo t("重置");?>
</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo ready("/assets/user/controller/security/personal.js",array("_user_wechat"=>$_smarty_tpl->tpl_vars['user']->value['wechat']));?>

<?php $_smarty_tpl->_subTemplateRender("file:../Common/Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
