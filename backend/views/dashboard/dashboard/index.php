<?php

/* @var $dateFrom string */
/* @var $dateTo string */
/* @var $statisticTours array */
/* @var $statisticTours array */
/* @var $statisticVisa array */
/* @var $statisticTransfer array */
/* @var $statisticHotel array */
/* @var $statisticAvia array */
/* @var $registrationToDay array */
/* @var $authorizationToDay array */
/* @var $notConfirmToDay array */
/* @var $resetPasswordToDay array */
/* @var $supportToDay array */
/* @var $sendEmailToDay array */
/* @var $waitPaidOrderToDay array */
/* @var $referralToDay array */
/* @var $priceTourInMonth string */
/* @var $priceVisaInMonth string */
/* @var $priceTransferInMonth string */
/* @var $priceHotelInMonth string */
/* @var $priceAviaInMonth string */
/* @var $chatRequest array */

$this->title = 'Статистика';
?>

<div class="container-scroller">
    <!-- partial:partials/_sidebar.html -->
    <div class="sidebar sidebar-offcanvas" id="sidebar">
        <?= $this->render('left') ?>
    </div>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            </div>
            <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                            <div class="navbar-profile">
                                <?php if (Yii::$app->user->identity->userDetail->img) { ?>
                                    <img class="img-xs rounded-circle" src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= Yii::$app->user->identity->userDetail->img ?>" alt="">
                                <?php } ?>
                                <p class="mb-0 d-none d-sm-block navbar-profile-name"><?= Yii::$app->user->identity->username ?></p>
                                <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                             aria-labelledby="profileDropdown">
                            <h6 class="p-3 mb-0">Профиль</h6>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item" href="/site/logout" data-method="post">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-dark rounded-circle">
                                        <i class="mdi mdi-logout text-danger"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="preview-subject mb-1">Выйти</p>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                        data-toggle="offcanvas">
                    <span class="mdi mdi-format-line-spacing"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-12 float-end">
                        <div class="wrapper-field-datarange-calendar">
                            <label for="" class="filter-label-datarange-calendar" style="margin-right: 10px">Сортировка по датам:</label>
                            <div style="position: relative">
                                <!-- CALENDAR -->
                                <div id="calendarContainer" class="search-form__calendar _icon-edit-calendar calendar_btn">
                                    <input id="datesinput" name="hotel-date" value="<?= $dateFrom ?> - <?= $dateTo ?>" hidden>
                                    <input readonly autocomplete="off" type="text" value="" name="daterange"
                                           class="search-form__input search-form__input_calendar" value="0">
                                    <div style="display: none;" class="search-form__error"><?= Yii::t('app', 'Поле обязательно') ?></div>
                                    <div class="daterangepicker ltr auto-apply show-calendar opensleft"
                                         style="opacity: 0; visibility: hidden;">
                                        <div class="ranges"></div>
                                        <div class="drp-calendar left">
                                            <div class="calendar-table"></div>
                                            <div class="calendar-time" style="display: none;"></div>
                                        </div>
                                        <div class="drp-calendar right">
                                            <div class="calendar-table"></div>
                                            <div class="calendar-time" style="display: none;"></div>
                                        </div>
                                        <div class="drp-buttons">
                                            <button class="clearBtn btn btn-sm btn-default" type="button">Очистить</button>
                                            <button class="applyBtn btn btn-sm btn-primary" type="button">Фильтровать</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5>Заказы туров</h5>
                                <div class="row">
                                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                                            <h2 class="mb-0"><?= $statisticTours['price'] ?></h2>
                                            <p class="text-<?= $statisticTours['type'] ?> ml-2 mb-0 font-weight-medium"><?= $statisticTours['percent'] ?></p>
                                        </div>
                                        <div style="color: #b2b2b2; font-size: 13px; margin-bottom: 2px;">Количество заявок ожидающих оплаты: <?= $statisticTours['awaitingPayment'] ?>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5>Заказы визы</h5>
                                <div class="row">
                                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                                            <h2 class="mb-0"><?= $statisticVisa['price'] ?></h2>
                                            <p class="text-<?= $statisticVisa['type'] ?> ml-2 mb-0 font-weight-medium"><?= $statisticVisa['percent'] ?></p>
                                        </div>
                                        <div style="color: #b2b2b2; font-size: 13px; margin-bottom: 2px;">Количество заявок ожидающих оплаты:
                                            <?= $statisticVisa['awaitingPayment'] ?>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5>Заказы трансферов</h5>
                                <div class="row">
                                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                                            <h2 class="mb-0"><?= $statisticTransfer['price'] ?></h2>
                                            <p class="text-<?= $statisticTransfer['type'] ?> ml-2 mb-0 font-weight-medium"><?= $statisticTransfer['percent'] ?></p>
                                        </div>
                                        <div style="color: #b2b2b2; font-size: 13px; margin-bottom: 2px;">Количество заявок ожидающих оплаты:
                                            <?= $statisticTransfer['awaitingPayment'] ?>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5>Заказы отелей</h5>
                                <div class="row">
                                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                                            <h2 class="mb-0"><?= $statisticHotel['price'] ?></h2>
                                            <p class="text-<?= $statisticHotel['type'] ?> ml-2 mb-0 font-weight-medium"><?= $statisticHotel['percent'] ?></p>
                                        </div>
                                        <div style="color: #b2b2b2; font-size: 13px; margin-bottom: 2px;">Количество заявок ожидающих оплаты: <?= $statisticHotel['awaitingPayment'] ?>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5>Заказы авиабилетов</h5>
                                <div class="row">
                                    <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                                            <h2 class="mb-0"><?= $statisticAvia['price'] ?></h2>
                                            <p class="text-<?= $statisticAvia['type'] ?> ml-2 mb-0 font-weight-medium"><?= $statisticAvia['percent'] ?></p>
                                        </div>
                                        <div style="color: #b2b2b2; font-size: 13px; margin-bottom: 2px;">Количество заявок ожидающих оплаты:
                                            <?= $statisticAvia['awaitingPayment'] ?>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $registrationToDay['count'] ?></h3>
                                            <p class="text-<?= $registrationToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $registrationToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $registrationToDay['type'] ?> ">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Регистраций</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $authorizationToDay['count'] ?></h3>
                                            <p class="text-<?= $authorizationToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $authorizationToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $authorizationToDay['type'] ?>">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Авторизаций</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $notConfirmToDay['count'] ?></h3>
                                            <p class="text-<?= $notConfirmToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $notConfirmToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $notConfirmToDay['type'] ?>">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Не подтвержденные</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card ">
                        <div class="card">
                            <div class="card-body">
                                <div class="row user-dashboard--item">
                                    <div class="order_select_hint">
                                        <div>
                                            <div></div>
                                            <a href="/order/users/?type=2">Заказы туров</a>
                                        </div>
                                        <div>
                                            <div></div>
                                            <a href="/transfer/order/users">Заказы трансфера</a>
                                        </div>
                                        <div>
                                            <div></div>
                                            <a href="/visa/order/users">Заказы визы</a>
                                        </div>
                                    </div>

                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $waitPaidOrderToDay['count'] ?></h3>
                                            <p class="text-<?= $waitPaidOrderToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $waitPaidOrderToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $waitPaidOrderToDay['type'] ?>">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Заказы ожидающие оплаты</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $referralToDay['count'] ?></h3>
                                            <p class="text-<?= $referralToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $referralToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $referralToDay['type'] ?> ">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Новых рефералов (Бонусная программа)</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="d-flex align-items-center align-self-start">
                                            <h3 class="mb-0"><?= $resetPasswordToDay['count'] ?></h3>
                                            <p class="text-<?= $resetPasswordToDay['type'] ?> ml-2 mb-0 font-weight-medium"><?= $resetPasswordToDay['percent'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end">
                                        <div class="icon icon-box-<?= $resetPasswordToDay['type'] ?> ">
                                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-muted font-weight-normal">Восстановление паролей</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card hidden">
                        <div class="card chart">
                            <div class="card-body">
                                <h4 class="card-title">Заказы</h4>
                                <canvas
                                        id="transaction-history"
                                        class="transaction-chart"
                                        data-price_tour="<?= str_replace('$', '', $priceTourInMonth) ?>"
                                        data-price_visa="<?= str_replace('$', '', $priceVisaInMonth) ?>"
                                        data-price_transfer="<?= str_replace('$', '', $priceTransferInMonth) ?>"
                                        data-price_hotel="<?= str_replace('$', '', $priceHotelInMonth) ?>"
                                        data-price_avia="<?= str_replace('$', '', $priceAviaInMonth) ?>"
                                ></canvas>
                                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                    <div class="text-md-center text-xl-left">
                                        <h6 class="mb-1">Туры</h6>
                                        <p class="text-muted mb-0">заказов</p>
                                    </div>
                                    <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                        <h6 class="font-weight-bold mb-0"><?= $priceTourInMonth ?></h6>
                                    </div>
                                </div>
                                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                    <div class="text-md-center text-xl-left">
                                        <h6 class="mb-1">Визы</h6>
                                        <p class="text-muted mb-0">заказов</p>
                                    </div>
                                    <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                        <h6 class="font-weight-bold mb-0"><?= $priceVisaInMonth ?></h6>
                                    </div>
                                </div>
                                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                    <div class="text-md-center text-xl-left">
                                        <h6 class="mb-1">Трансферы</h6>
                                        <p class="text-muted mb-0">заказов</p>
                                    </div>
                                    <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                        <h6 class="font-weight-bold mb-0"><?= $priceTransferInMonth ?></h6>
                                    </div>
                                </div>
                                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                    <div class="text-md-center text-xl-left">
                                        <h6 class="mb-1">Отели</h6>
                                        <p class="text-muted mb-0">заказов</p>
                                    </div>
                                    <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                        <h6 class="font-weight-bold mb-0"><?= $priceHotelInMonth ?></h6>
                                    </div>
                                </div>
                                <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
                                    <div class="text-md-center text-xl-left">
                                        <h6 class="mb-1">Авиабилеты</h6>
                                        <p class="text-muted mb-0">заказов</p>
                                    </div>
                                    <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
                                        <h6 class="font-weight-bold mb-0"><?= $priceAviaInMonth ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
            <!-- partial:partials/_footer.html -->
            <footer class="footer">
            </footer>
            <!-- partial -->
        </div>
        <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
</div>

<?php $this->registerJsFile('@web/js/widgets/daterange-calendar.js', ['depends' => [\yii\web\JqueryAsset::class]]); ?>
<?php $this->registerCssFile('@web/css/widgets/daterange-calendar.css'); ?>
<style>
    #calendarContainer .daterangepicker.show-calendar .ranges {
        display: none;
    }
    #calendarContainer .daterangepicker {
        display: grid !important;
        left: auto !important;
        right: 0 !important;
        width: 520px;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: auto auto;
        gap: 10px;
    }
    #calendarContainer .daterangepicker.opensright:before {
        left: auto;
        right: 10px;
    }
    #calendarContainer .daterangepicker.opensright:after {
        left: auto;
        right: 10px;
    }
    #calendarContainer  ._icon-edit-calendar:before {
        display: none;
    }
    #calendarContainer  .daterangepicker.show-calendar .drp-buttons {
        grid-column: 1 / span 2;
        display: flex !important;
        justify-content: right;
        border: 0;
    }
    #calendarContainer  .drp-selected {
        display: none !important;
    }
    #calendarContainer  .btn-default {
        background-color: #f9f9f9;
        color: #555;
        border-color: #ccc;
    }
    ._icon-edit-calendar:before {
        display: none !important;
    }

    .wrapper-field-datarange-calendar {
        color: #000; display: flex; justify-content: right; margin-bottom: 15px; margin-top: 3px;
    }

    @media (max-width: 640px) {
        #calendarContainer .daterangepicker {
            display: flex !important;
            flex-direction: column !important;
            max-width: 275px !important;
        }
        .wrapper-field-datarange-calendar {
            flex-direction: column;
        }
        #calendarContainer {
            margin-left: auto;
            width: max-content;
        }
        .wrapper-field-datarange-calendar label {
            margin-left: auto;
            width: max-content;
        }
    }
</style>