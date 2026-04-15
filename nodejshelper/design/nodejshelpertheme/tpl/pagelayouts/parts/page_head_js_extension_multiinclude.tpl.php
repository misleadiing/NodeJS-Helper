<?php if (
    strpos($_SERVER['HTTP_USER_AGENT'],'MSIE 10.0') === false &&
    strpos($_SERVER['HTTP_USER_AGENT'],'MSIE 9.0') === false &&
    strpos($_SERVER['HTTP_USER_AGENT'],'MSIE 8.0') === false &&
    strpos($_SERVER['HTTP_USER_AGENT'],'MSIE 7.0') === false
) : ?>
    <script>
        <?php
            $lhcNodeInstanceId = 0;
            if (erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('automated_hosting')) {
                $lhcNodeInstance = erLhcoreClassInstance::getInstance();
                if (!is_object($lhcNodeInstance)) {
                    erLhcoreClassInstance::setupInstance(ezcDbInstance::get());
                    $lhcNodeInstance = erLhcoreClassInstance::getInstance();
                }
                if (is_object($lhcNodeInstance) && isset($lhcNodeInstance->id)) {
                    $lhcNodeInstanceId = (int)$lhcNodeInstance->id;
                }
            }
        ?>
        lh.nodejsHelperOptions = {
            'hostname':'<?php echo erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('hostname')?>',
            'path':'<?php echo erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('path')?>',
            'port':'<?php echo erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('port')?>',
            'secure':'<?php echo erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('secure')?>',
            'track_visitors':<?php echo erLhcoreClassModule::getExtensionInstance('erLhcoreClassExtensionNodejshelper')->getSettingVariable('track_visitors')?>,
            'instance_id':<?php echo $lhcNodeInstanceId; ?>
        };
        confLH.defaut_chat_message_sinterval = confLH.chat_message_sinterval;
        <?php if (in_array(erLhcoreClassSystem::instance()->SiteAccess, array('site_admin', 'opspanel'), true) && erLhcoreClassUser::instance()->isLogged()) :
        $currentUser = erLhcoreClassUser::instance();
        $userData = $currentUser->getUserData(true); ?>
        lh.nodejsHelperOptions.typer_ending_txt = <?php echo json_encode(htmlspecialchars_decode(erTranslationClassLhTranslation::getInstance()->getTranslation('chat/chat','is typing now...')));?>;
        lh.nodejsHelperOptions.typer = typeof lh.nodejsHelperOptions.typer !== 'undefined' ? lh.nodejsHelperOptions.typer : '<?php echo htmlspecialchars($userData->name_support,ENT_QUOTES);?> ' + lh.nodejsHelperOptions.typer_ending_txt;
        lh.nodejsHelperOptions.name_support = <?php echo json_encode($userData->name_support);?>;
        lh.nodejsHelperOptions.name_official = <?php echo json_encode($userData->name_official);?>;
        lh.nodejsHelperOptions.trans = <?php echo json_encode(array(
            'online' => erTranslationClassLhTranslation::getInstance()->getTranslation('chat/adminchat','Visitor online'),
            'offline' => erTranslationClassLhTranslation::getInstance()->getTranslation('chat/adminchat','Visitor offline')
        )); ?>;
        <?php endif;?>
    </script>
    <script src="<?php echo erLhcoreClassDesign::designJS('js/nodejshelper.admin.min.js');?>"></script>
<?php endif; ?>
