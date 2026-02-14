<?php

/* @var $body string */
/* @var $title string|null */
?>

<div class="popupBack active">
    <div class="popup successPopup">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path
                        d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="popup__title">
            <?= Yii::t('app', 'Обратите внимание') ?>
        </div>
        <div class="popup__box-info">
            <div class="info__title">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#5C4700"
                          d="M10 0a10 10 0 100 20A10 10 0 0010 0zM9 5a1 1 0 012 0v5a1 1 0 01-2 0V5zm1 10a1.25 1.25 0 110-2.5A1.25 1.25 0 0110 15z"/>
                </svg>
                <span><?= $title ?></span>
            </div>
            <?= $body ?>
        </div>
    </div>
</div>