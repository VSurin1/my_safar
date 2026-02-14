<?php

use common\models\mailing\Mailing;

/* @var $categoryId int|bool */
?>

<div class="mailing-menu mailing__border">
    <div class="mailing-menu__title">
        Папки
    </div>
    <div class="mailing-menu__item <?= ((int)$categoryId === Mailing::CATEGORY_SENT) ? 'mailing-menu__item-active' : '' ?>">
        <a href="/mailing/index">
            <img src="/img/icons/message.png"><span>Отправленные</span>
        </a>
        <!-- <div class="mailing__item-count">1</div> -->
    </div>
    <div class="mailing-menu__item <?= ($categoryId == Mailing::CATEGORY_TRASH) ? 'mailing-menu__item-active' : '' ?>">
        <a href="/mailing/index?categoryId=<?= Mailing::CATEGORY_TRASH ?>">
            <img src="/img/icons/message.png"><span>Корзина</span>
        </a>
    </div>
</div>