<?php 

use common\models\modules\ModuleSettings;
use common\models\modules\ModulesState;

$this->registerCssFile("@web/css/call-popup/call.css");

$moduleStateCallButton = ModulesState::getState(5);
$keys = ['phone', 'whatsapp'];

$valuesForKeys = ModuleSettings::getValuesByKeys(5, $keys);
?>

<?php if (!empty($valuesForKeys)) { ?>
    <button id="openPopupCallButton" class="pulse-call__button <?= $tourPageWidgetClass ?>"><i class="fa-solid fa-phone"></i></button>

    <div id="popupCall" class="hidden">
        <div id="popupCallContent">
            <button id="closePopupCallButton"><i class="fa-solid fa-xmark"></i></button>
            <?php if (isset($valuesForKeys['phone'])) { ?>
                <a href="tel:<?= $valuesForKeys['phone'] ?>"><div class="button__call"><i class="fa-solid fa-phone"></i></div></a>
            <?php } ?>
            <?php if (isset($valuesForKeys['whatsapp'])) { ?>
                <a href="<?= $valuesForKeys['whatsapp'] ?>" target="_blank"><div class="button__call-whatsapp"><i class="fab fa-whatsapp fa-5x"></i></div></a>
            <?php } ?>
        </div>
    </div>

    <style>
        @keyframes pulse {
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }
    </style>
<?php } ?>