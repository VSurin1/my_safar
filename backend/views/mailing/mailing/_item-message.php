<?php

use common\models\mailing\Mailing;

/* @var $mailingModel Mailing */
?>

<div class="mailing-message__item">
    <div class="mailing-message__item-checkbox">
        <input type="checkbox" value="<?= $mailingModel->id ?>">
    </div>
    <div class="mailing-message__item-user mailing-message__item-click">
        <?= Mailing::getRecipient()[$mailingModel->recipient] ?>
    </div>
    <div class="mailing-message__item-text mailing-message__item-click">
        <p>Тема: </p>
        <?= $mailingModel->title ?>
    </div>
    <div class="mailing-message__item-file mailing-message__item-click">
        <?= !empty($mailingModel->file) ? '<img src="/img/icons/btn-file-upload-h.png" />' : '' ?>
    </div>
    <div class="mailing-message__item-time mailing-message__item-click">
        <?= $mailingModel->getTimeSpent() ?>
    </div>
</div>
<div class="mailing-message__item-modal-wrapper">
    <div class="mailing-message__item-modal">
        <span class="mailing-message__item-modal-brn-close">×</span>
        <div>
            <?= $mailingModel->text ?>

            <?php if ($mailingModel->file) { ?>
                <img src="<?= $mailingModel->getLinkToFile() ?>" />
            <?php } ?>
        </div>
    </div>
</div>