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
            <?= Yii::t('app', 'Успех!') ?>
        </div>
        <div class="popup__box-info">
            <div class="info__title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                     data-test-id="icon" class="icon_0ce8f7f" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" fill="#26867A"></circle>
                    <path
                            d="M10.78 16.022a1 1 0 01-1.37 0L6.046 12.86a.92.92 0 011.26-1.342l2.79 2.615 6.593-6.202a.923.923 0 111.265 1.345l-7.174 6.747z"
                            fill="#fff"></path>
                </svg>
                <span><?= $title ?></span>
            </div>
            <?= $body ?>
        </div>
    </div>
</div>