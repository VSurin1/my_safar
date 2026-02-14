<?php

/* @var $body string */
/* @var $title string|null */
?>

<div class="popupBack active">
    <div class="popup popup-error">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path
                        d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="popup__ico">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                 data-test-id="icon" class="icon_0ce8f7f icon_218ee70" aria-hidden="true">
                <path
                        d="M9.414 7H16V5H8l1.414 2zM9.333 8L8 9.667h1.778c0 1.748 1.22 3.333 3 3.333S16 11.582 16 9.834V8H9.333zM9.272 19.51a5.54 5.54 0 002.287.49h.882A5.56 5.56 0 0018 14.44a.44.44 0 00-.44-.44h-.417l-7.87 5.51zM15.061 14h-8.62a.44.44 0 00-.441.44 5.55 5.55 0 002.154 4.395L15.06 14z">
                </path>
            </svg>
        </div>
        <div class="popup__title">
            Ошибка <?= $title ?>
        </div>
        <div class="popup__description">
            <?= $body ?>
        </div>

    </div>
</div>