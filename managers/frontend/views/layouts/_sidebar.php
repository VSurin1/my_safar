<?php

use yii\helpers\Url;
use managers\frontend\widgets\CountNewItemWidget;

?>
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="/images/site/logo.svg" class="logo-icon" alt="logo icon" style="height: 50px; width: auto;">
        </div>
    </div>

    <?= dmstr\widgets\Menu::widget(
        [
            'options' => ['class' => 'metismenu', 'id' => 'menu'],
            'items' => [
                ['label' => 'Отчеты', 'options' => ['class' => 'menu-label']],
                [
                    'label' => 'Статистика',
                    'url' => Url::to(['/statistic/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="bx bx-home-circle"></i></div>
                            <div class="menu-title">{label}</div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'statistic' && (Yii::$app->controller->action->id === 'index') ? 'mm-active' : '',
                    ],
                ],
                ['label' => 'Контроль', 'options' => ['class' => 'menu-label']],
                [
                    'label' => 'Все транзакции',
                    'url' => Url::to(['/transaction/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="lni lni-wallet"></i></div>
                            <div class="menu-title">
                                {label}
                                ' . CountNewItemWidget::widget(['type' => CountNewItemWidget::TYPE_NEW_TRANSACTION_PARTNERS]) . '              
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'transaction' && (Yii::$app->controller->action->id === 'index') ? 'mm-active' : '',
                    ],
                ],
                [
                    'label' => 'Все туры партнеров',
                    'url' => Url::to(['tour-core/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="fadeIn animated bx bx-spreadsheet"></i></div>
                            <div class="menu-title">
                                {label}                          
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'tour-core' && (Yii::$app->controller->action->id === 'index') ? 'mm-active' : '',
                    ],
                ],
                [
                    'label' => 'Все виджеты партнеров',
                    'url' => Url::to(['widget/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="fadeIn animated bx bx-terminal"></i></div>
                            <div class="menu-title">
                                {label}                                                        
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => '',
                    ],
                ],
                [
                    'label' => 'Все сайты партнеров',
                    'url' => Url::to(['site/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="fadeIn animated bx bx-image-alt"></i></div>
                            <div class="menu-title">
                                {label}                                             
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => '',
                    ],
                ],
                ['label' => 'Заявки', 'options' => ['class' => 'menu-label']],
                [
                    'label' => 'Заказы сайтов',
                    'url' => Url::to(['site/wait-connect']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="fadeIn animated bx bx-image-add"></i></div>
                            <div class="menu-title">
                                {label}    
                                ' . CountNewItemWidget::widget(['type' => CountNewItemWidget::TYPE_NEW_TOUR_PARTNERS]) . '                                        
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'tour-core' && (Yii::$app->controller->action->id === 'list-new') ? 'mm-active' : '',
                    ],
                ],
                ['label' => 'Мой профиль', 'options' => ['class' => 'menu-label']],
                [
                    'label' => 'Профиль',
                    'url' => Url::to(['profile/index']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="bx bx-user-circle"></i></div>
                            <div class="menu-title">
                                {label}                                
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'profile' && (Yii::$app->controller->action->id === 'index') ? 'mm-active' : '',
                    ],
                ],
                [
                    'label' => 'Регистрации',
                    'visible' => (!empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()),
                    'options' => ['class' => 'menu-label']
                ],
                [
                    'label' => 'Зарегистрировать нового партнера',
                    'url' => ['/partner/signup'],
                    'visible' => (!empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()),
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="lni lni-pencil-alt"></i></div>
                            <div class="menu-title">
                                {label}                                
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'partner' && (Yii::$app->controller->action->id === 'signup') ? 'mm-active' : '',
                    ],
                ],
                ['label' => 'Функции', 'options' => ['class' => 'menu-label']],
                [
                    'label' => 'Настройки',
                    'url' => Url::to(['settings/partner-payment']),
                    'visible' => true,
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="fadeIn animated bx bx-desktop"></i></div>
                            <div class="menu-title">
                                {label}                                
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'settings' && (Yii::$app->controller->action->id === 'partner-payment') ? 'mm-active' : '',
                    ],
                ],
//                [
//                    'label' => 'Счет',
//                    'url' => Url::to(['balance/index']),
//                    'visible' => (!empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()),
//                    'template' => '
//                        <a href="{url}">
//                            <div class="parent-icon"><i class="bx bx-money"></i></div>
//                            <div class="menu-title">
//                                {label}
//                            </div>
//                        </a>
//                    ',
//                    'options' => [
//                        'class' => Yii::$app->controller->id === 'balance' && (Yii::$app->controller->action->id === 'index') ? 'mm-active' : '',
//                    ],
//                ],
                [
                    'label' => 'Заявки для партнерства',
                    'url' => Url::to(['partner/requests']),
                    'visible' => (!empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()),
                    'template' => '
                        <a href="{url}">
                            <div class="parent-icon"><i class="bx bx-list-plus"></i></div>
                            <div class="menu-title">
                                {label}  
                                ' . CountNewItemWidget::widget(['type' => CountNewItemWidget::TYPE_NEW_REQUEST_OF_PARTNER]) . '                               
                            </div>
                        </a>
                    ',
                    'options' => [
                        'class' => Yii::$app->controller->id === 'partner' && (Yii::$app->controller->action->id === 'requests') ? 'mm-active' : '',
                    ],
                ],
            ],
        ]
    ) ?>
</div>