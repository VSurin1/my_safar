<?php
/** @var $this View */

use frontend\widgets\Nav;
use yii\web\View;

?>
<div class="col-lg-3">
    <aside class="inner-page-sidebar">
        <?=
        Nav::widget([
            'options' => [
                'class' => 'inner-page-sidebar__menu inner-page-sidebar__menu_2 d-block'
            ],
            'items' => [
                ['label' => 'Заявки', 'url' => ['/user/requests']],
//                ['label' => 'Оплата', 'url' => ['']],
//                ['label' => 'Договоры', 'url' => ['']],
//                ['label' => 'Акт об оплате', 'url' => ['']],
//                ['label' => 'Отчеты Агента', 'url' => ['']],
                ['label' => 'Регистрационные данные', 'url' => ['/user/settings']],
                ['label' => 'Комиссия', 'url' => ['user/balance'], 'visible' => Yii::$app->user->identity->isAgent()],
                [
                    'label' => 'Выйти из аккаунта',
                    'url' => ['site/logout'],
                    'linkOptions' => [
                        'data-method' => 'post'
                    ]
                ],
            ],
        ]);
        ?>
    </aside>
</div>