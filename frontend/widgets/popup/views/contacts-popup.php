<?php

use common\models\Contacts;
use yii\helpers\Html;

/* @var $model Contacts[] */
?>

<div class="popupBack contacts-popup">
    <div class="popup our-popup">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="var(--red-color)" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="popup__title"><?= Yii::t('app', 'Контакты') ?></div>

        <div class="popup__items">
            <ul>
                <?php foreach ($model as $item) { ?>
                    <li>
                        <div style="height: 36px; width: 36px; justify-content: center; display: flex; align-items: center; margin-right: 8px;">
                            <?= Html::img($item->imageLink, ['style' => 'height: 36px'])?>
                        </div>

                        <?php if ($item->type == Contacts::TYPE_CONTACT_PHONE) { ?>
                            <a href="tel:<?= $item->link ?>" style="color: #262626;"><?= $item->value ?></a>
                        <?php } elseif ($item->type == Contacts::TYPE_CONTACT_TIME) { ?>
                            <p style="color: #262626;"><?= $item->value ?></p>
                        <?php } elseif ($item->type == Contacts::TYPE_CONTACT_WHATSAPP) { ?>
                            <a href="<?= $item->link ?>" style="color: #262626;" target="_blank"><?= $item->value ?></a>
                        <?php } else { ?>
                            <a href="<?= $item->link ?>" style="color: #262626;"><?= $item->value ?></a>
                        <?php } ?>

                        <?php if ($item->active_icon) { ?>
                            <img src="/img/icons/24-7.webp" alt="24/7" style="height: 25px; margin-left: 10px; margin-top: -4px;">
                        <?php } ?>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>