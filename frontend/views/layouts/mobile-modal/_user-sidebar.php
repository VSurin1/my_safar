<?php

use frontend\widgets\Nav;
use yii\web\View;

/* @var $this View */
?>
<div class="modal sidebar-modal fade" id="sidebar-modal" tabindex="-1" role="dialog" aria-labelledby="sidebar-modal"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <aside>
                    <?= Nav::widget([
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
                    ]); ?>
                </aside>
            </div>
        </div>
    </div>
</div>
