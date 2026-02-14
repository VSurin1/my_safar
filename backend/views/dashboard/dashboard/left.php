<?php

use common\models\Faq;
use common\models\News;
use common\models\RBAC;
use common\models\chat\Chat;
use common\models\chat\ChatGuest;
use common\models\chat\ChatDepartment;
use common\models\user\UserNotice;
use common\models\User;
use common\models\modules\ModulesState;
use yii\db\Query;
use backend\widgets\ApiData;
use Yii;

$orderCount = UserNotice::find()
    ->joinWith('user')
    ->rightJoin('{{%order}}', 'order.id = user_notice.object_id')
    ->where([
        '{{%user_notice}}.type' => UserNotice::TYPE_NOTICE_NEW_ORDER,
        '{{%user_notice}}.status' => UserNotice::STATUS_ON,
        '{{%user}}.status' => User::STATUS_ACTIVE
    ])->count();
$orderCountText = $orderCount > 0 ? "<span class='menu-order-tour-count'>$orderCount</span>" : '';

$transferCount = UserNotice::find()
    ->joinWith('user')
    ->rightJoin('{{%transfer_order}}', 'transfer_order.id = user_notice.object_id')
    ->where([
        '{{%user_notice}}.type' => UserNotice::TYPE_NOTICE_NEW_ORDER_TRANSFER,
        '{{%user_notice}}.status' => UserNotice::STATUS_ON,
        '{{%user}}.status' => User::STATUS_ACTIVE
    ])->count();
$transferCountText = $transferCount > 0 ? "<span class='menu-order-tour-count'>$transferCount</span>" : '';

$visaCount = UserNotice::find()
    ->joinWith('user')
    ->rightJoin('{{%visa_order}}', 'visa_order.id = user_notice.object_id')
    ->where([
        '{{%user_notice}}.type' => UserNotice::TYPE_NOTICE_NEW_ORDER_VISA,
        '{{%user_notice}}.status' => UserNotice::STATUS_ON,
        '{{%user}}.status' => User::STATUS_ACTIVE
    ])->count();

$visaCountText = $visaCount > 0 ? "<span class='menu-order-tour-count'>$visaCount</span>" : '';


$partnerCount = \partners\frontend\models\User::find()->where(['status' => \partners\frontend\models\User::STATUS_WAITING_PARTNER_REQUEST])->count();
$partnerCountText = $partnerCount ? "<span class='menu-order-tour-count'>$partnerCount</span>" : '';


$hotelCount = UserNotice::find()
    ->joinWith('user')
    ->rightJoin('{{%hotel_order}}', 'hotel_order.id = user_notice.object_id')
    ->where([
        '{{%user_notice}}.type' => UserNotice::TYPE_NOTICE_NEW_ORDER_HOTEL,
        '{{%user_notice}}.status' => UserNotice::STATUS_ON,
        '{{%user}}.status' => User::STATUS_ACTIVE
    ])->count();

$hotelCountText = $hotelCount > 0 ? "<span class='menu-order-tour-count'>$hotelCount</span>" : '';

$chats = Chat::find()->where(['status' => Chat::STATUS_ACTIVE])->andWhere(['!=', 'chat_department_id', ChatDepartment::FOLDER_TRASH_ID])->all();
$chatGuest = ChatGuest::find()->where(['status' => ChatGuest::STATUS_ACTIVE])->andWhere(['!=', 'chat_department_id', ChatDepartment::FOLDER_TRASH_ID])->all();

$chatCount = 0;
foreach ($chats as $chat) {
    $chatCount += $chat->countUserNewChatMessages;
}

foreach ($chatGuest as $chat) {
    $chatCount += $chat->countUserNewChatMessages;
}

$chatCountText = $chatCount > 0 ? "<span class='menu-order-tour-count'>$chatCount</span>" : '';

$countAgentWaitingActivate = User::find()->where(['status' => User::STATUS_WAITING_ACTIVATION])->count();
$countAgentWaitingActivateText = $countAgentWaitingActivate > 0 ? "<span class='menu-order-tour-count'>" . $countAgentWaitingActivate . "</span>" : '';

$linkToTourPartners = !empty(Yii::$app->user->identity->auth_key)
    ? Yii::$app->params['managerSite'] . '/auth/login/?token=' . Yii::$app->user->identity->auth_key
    : '';

$linkToRequestPartners = !empty(Yii::$app->user->identity->auth_key)
    ? Yii::$app->params['managerSite'] . '/partner/requests/?token=' . Yii::$app->user->identity->auth_key
    : '';

$counts = \common\models\Order::getOrdersCount();

if ($counts['tourCount'] > 0) {
    $tourCount = "<span class='menu-order-tour-count tours_count'>{$counts['tourCount']}</span>";
} else {
    $tourCount = "<span class='menu-order-tour-count tours_count'></span>";
}

if ($counts['excursionCount'] > 0) {
    $excursionCount = "<span class='menu-order-tour-count excursion_count'>{$counts['excursionCount']}</span>";
} else {
    $excursionCount = "<span class='menu-order-tour-count excursion_count'></span>";
}

if ($counts['transfersCount'] > 0) {
    $visaCount = "<span class='menu-order-tour-count transfers_count'>{$counts['transfersCount']}</span>";
} else {
    $visaCount = "<span class='menu-order-tour-count transfers_count'></span>";
}

if ($counts['visaCount'] > 0) {
    $visaCount = "<span class='menu-order-tour-count visa_count'>{$counts['visaCount']}</span>";
} else {
    $visaCount = "<span class='menu-order-tour-count visa_count'></span>";
}

if ($counts['hotelCount'] > 0) {
    $visaCount = "<span class='menu-order-tour-count hotel_count'>{$counts['hotelCount']}</span>";
} else {
    $visaCount = "<span class='menu-order-tour-count hotel_count'></span>";
}

$moduleStateInstallment = ModulesState::getState(1);
$moduleStateTranslations = ModulesState::getState(2);
$moduleStateAdditionalServices = ModulesState::getState(7);
$moduleStateBlog = ModulesState::getState(8);
$moduleStateBonus = ModulesState::getState(9);

$apiDataWidget = new ApiData();
$apiDataWidget->init();
$data = $apiDataWidget->apiData ?? null;
?>
<aside class="main-sidebar">
    <section class="sidebar">
        <div class="sidebar-about-client">
            <div class="client__box">
                <div class="client__star_box">
                    <div class="client__star">
                    </div>
                </div>
                <h3 class="client__name">
                    <?= getenv('COMPANY_NAME') ?? '' ?>
                </h3>
                <div class="client__subscription">
                    Партнер
                </div>
                <?php if (!empty($data)) { ?>
                    <div class="client__link"><a href="/subscription/index"><?= $data['subscriptionPlan']['name'] ?></a></div>
                <?php } ?>
            </div>
        </div>
        <?= dmstr\widgets\Menu::widget(
            [
                'options' => ['class' => 'sidebar-menu tree', 'data-widget' => 'tree'],
                'items' => [
                    [
                        'label' => 'Заказы',
                        'options' => ['class' => 'header'],
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                    ],
                    [
                        'label' => 'Заявки',
                        'icon' => 'server',
                        'options' => ['class' => 'menu-open-order'],
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                        'items' => [
                            [
                                'label' => "Заявки по турам",
                                // 'template' => "<a href='{url}'>{icon}{label} $orderCountText $tourCount</a>",
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['/order/users/?type=2'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                            ],
                            [
                                'label' => 'Заявки по трансферам',
                                // 'template' => "<a href='{url}'>{icon}{label} $transferCountText</a>",
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['transfer/order/users'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                            ],
                            [
                                'label' => 'Заявки по визам',
                                // 'template' => "<a href='{url}'>{icon}{label} $visaCount</a>",
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['visa/order/users'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                            ],
                            [
                                'label' => 'Заявки по отелям',
                                // 'template' => "<a href='{url}'>{icon}{label} $hotelCountText</a>",
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['hotel/order/users'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                            ],
                            [
                                'label' => 'Заявки по авиобилетам',
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['avia/order/users'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS),
                            ],
                        ]
                    ],
                    [
                        'label' => 'Аналитика',
                        'options' => ['class' => 'header'],
                        'visible' => (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD)) && (Yii::$app->user->can(RBAC::ROLE_ACCOUNTANT) || Yii::$app->user->can(RBAC::ROLE_ADMIN)),
                    ],
                    [
                        'label' => 'Отчеты',
                        'url' => ['/dashboard/dashboard'],
                        'icon' => 'chart-bar',
                        'options' => ['class' => 'header-menu-dashboard-item'],
                        'visible' => (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD)) && (Yii::$app->user->can(RBAC::ROLE_ACCOUNTANT) || Yii::$app->user->can(RBAC::ROLE_ADMIN)),
                        'items' => [
                            [
                                'label' => "Отчет для директора",
                                'url' => ['/dashboard/dashboard'],
                                'icon' => 'tachometer-alt',
                                'options' => ['class' => 'header-menu-dashboard-item'],
                                'visible' => (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD)) && (Yii::$app->user->can(RBAC::ROLE_ACCOUNTANT) || Yii::$app->user->can(RBAC::ROLE_ADMIN)),
                            ],
//                            [
//                                'label' => 'ТОП',
//                                'url' => ['/top/top/'],
//                                'icon' => 'chart-pie',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD),
//                            ],
                            [
                                'label' => "Отчет по продажам",
                                'url' => ['/dashboard/report'],
                                'icon' => 'tachometer-alt',
                                'options' => ['class' => 'header-menu-dashboard-item'],
                                'visible' => (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD)) && (Yii::$app->user->can(RBAC::ROLE_ACCOUNTANT) || Yii::$app->user->can(RBAC::ROLE_ADMIN)),
                            ],
                            [
                                'label' => "Отчет для агентов",
                                'url' => ['/agent/order-agent-report/index'],
                                'icon' => 'tachometer-alt',
                                'options' => ['class' => 'header-menu-dashboard-item'],
                                'visible' => (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD) ||
                                        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && Yii::$app->user->can(RBAC::PERMISSION_BACKEND_DASHBOARD)) && (Yii::$app->user->can(RBAC::ROLE_ACCOUNTANT) || Yii::$app->user->can(RBAC::ROLE_ADMIN)),
                            ],
                            [
                                'label' => "Отчет по агентам",
                                'url' => ['/agent/report/index'],
                                'icon' => 'tachometer-alt',
                                'options' => ['class' => 'header-menu-dashboard-item'],
                                'visible' => true,
                            ],
                        ]
                    ],
                    [
                        'label' => 'Мониторинг',
                        'options' => ['class' => 'header'],
                        'visible' => true,
                    ],
                    [
                        'label' => 'Мониторинг',
                        'icon' => 'sitemap',
                        'visible' => true,
                        'items' => [
                            [
                                'label' => "Мониторинг туров",
                                'template' => "<a href='{url}'>{icon}{label}</a>",
                                'url' => ['/monitoring/monitoring-tour/index'],
                                'icon' => 'eye',
                                'visible' => true,
                            ],
                        ]
                    ],
                    [
                        'label' => 'Создание услуг',
                        'options' => ['class' => 'header'],
                        'visible' => (
                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_VISA)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_EXCURSION)
                        ),
                    ],
                    [
                        'label' => 'Туры',
                        'icon' => 'server',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                        'items' => [
                            [
                                'label' => 'Туры',
                                'url' => ['/tour-core/index'],
                                'icon' => 'suitcase',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR)
                            ],
                            [
                                'label' => 'Пакеты',
                                'url' => ['/package/index'],
                                'icon' => 'briefcase',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR)
                            ],
                            [
                                'label' => 'Размещение',
                                'url' => ['/room-type-placement/index'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR)
                            ],
                            [
                                'label' => 'Страны',
                                'url' => ['/country/tour-index'],
                                'icon' => 'globe',
                                'visible' => false
                            ],
                            [
                                'label' => 'Города',
                                'url' => ['/city/tour-index'],
                                'icon' => 'code',
                                'visible' => false
                            ],
                            [
                                'label' => 'Трансфер',
                                'url' => ['transfer-type/index'],
                                'icon' => 'bus',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR)
                            ],
                            [
                                'label' => 'Гиды',
                                'url' => ['guide/index'],
                                'icon' => 'user',
                                'visible' => true
                            ],
                        ]
                    ],
                    [
                        'label' => 'Трансферы',
                        'icon' => 'car',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER),
                        'items' => [
                            [
                                'label' => 'Список маршрутов',
                                'url' => ['transfer/route/index'],
                                'icon' => 'route',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER),
                            ],
                            [
                                'label' => 'Стараны',
                                'url' => ['transfer/country/index'],
                                'icon' => 'globe',
                                'visible' => false,
                            ],
                            [
                                'label' => 'Города отправления',
                                'url' => ['transfer/city/from'],
                                'icon' => 'city',
                                'visible' => false,
                            ],
                            [
                                'label' => 'Города прибытия',
                                'url' => ['transfer/city/to'],
                                'icon' => 'city',
                                'visible' => false,
                            ],
                            [
                                'label' => 'Список трансферов',
                                'url' => ['transfer/transfer/index'],
                                'icon' => 'car',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER),
                            ],
                        ]
                    ],
                    [
                        'label' => 'Visa',
                        'icon' => 'suitcase',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_VISA),
                        'items' => [
                            [
                                'label' => 'Стараны',
                                'url' => ['visa/country/index'],
                                'icon' => 'globe',
                                'visible' => false,
                            ],
                            [
                                'label' => 'Виды',
                                'url' => ['visa/view/index'],
                                'icon' => 'share-alt',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_VISA),
                            ],
                        ]
                    ],
                    [
                        'label' => 'Отели',
                        'icon' => 'bed',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                        'items' => [
                            [
                                'label' => 'Добавить отель',
                                'url' => ['/hotels/create'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                            ],
                            [
                                'label' => 'Все отели',
                                'url' => ['/hotels/index'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                            ],
                            [
                                'label' => 'Параметры отеля',
                                'url' => ['/hotels/hotel-params'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                            ],
                            [
                                'label' => 'Параметры номера',
                                'url' => ['/hotels/room-params'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                            ],
                            [
                                'label' => 'Кровати',
                                'url' => ['/hotels/beds'],
                                'icon' => 'bed',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR),
                            ],
                        ]
                    ],
                    [
                        'label' => 'Авиабилеты',
                        'icon' => 'server',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR), //Yii::$app->user->can(RBAC::PERMISSION_BACKEND_AVIA),
                        'items' => [
                            [
                                'label' => 'Направления',
                                'url' => ['/avia/direction'],
                                'icon' => 'suitcase',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR), //Yii::$app->user->can(RBAC::PERMISSION_BACKEND_AVIA)
                            ],
                            [
                                'label' => 'Список авиакомпаний',
                                'url' => ['/avia/airline'],
                                'icon' => 'plane-departure',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TOUR), //Yii::$app->user->can(RBAC::PERMISSION_BACKEND_AVIA)
                            ],
                        ]
                    ],
//                    [
//                        'label' => 'Комуникация',
//                        'options' => ['class' => 'header'],
//                        'visible' => (
//                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REVIEWS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_CHATS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_NEWSLETTERS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REFERRAL)
//                        ),
//                    ],
//                    [
//                        'label' => 'Блог',
//                        'icon' => 'book',
//                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_BLOG),
//                        'items' => [
//                            [
//                                'label' => 'Статьи',
//                                'url' => ['/blog/articles'],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_BLOG)
//                            ],
//                            [
//                                'label' => 'Настройки',
//                                'url' => ['/blog/settings'],
//                                'icon' => 'reorder',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_BLOG)
//                            ],
//                            [
//                                'label' => 'Категории',
//                                'url' => ['/blog/categories'],
//                                'icon' => 'reorder',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_BLOG)
//                            ],
//                            [
//                                'label' => 'Теги',
//                                'url' => ['/blog/tags'],
//                                'icon' => 'reorder',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_BLOG)
//                            ],
//                        ]
//                    ],
//                    [
//                        'label' => 'Рассрочка',
//                        'icon' => 'calculator',
//                        'items' => [
//                            [
//                                'label' => 'Заказы',
//                                'url' => ['installment/index'],
//                                'icon' => 'file',
//                            ],
//                            [
//                                'label' => 'Настройки',
//                                'url' => ['installment/settings'],
//                                'icon' => 'reorder',
//                            ],
//                        ]
//                    ],
                    [
                        'label' => 'Партнерская программа',
                        'options' => ['class' => 'header', 'style' => 'display: none;'],
                        'visible' => false,
//                        'visible' => (
//                            (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()
//                            )
//                            || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isManager()
//                            ) || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isAdmin()
//                            )
//                        ),
                    ],
                    [
                        'label' => 'Партнерская программа',
                        'url' => $linkToTourPartners,
                        'icon' => 'star',
                        'visible' => false,
//                        'visible' => (
//                            (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()
//                            )
//                            || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isManager()
//                            )
//                            || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isAdmin()
//                            )
//                        ),
                        'template' => '<a href="{url}" target="_blank">{icon} {label}</a>',
                        'options' => ['style' => 'display: none;'],
                    ],
                    [
                        'label' => 'Заявки для партнерства',
                        'url' => $linkToRequestPartners,
                        'icon' => 'paste',
                        'visible' => false,
//                        'visible' => (
//                            (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isTopManager()
//                            )
//                            || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isManager()
//                            )
//                            || (
//                                !empty(Yii::$app->user->identity) && Yii::$app->user->identity->isAdmin()
//                            )
//                        ),
                        'template' => "<a href='{url}' target='_blank'>{icon} {label} $partnerCountText</a>",
                        'options' => ['style' => 'display: none;'],
                    ],
//                    [
//                        'label' => 'Наполнение',
//                        'options' => ['class' => 'header'],
//                        'visible' => (
//                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REVIEWS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_CHATS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_NEWSLETTERS)
//                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REFERRAL)
//                        ),
//                    ],
//                    [
//                        'label' => 'Новости',
//                        'icon' => 'file',
//                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES),
//                        'items' => [
//                            [
//                                'label' => 'Новости для сайта',
//                                'url' => ['/news/index?type=' . News::TYPE_SITE],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Новости для приложения',
//                                'url' => ['/news/index?type=' . News::TYPE_APP],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                        ]
//                    ],
//                    [
//                        'label' => 'Вопросы/Ответы',
//                        'icon' => 'file',
//                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES),
//                        'items' => [
//                            [
//                                'label' => 'Для сайта',
//                                'url' => ['/faq/index/?type=' . Faq::TYPE_SITE],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Для приложения',
//                                'url' => ['/faq/index/?type=' . Faq::TYPE_APP],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                        ]
//                    ],
//                    [
//                        'label' => 'Top offers',
//                        'url' => ['/top-offers/index/?type=2'],
//                        'icon' => 'suitcase',
//                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                    ],
//                    [
//                        'label' => 'Контент',
//                        'icon' => 'file',
//                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES),
//                        'items' => [
//                            [
//                                'label' => 'Страницы сайта',
//                                'url' => ['/page/index'],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Главная страница',
//                                'url' => ['/main-page-content/index'],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Страница рассрочки',
//                                'url' => ['/page-installment-content/index'],
//                                'icon' => 'file',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Контакты',
//                                'url' => ['/contacts/index'],
//                                'icon' => 'book',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                            [
//                                'label' => 'Слайдер',
//                                'url' => ['/slider/manage-sliders'],
//                                'icon' => 'images',
//                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
//                            ],
//                        ]
//                    ],
                    [
                        'label' => 'Модули',
                        'options' => ['class' => 'header'],
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN)
                    ],
                    [
                        'label' => "Ваучеры, Инвойсы, <br> Отчеты, Мейлы",
                        'url' => ['voucher/index'],
                        'icon' => 'file-invoice',
                        'encode' => false,
                    ],
                    [
                        'label' => 'Дополнительные услуги',
                        'url' => ['service/additional-service/index'],
                        'icon' => 'thumbs-up',
                        'visible' => $moduleStateAdditionalServices == 1
                    ],
                    [
                        'label' => 'Блог',
                        'icon' => 'book',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && $moduleStateBlog == 1 && Yii::$app->user->can(RBAC::ROLE_ADMIN) ||
                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && $moduleStateBlog == 1 && Yii::$app->user->can(RBAC::ROLE_ADMIN),
                        'items' => [
                            [
                                'label' => 'Статьи',
                                'url' => ['/blog/articles'],
                                'icon' => 'file',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)
                            ],
                            [
                                'label' => 'Настройки',
                                'url' => ['/blog/settings'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)
                            ],
                            [
                                'label' => 'Категории',
                                'url' => ['/blog/categories'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)
                            ],
                            [
                                'label' => 'Теги',
                                'url' => ['/blog/tags'],
                                'icon' => 'reorder',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)
                            ],
                        ]
                    ],
                    [
                        'label' => 'Рассрочка',
                        'icon' => 'calculator',
                        'visible' => (Yii::$app->user->can(RBAC::ROLE_ADMIN) && $moduleStateInstallment == 1),
                        'items' => [
                            [
                                'label' => 'Заказы',
                                'url' => ['installment/index'],
                                'icon' => 'file',
                            ],
                            [
                                'label' => 'Настройки',
                                'url' => ['installment/settings'],
                                'icon' => 'reorder',
                            ],
                        ]
                    ],
                    [
                        'label' => 'Бонусы',
                        'icon' => 'money-bill',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) && $moduleStateBonus == 1 && Yii::$app->user->can(RBAC::ROLE_ADMIN) ||
                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION) && $moduleStateBonus == 1 && Yii::$app->user->can(RBAC::ROLE_ADMIN),
                        'items' => [
                            [
                                'label' => 'Бонусы для рефералов',
                                'url' => ['user/referral'],
                                'icon' => 'user-plus',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION),
                            ],
                            [
                                'label' => 'Уникальные бонусы',
                                'url' => ['agent/bonus'],
                                'icon' => 'money-bill',
                                'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION),
                            ],
                        ]
                    ],
                    [
                        'label' => 'Переводы',
                        'url' => ['/translations'],
                        'icon' => 'language',
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN) && $moduleStateTranslations == 1,
                    ],
                    [
                        'label' => 'Регистрация пользователей',
                        'url' => ['/registry-user'],
                        'icon' => 'user',
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN),
                    ],
                    [
                        'label' => 'Пользователи',
                        'options' => ['class' => 'header'],
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN),
                    ],
                    [
                        'label' => 'Список пользователей',
                        'template' => "<a href='{url}'>{icon}{label} $countAgentWaitingActivateText </a>",
                        'url' => ['/user/index'],
                        'icon' => 'users',
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN)
                    ],
                    [
                        'label' => 'Тарифный план',
                        'options' => ['class' => 'header'],
                        'visible' => false && (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MINIMAL_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN),
                    ],
                    [
                        'label' => 'Настройки домена',
                        'url' => ['/ns'],
                        'icon' => 'gear',
                        'visible' => false && (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN),
                    ],
                    [
                        'label' => 'Ваш тарифный план',
                        'url' => ['/subscription/index'],
                        'icon' => 'star',
                        'visible' => false && (Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MINIMAL_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                                Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN),
                    ],
                    [
                        'label' => 'Настройки',
                        'options' => ['class' => 'header'],
                        'visible' => (
                            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_PAGES)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_LOGIN)
                            || Yii::$app->user->can(RBAC::PERMISSION_BACKEND_LOGIN)
                        ),
                    ],
                    [
                        'label' => 'Настройки',
                        'url' => ['/all-settings'],
                        'icon' => 'gear',
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN)
                    ],
                    [
                        'label' => 'Города',
                        'url' => ['city/index'],
                        'icon' => 'city',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS)
                    ],
                    [
                        'label' => 'Страны',
                        'url' => ['/country/index'],
                        'icon' => 'globe',
                        'visible' => Yii::$app->user->can(RBAC::PERMISSION_BACKEND_REQUESTS)
                    ],
                    [
                        'label' => 'Валюты',
                        'url' => ['/exchange-rate'],
                        'icon' => 'usd',
                        'visible' => Yii::$app->user->can(RBAC::ROLE_ADMIN)
                    ],
                    [
                        'label' => 'Выход',
                        'url' => '/site/logout',
                        'icon' => 'times',
                        'options' => [
                            'class' => 'admin-main-menu-exit'
                        ],
                        'template' => "<a href='{url}' data-method='post'>{icon}{label}</a>",
                    ],
                ],
            ]
        ) ?>
    </section>
</aside>

<style>
    @media (min-width: 768px) {
        .sidebar-mini:not(.sidebar-mini-expand-feature).sidebar-collapse .sidebar-menu > li:hover > a > span:not(.pull-right),
        .sidebar-mini:not(.sidebar-mini-expand-feature).sidebar-collapse .sidebar-menu > li:hover > .treeview-menu {
            width: 225px;
        }
    }

    @media (min-width: 768px) {
        .sidebar-mini.sidebar-collapse .main-header .logo {
            width: 100px;
            position: relative;
            z-index: 9999;
        }
    }
</style>