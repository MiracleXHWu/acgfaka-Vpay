<?php
/* Smarty version 3.1.46, created on 2026-11-13 23:36:05
  from '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Message.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.46',
  'unifunc' => 'content_6af72e65e4d980_99507420',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4b004bc1d28ecd678909166209e063c320ec9785' => 
    array (
      0 => '/www/wwwroot/mnbt.18180a8f/acgfaka/app/View/Admin/User/Message.html',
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
function content_6af72e65e4d980_99507420 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("file:../Header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<style>
    @media (max-width: 991.98px) {
        html[data-admin-layout="mobile"] .md-message-card.admin-mobile-table-card {
            margin: 0;
            overflow: visible;
            border: 0 !important;
            background: transparent;
            box-shadow: none !important;
        }

        html[data-admin-layout="mobile"] .md-message-card.admin-mobile-table-card > .card-body {
            padding: 0 !important;
        }

        html[data-admin-layout="mobile"] .md-message-compose-layer .layui-card-body {
            padding: 0 !important;
        }

        html[data-admin-layout="mobile"] .md-message-compose-layer .block-content .CodeMirror,
        html[data-admin-layout="mobile"] .md-message-compose-layer .block-content .ev2-preview {
            min-height: min(38dvh, 320px);
        }

        html[data-admin-layout="mobile"] .md-message-audience-summary,
        html[data-admin-layout="mobile"] .md-message-audience-readonly {
            border: 0;
            border-radius: 16px;
            background: var(--admin-mobile-surface-2);
        }

        html[data-admin-layout="mobile"] .md-message-compose-tip {
            border-radius: 15px;
        }
    }

    @media (max-width: 359.98px) {
        html[data-admin-layout="mobile"] .md-message-audience-summary,
        html[data-admin-layout="mobile"] .md-message-audience-readonly {
            gap: 9px;
            padding: 11px;
        }

        html[data-admin-layout="mobile"] .md-message-audience-summary__icon,
        html[data-admin-layout="mobile"] .md-message-audience-readonly__icon {
            width: 32px;
            height: 32px;
        }
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <?php $_smarty_tpl->_subTemplateRender("file:../Toolbar.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-fluid md-message-page"
             data-email-enabled="<?php if ($_smarty_tpl->tpl_vars['email_enabled']->value) {?>1<?php } else { ?>0<?php }?>">
            <section class="card md-message-card" aria-labelledby="message-list-title">
                <div class="card-header md-message-card__header">
                    <div class="md-message-card__heading">
                        <span class="md-message-card__icon" aria-hidden="true">
                            <i class="fa-duotone fa-regular fa-bell"></i>
                        </span>
                        <div>
                            <h2 id="message-list-title"><?php echo t("站内消息");?>
</h2>
                            <p><?php echo t("向全体会员、指定等级或单一会员发送消息");?>
</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-message-create">
                        <svg class="md-message-send-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M3.5 6.5h10a2 2 0 0 1 2 2v2.25M3.5 7l5 4 5-4M3.5 6.5v9a2 2 0 0 0 2 2h7.25M14 14h6m-2.5-2.5L20 14l-2.5 2.5"/>
                        </svg><?php echo t("创建消息");?>

                    </button>
                </div>
                <div class="card-body">
                    <table id="message-table"></table>
                </div>
            </section>
        </div>
    </div>
</div>

<?php echo ready("/assets/admin/controller/user/message.js");?>

<?php $_smarty_tpl->_subTemplateRender("file:../Footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
