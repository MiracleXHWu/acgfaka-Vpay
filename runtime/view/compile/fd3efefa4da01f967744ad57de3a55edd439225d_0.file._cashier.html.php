<?php
/* Smarty version 3.1.46, created on 2026-11-14 22:07:47
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Pay/Epay/View/_cashier.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af86b33bf0ef4_27905756',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fd3efefa4da01f967744ad57de3a55edd439225d' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Pay/Epay/View/_cashier.html',
      1 => 1794499250,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af86b33bf0ef4_27905756 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no">
    <title><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['name']->value, ENT_QUOTES, 'UTF-8', false);?>
付款</title>
    <link rel="stylesheet" href="/app/Pay/Epay/View/Assets/cashier.css?v=1.1.1">
    <?php echo '<script'; ?>
 src="/assets/static/jquery.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="/assets/static/jquery.qrcode.min.js"><?php echo '</script'; ?>
>
</head>
<?php if ($_smarty_tpl->tpl_vars['order']->value['gateway_amount'] !== null && $_smarty_tpl->tpl_vars['order']->value['gateway_amount'] !== '') {
$_smarty_tpl->_assignInScope('payAmount', $_smarty_tpl->tpl_vars['order']->value['gateway_amount']);
} else {
$_smarty_tpl->_assignInScope('payAmount', $_smarty_tpl->tpl_vars['order']->value['amount']);
}
$_smarty_tpl->_assignInScope('baseAmount', $_smarty_tpl->tpl_vars['payAmount']->value);
if ((($tmp = @$_smarty_tpl->tpl_vars['option']->value['payAmount'])===null||$tmp==='' ? '' : $tmp) !== '') {
$_smarty_tpl->_assignInScope('payAmount', $_smarty_tpl->tpl_vars['option']->value['payAmount']);
}
$_smarty_tpl->_assignInScope('expireAt', (($tmp = @$_smarty_tpl->tpl_vars['option']->value['expireAt'])===null||$tmp==='' ? 0 : $tmp));
$_smarty_tpl->_assignInScope('returnUrl', (($tmp = @$_smarty_tpl->tpl_vars['option']->value['returnUrl'])===null||$tmp==='' ? '/' : $tmp));?>
<body data-state="<?php if ($_smarty_tpl->tpl_vars['order']->value['status'] == 1) {?>paid<?php } else { ?>pending<?php }?>" style="--ac:<?php echo $_smarty_tpl->tpl_vars['accent']->value;?>
;--deep:<?php echo $_smarty_tpl->tpl_vars['deep']->value;?>
;--soft:<?php echo $_smarty_tpl->tpl_vars['soft']->value;?>
;">
<div class="bg"></div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="lg-alipay" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="32" fill="#1677FF"/>
            <text x="32" y="43.5" text-anchor="middle" font-size="31" font-weight="700" fill="#fff" font-family="PingFang SC, Microsoft YaHei, Noto Sans CJK SC, sans-serif">支</text>
        </symbol>
        <symbol id="lg-wxpay" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="32" fill="#07C160"/>
            <path fill="#fff" d="M26.5 15C17.9 15 11 20.8 11 28c0 4 2.2 7.6 5.6 10l-1.4 4.6 5.3-2.8c1.9.6 3.9.9 6 .9h.9c-.3-1-.4-2-.4-3 0-7.1 6.8-12.9 15.2-12.9h.8C41.9 18.9 34.9 15 26.5 15z"/>
            <circle cx="21.5" cy="25.5" r="2.2" fill="#07C160"/>
            <circle cx="31.5" cy="25.5" r="2.2" fill="#07C160"/>
            <path fill="#fff" d="M53 37.6c0-5.9-5.9-10.7-13.1-10.7s-13.1 4.8-13.1 10.7 5.9 10.7 13.1 10.7c1.6 0 3.1-.2 4.5-.7l4.3 2.3-1.1-3.8c3.3-1.9 5.4-5 5.4-8.5z"/>
            <circle cx="35.3" cy="35.6" r="1.9" fill="#07C160"/>
            <circle cx="44.3" cy="35.6" r="1.9" fill="#07C160"/>
        </symbol>
        <symbol id="lg-qqpay" viewBox="0 0 64 64">
            <circle cx="32" cy="32" r="32" fill="#12B7F5"/>
            <ellipse cx="32" cy="35" rx="13" ry="17" fill="#1a1a1a"/>
            <ellipse cx="32" cy="40" rx="9" ry="11" fill="#fff"/>
            <rect x="20.5" y="31" width="23" height="4.2" rx="2.1" fill="#E5302C"/>
            <circle cx="27.8" cy="24" r="2.7" fill="#fff"/>
            <circle cx="36.2" cy="24" r="2.7" fill="#fff"/>
            <circle cx="28.4" cy="24.4" r="1.2" fill="#1a1a1a"/>
            <circle cx="35.6" cy="24.4" r="1.2" fill="#1a1a1a"/>
            <ellipse cx="32" cy="28.6" rx="3.3" ry="1.8" fill="#F5A623"/>
            <ellipse cx="26.8" cy="52" rx="4.2" ry="1.8" fill="#F5A623"/>
            <ellipse cx="37.2" cy="52" rx="4.2" ry="1.8" fill="#F5A623"/>
        </symbol>
        <symbol id="ic-copy" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M8 8V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2M4 10a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/>
        </symbol>
        <symbol id="ic-check" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.5 5 5 10-11"/>
        </symbol>
        <symbol id="ic-info" viewBox="0 0 24 24">
            <path fill="currentColor" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2zm0-8h-2V7h2z"/>
        </symbol>
        <symbol id="ic-down" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m5 9 7 7 7-7"/>
        </symbol>
        <symbol id="ic-open" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6M20 4l-9 9M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4"/>
        </symbol>
    </defs>
</svg>

<div class="wrap" id="app"
     data-trade="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['order']->value['trade_no'], ENT_QUOTES, 'UTF-8', false);?>
"
     data-qr="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['order']->value['pay_url'], ENT_QUOTES, 'UTF-8', false);?>
"
     data-return="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['returnUrl']->value, ENT_QUOTES, 'UTF-8', false);?>
"
     data-channel="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['code']->value, ENT_QUOTES, 'UTF-8', false);?>
"
     data-expire="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['expireAt']->value, ENT_QUOTES, 'UTF-8', false);?>
"
     data-now="<?php echo time();?>
"
     data-state="<?php if ($_smarty_tpl->tpl_vars['order']->value['status'] == 1) {?>paid<?php } else { ?>pending<?php }?>">

    <div class="card">
        <div class="head">
            <div class="brand">
                <svg class="logo" aria-hidden="true"><use href="#lg-<?php echo $_smarty_tpl->tpl_vars['code']->value;?>
" xlink:href="#lg-<?php echo $_smarty_tpl->tpl_vars['code']->value;?>
"></use></svg>
                <div>
                    <div class="name"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['name']->value, ENT_QUOTES, 'UTF-8', false);?>
</div>
                    <span class="way"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['way']->value, ENT_QUOTES, 'UTF-8', false);?>
</span>
                </div>
            </div>
            <div class="state"><span class="dot"></span>等待付款</div>
        </div>

        <div class="amount">
            <div class="lbl">支付金额
                <?php if ($_smarty_tpl->tpl_vars['expireAt']->value > 0) {?><span class="timer" id="payTimer" role="timer" aria-live="off">剩余 <b id="payTimerText">--:--</b></span><?php }?>
            </div>
            <div class="amt-row">
                <span class="cur">¥</span>
                <b><?php echo sprintf("%.2f",$_smarty_tpl->tpl_vars['payAmount']->value);?>
</b>
            </div>
            <?php if (!\App\Util\Currency::isBypass()) {?>
            <div class="fiat">订单金额 <?php echo htmlspecialchars(\App\Util\Currency::format($_smarty_tpl->tpl_vars['order']->value['amount']), ENT_QUOTES, 'UTF-8', false);?>
</div>
            <?php }?>
            <?php if (sprintf("%.2f",$_smarty_tpl->tpl_vars['payAmount']->value) != sprintf("%.2f",$_smarty_tpl->tpl_vars['baseAmount']->value)) {?>
            <div class="adjust">请按上方金额付款，已含支付网关的手续费或随机尾数（下单金额 ¥<?php echo sprintf("%.2f",$_smarty_tpl->tpl_vars['baseAmount']->value);?>
）</div>
            <?php }?>
        </div>

        <div class="qrzone">
            <div class="qr">
                <div id="qrcode" data-alt="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['name']->value, ENT_QUOTES, 'UTF-8', false);?>
付款二维码"></div>
                <div class="chip"><svg aria-hidden="true"><use href="#lg-<?php echo $_smarty_tpl->tpl_vars['code']->value;?>
" xlink:href="#lg-<?php echo $_smarty_tpl->tpl_vars['code']->value;?>
"></use></svg></div>
            </div>
            <div class="scan-hint" id="scanHint" data-inapp="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['inapp']->value, ENT_QUOTES, 'UTF-8', false);?>
" data-mobile="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['mobile']->value, ENT_QUOTES, 'UTF-8', false);?>
"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['scan']->value, ENT_QUOTES, 'UTF-8', false);?>
</div>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['appBtn']->value) {?>
        <div class="app-open">
            <a class="btn btn-primary" id="openApp" href="#" rel="noopener">
                <svg aria-hidden="true"><use href="#ic-open" xlink:href="#ic-open"></use></svg><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['appBtn']->value, ENT_QUOTES, 'UTF-8', false);?>

            </a>
        </div>
        <?php }?>

        <div class="tipline">
            <svg aria-hidden="true"><use href="#ic-info" xlink:href="#ic-info"></use></svg>
            <div><?php if ((($tmp = @$_smarty_tpl->tpl_vars['option']->value['notice'])===null||$tmp==='' ? '' : $tmp)) {
echo nl2br(htmlspecialchars($_smarty_tpl->tpl_vars['option']->value['notice'], ENT_QUOTES, 'UTF-8', false));
} else { ?>付款完成前请不要关闭本页，支付成功后会自动跳转。<?php }?></div>
        </div>

        <div class="foot">
            <div class="listen">
                <span class="dot"></span>
                <span>付款后本页会自动确认，无需手动刷新</span>
            </div>

            <details class="detail">
                <summary>订单详情
                    <svg aria-hidden="true"><use href="#ic-down" xlink:href="#ic-down"></use></svg>
                </summary>
                <div class="rows">
                    <div class="row"><s>订单号</s>
                        <span class="val"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['order']->value['trade_no'], ENT_QUOTES, 'UTF-8', false);?>

                            <button class="cbtn" id="copyTrade" type="button" data-done="订单号已复制"><svg aria-hidden="true"><use href="#ic-copy" xlink:href="#ic-copy"></use></svg>复制</button>
                        </span>
                    </div>
                    <div class="row"><s>支付方式</s><span><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['name']->value, ENT_QUOTES, 'UTF-8', false);?>
</span></div>
                    <div class="row"><s>支付金额</s><span>¥ <?php echo sprintf("%.2f",$_smarty_tpl->tpl_vars['payAmount']->value);?>
</span></div>
                    <?php if (!\App\Util\Currency::isBypass()) {?>
                    <div class="row"><s>订单金额</s><span><?php echo htmlspecialchars(\App\Util\Currency::format($_smarty_tpl->tpl_vars['order']->value['amount']), ENT_QUOTES, 'UTF-8', false);?>
</span></div>
                    <?php }?>
                    <div class="row"><s>创建时间</s><span><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['order']->value['create_time'], ENT_QUOTES, 'UTF-8', false);?>
</span></div>
                </div>
            </details>
        </div>

        <div class="overlay paid">
            <svg class="mark" viewBox="0 0 92 92" aria-hidden="true">
                <circle class="ok-bg" cx="46" cy="46" r="46"></circle>
                <circle class="ok-ring" cx="46" cy="46" r="42"></circle>
                <path class="tick" d="M30 47.5 41.5 59 63 35"></path>
            </svg>
            <h2>支付成功</h2>
            <div class="paid-amt">¥ <?php echo sprintf("%.2f",$_smarty_tpl->tpl_vars['payAmount']->value);?>
</div>
            <p id="paidText" data-leaving="正在返回商户…">订单已完成付款</p>
            <a class="btn ok" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['returnUrl']->value, ENT_QUOTES, 'UTF-8', false);?>
">返回商户</a>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['expireAt']->value > 0) {?>
        <div class="overlay expired" role="alert">
            <svg class="mark" viewBox="0 0 92 92" aria-hidden="true">
                <circle class="ex-bg" cx="46" cy="46" r="46"></circle>
                <circle class="ex-ring" cx="46" cy="46" r="27"></circle>
                <path class="ex-hand" d="M46 31v16l10 6"></path>
            </svg>
            <h2>付款已超时</h2>
            <p>这笔订单的付款时间已过，请返回重新下单。<br>如果你刚刚已经付款，本页仍会自动确认，请稍候。</p>
            <a class="btn btn-primary" href="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['returnUrl']->value, ENT_QUOTES, 'UTF-8', false);?>
">返回商户</a>
        </div>
        <?php }?>
    </div>
</div>

<div class="toast" id="toast"><svg aria-hidden="true"><use href="#ic-check" xlink:href="#ic-check"></use></svg><span id="toastText"></span></div>

<?php echo '<script'; ?>
 src="/app/Pay/Epay/View/Assets/cashier.js?v=1.1.1"><?php echo '</script'; ?>
>
</body>
</html>
<?php }
}
