<?php
/* Smarty version 3.1.46, created on 2026-11-22 15:33:54
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Plugin/KFFS/View/Widget.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6b029ae2687db7_30202431',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f8407d2f3d32bc500add77c5443214351c8b9093' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/Plugin/KFFS/View/Widget.html',
      1 => 1787799366,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b029ae2687db7_30202431 (Smarty_Internal_Template $_smarty_tpl) {
?><style>
#kffs-widget{--kffs-accent:<?php echo $_smarty_tpl->tpl_vars['kffsAccent']->value;?>
;--kffs-width:<?php echo $_smarty_tpl->tpl_vars['kffsIconWidth']->value;?>
px;--kffs-height:<?php echo $_smarty_tpl->tpl_vars['kffsIconHeight']->value;?>
px;--kffs-panel-width:<?php echo $_smarty_tpl->tpl_vars['kffsPanelWidth']->value;?>
px;--kffs-panel-height:<?php echo $_smarty_tpl->tpl_vars['kffsPanelHeight']->value;?>
;--kffs-x:<?php echo $_smarty_tpl->tpl_vars['kffsOffsetX']->value;?>
px;--kffs-gap:<?php echo $_smarty_tpl->tpl_vars['kffsOffsetY']->value;?>
px;position:fixed;right:var(--kffs-x);bottom:calc(var(--kffs-bottom-nav-height,0px) + var(--kffs-gap));z-index:2147483000;font-family:inherit;display:flex;flex-direction:column;align-items:flex-end}
#kffs-widget.kffs-left{right:auto;left:var(--kffs-x);align-items:flex-start}
#kffs-toggle{width:var(--kffs-width);height:var(--kffs-height);border:0;border-radius:50%;padding:0;background:var(--kffs-accent);box-shadow:0 8px 24px rgba(15,23,42,.24);cursor:pointer;display:flex;align-items:center;justify-content:center;overflow:hidden}
#kffs-toggle img{display:block;width:100%;height:100%;object-fit:cover}
#kffs-panel{display:none;width:min(var(--kffs-panel-width),calc(100vw - 32px));height:var(--kffs-panel-height);max-height:calc(100vh - var(--kffs-bottom-nav-height,0px) - var(--kffs-gap) - 24px);overflow:auto;align-self:inherit;margin-bottom:12px;padding:18px;background:#fff;color:#172033;border:1px solid rgba(148,163,184,.28);border-radius:14px;box-shadow:0 16px 42px rgba(15,23,42,.2)}
#kffs-panel.kffs-open{display:block}
.kffs-head{margin-bottom:14px}.kffs-title{font-size:18px;font-weight:700}.kffs-subtitle{margin-top:4px;color:#64748b;font-size:12px}
.kffs-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-top:1px solid #eef2f7}.kffs-item-icon{width:34px;height:34px;border-radius:9px;background:rgba(37,99,235,.12);display:flex;align-items:center;justify-content:center;overflow:hidden;flex:none}.kffs-item-icon img{width:100%;height:100%;object-fit:cover}
.kffs-item-main{min-width:0;flex:1}.kffs-name{font-size:14px;font-weight:600;overflow-wrap:anywhere}
.kffs-button{border:0;border-radius:7px;padding:8px 10px;background:var(--kffs-accent);color:#fff;font-size:12px;white-space:nowrap;cursor:pointer}
@media(prefers-color-scheme:dark){#kffs-panel{background:#172033;color:#f8fafc;border-color:#334155}.kffs-subtitle{color:#94a3b8}.kffs-item{border-color:#334155}}
@media(max-width:480px){#kffs-widget{right:14px;bottom:calc(var(--kffs-bottom-nav-height,0px) + var(--kffs-gap))}#kffs-widget.kffs-left{right:auto;left:14px}#kffs-panel{padding:15px;width:min(350px,calc(100vw - 28px))}}
</style>
<div id="kffs-widget" class="kffs-<?php echo $_smarty_tpl->tpl_vars['kffsPosition']->value;?>
">
    <div id="kffs-panel" role="dialog" aria-label="<?php echo $_smarty_tpl->tpl_vars['kffsTitle']->value;?>
">
        <div class="kffs-head"><div class="kffs-title"><?php echo $_smarty_tpl->tpl_vars['kffsTitle']->value;?>
</div><div class="kffs-subtitle"><?php echo $_smarty_tpl->tpl_vars['kffsSubtitle']->value;?>
</div></div>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['kffsContacts']->value, 'contact');
$_smarty_tpl->tpl_vars['contact']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['contact']->value) {
$_smarty_tpl->tpl_vars['contact']->do_else = false;
?>
        <div class="kffs-item">
            <div class="kffs-item-icon"><img src="<?php echo $_smarty_tpl->tpl_vars['contact']->value['iconImage'];?>
" alt=""></div>
            <div class="kffs-item-main"><div class="kffs-name"><?php echo $_smarty_tpl->tpl_vars['contact']->value['name'];?>
</div></div>
            <button class="kffs-button" type="button" data-action="<?php echo $_smarty_tpl->tpl_vars['contact']->value['action'];?>
" data-target="<?php echo $_smarty_tpl->tpl_vars['contact']->value['target'];?>
"><?php echo $_smarty_tpl->tpl_vars['contact']->value['button'];?>
</button>
        </div>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    </div>
    <button id="kffs-toggle" type="button" aria-expanded="false" aria-controls="kffs-panel" title="<?php echo $_smarty_tpl->tpl_vars['kffsTitle']->value;?>
">
        <img src="<?php echo $_smarty_tpl->tpl_vars['kffsIconImage']->value;?>
" alt="">
    </button>
</div>
<?php echo '<script'; ?>
>
(function(){
    var root=document.getElementById('kffs-widget');
    if(!root){return;}
    function detectBottomNavigation(){
        var selectors=['.bottom-nav','.bottom-navigation','.tabbar','.mobile-nav','[class*="bottom-nav"]','[class*="tab-bar"]','[class*="bottom-navigation"]'];
        var height=0;
        selectors.forEach(function(selector){
            document.querySelectorAll(selector).forEach(function(node){
                var style=window.getComputedStyle(node),rect=node.getBoundingClientRect();
                if(style.display==='none'||style.visibility==='hidden'||rect.width<1||rect.height<1){return;}
                if(rect.bottom>=window.innerHeight-8&&(style.position==='fixed'||style.position==='sticky'||rect.height>40)){
                    height=Math.max(height,Math.ceil(rect.height));
                }
            });
        });
        root.style.setProperty('--kffs-bottom-nav-height',height+'px');
    }
    detectBottomNavigation();
    window.addEventListener('resize',detectBottomNavigation,{passive:true});
    window.addEventListener('orientationchange',detectBottomNavigation,{passive:true});
    var panel=document.getElementById('kffs-panel'),toggle=document.getElementById('kffs-toggle');
    toggle.addEventListener('click',function(){
        var open=panel.classList.toggle('kffs-open');
        toggle.setAttribute('aria-expanded',open?'true':'false');
    });
    root.querySelectorAll('.kffs-button').forEach(function(button){
        button.addEventListener('click',function(){
            var action=button.getAttribute('data-action'),target=button.getAttribute('data-target')||'';
            if(action==='copy'){
                if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(target).then(function(){button.textContent='已复制';});}
                else{window.prompt('请复制联系方式',target);}
            }else if(action==='phone'){window.location.href='tel:'+target;
            }else if(action==='email'){window.location.href='mailto:'+target;
            }else{window.open(target,'_blank','noopener,noreferrer');}
        });
    });
})();
<?php echo '</script'; ?>
><?php }
}
