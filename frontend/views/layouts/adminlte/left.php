<?php

use common\models\Order;
use common\models\Messages;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use common\models\UserTransaction;
use common\models\ExcursionRequest;
use common\models\hotel\HotelOrder;
use common\models\avia\AviaTicketOrder;

/* @var Messages[] $modelMessages */

$countOrders = ['all' => 0, 'cancel' => 0];
$countOrder = 0;
$transferVisa = 0;
$countVisa = 0;
if (!Yii::$app->user->isGuest) {
    $countOrders = [
        'all' =>
            (int)Yii::$app->user->identity->getCountOrders()
            + (int)Yii::$app->user->identity->getCountTransfers()
            + (int)Yii::$app->user->identity->getCountVisaOrder()
            + (int)Yii::$app->user->identity->getCountExcursionRequest()
            + (int)Yii::$app->user->identity->getCountHotelOrder()
            + (int)Yii::$app->user->identity->getCountAviaOrder(),
        'cancel' =>
            (int)Yii::$app->user->identity->getCountOrders(Order::STATUS_CANCEL)
            + (int)Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_CANCEL)
            + (int)Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_CANCEL)
            + (int)Yii::$app->user->identity->getCountExcursionRequest(ExcursionRequest::STATUS_CANCEL)
            + (int)Yii::$app->user->identity->getCountHotelOrder(HotelOrder::STATUS_CANCEL)
            + (int)Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_CANCEL),
    ];

    $countOrder = Yii::$app->user->identity->getCountOrders(Order::STATUS_WAIT_PAID);
    $transferVisa = Yii::$app->user->identity->getCountTransfers(TransferOrder::STATUS_WAIT_PAID);
    $countVisa = Yii::$app->user->identity->getCountVisaOrder(VisaOrder::STATUS_WAIT_PAID);
    $countAviaOrder = Yii::$app->user->identity->getCountAviaOrder(AviaTicketOrder::STATUS_WAIT_PAID);
}

?>

    <div class="loader-wrapper">
        <div class="theme-loader">
        <div class="loader-p"></div>
        </div>
    </div>
  <!-- Loader ends-->
  <!-- page-wrapper Start       -->
  <div class="page-wrapper compact-wrapper" id="pageWrapper">
    <!-- Page Body Start-->
    <div class="page-body-wrapper sidebar-icon">
      <!-- Page Sidebar Start-->
      <header class="main-nav user__left-sidebar">
        <a href="#" class="sidebar-button__mobile-nav"><?= Yii::t('app', 'Навигация') ?></a>
        <div class="sidebar-user text-center">
            <?php if (!empty(Yii::$app->user->identity->userDetail)) { ?>
                <?php $avatar = Yii::$app->user->identity->userDetail->getAvatar() ?>
                <?php if (!$avatar['isDefaultImage']) { ?>
                    <img src="<?= $avatar['src'] ?>" class="img-circle elevation-2" style="height: 90px; width: 90px;" alt="User Image">
                <?php } else { ?>
                    <img class="img-90 rounded-circle" src="<?= $avatar['src'] ?>" style="height: 90px; width: 90px;" alt="">
                <?php } ?>
            <?php } ?>
          <div class="badge-bottom">
                <?php if (Yii::$app->user->identity) { ?>
                    <?php if (Yii::$app->user->identity->isAgent()) { ?>
                        <span class="badge badge-primary"><?= Yii::t('app', 'Агент') ?></span>
                    <?php } else if (Yii::$app->user->identity->isAdmin()) { ?>
                        <span class="badge badge-primary"><?= Yii::t('app', 'Админ') ?></span>
                    <?php } else if (Yii::$app->user->identity->isUser()) { ?>
                        <span class="badge badge-primary"><?= Yii::t('app', 'Турист') ?></span>
                    <?php } else if (Yii::$app->user->identity->isSubAgent()) { ?>
                        <span class="badge badge-primary"><?= Yii::t('app', 'Субагент') ?></span>
                    <?php } ?>
                <?php } ?>
          </div>
          <?php if (!empty(Yii::$app->user->identity->subAgent->agent->userDetail) && Yii::$app->user->identity->isSubAgent()) { ?>
            <p class="mt-1 font-roboto sidebar__name-agent"><?= Yii::t('app', 'Ваш агент') ?> <b>"<?= Yii::$app->user->identity->subAgent->agent->userDetail->getFullName() ?>"</b></p>
          <?php } ?>
          <spa>
            <?php if (Yii::$app->user->identity) { ?>
                <h6 class="mt-3 f-14 f-w-600"><?= Yii::$app->user->identity->isAgent()
                        ? Yii::$app->user->identity->agentContact->legal_name
                        : Yii::$app->user->identity->userDetail->getFullName() ?> </h6>
            <?php } ?>
          </spa>
          <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
            <p class="mb-0 font-roboto"><?= Yii::t('app', 'Активный пользователь') ?></p>
          <?php } ?>
          <ul>
            <li><span><span class="counter"><?php echo $countOrders['all']; ?></span></span>
              <p><?= Yii::t('app', 'Заказов') ?></p>
            </li>
            <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
                <li><span><?php echo UserTransaction::getBalance(Yii::$app->user->identity->id); ?></span>
                    <p><?= Yii::t('app', 'Баланс') ?></p>
                </li>
            <?php } elseif(!empty(Yii::$app->user->identity->subAgent->agent)) { ?>
                <li>
                    <span><?php echo UserTransaction::getBalance(Yii::$app->user->identity->subAgent->agent->id); ?></span>
                    <p><?= Yii::t('app', 'Общий баланс') ?></p>
                </li>
            <?php } ?>
            <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
                <li><span><span class="counter"><?php echo UserTransaction::getBonus(); ?></span></span>
                    <p><?= Yii::t('app', 'Бонусов') ?></p>
                </li>
            <?php } ?>
          </ul>
        </div>
        <?php if (!Yii::$app->user->isGuest) { ?>
            <nav>
            <div class="main-navbar">
                <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                    <div class="mobile-back text-end"><span><?= Yii::t('app', 'Назад') ?></span><i class="fa fa-angle-right ps-2"
                        aria-hidden="true"></i></div>
                    </li>
                    <li class="sidebar-main-title">
                    <div>
                        <h6><?= Yii::t('app', 'Меню') ?></h6>
                    </div>
                    </li>
                    <li class="dropdown">
                    <a class="nav-link menu-title link-nav" href="/user/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-airplay">
                        <path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path>
                        <polygon points="12 15 17 21 7 21 12 15"></polygon>
                        </svg>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Статистика') ?></span>
                    </a>
                    <li class="dropdown">
                        <a class="nav-link menu-title link-nav" href="/user/sales-report">
                            <i class="icofont icofont-listing-box"></i>
                            <div class="according-menu"> </div><span><?= Yii::t('app', 'Отчет по продажам') ?></span>
                        </a>
                    <li class="sidebar-main-title">
                    <div>
                        <h6><?= Yii::t('app', 'Заказы') ?></h6>
                    </div>
                    </li>
                    <li class="dropdown">
                    <a class="nav-link menu-title link-nav" href="/user/requests/">
                        <i class="icofont icofont-ui-copy"></i>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Заказы тура') ?></span>
                        <?php if (Order::getCountStatusIsChanged()) { ?>
                            <span class="pull-right badge badge-primary badge-pill">
                                <?= Order::getCountStatusIsChanged() ?>
                            </span>
                        <?php } ?>
                    </a>
                    </li>
<!--                    <li class="dropdown">-->
<!--                    <a class="nav-link menu-title link-nav" href="/user/excursions/">-->
<!--                        <i class="icofont icofont-globe-alt"></i>-->
<!--                        <div class="according-menu"> </div><span>Заказы экскурсии</span>-->
<!--                        --><?php //if (\common\models\ExcursionRequest::getCountOrderInWorking()) { ?>
<!--                            <span class="pull-right badge badge-primary badge-pill">-->
<!--                                --><?php //= \common\models\ExcursionRequest::getCountOrderInWorking() ?>
<!--                            </span>-->
<!--                        --><?php //} ?>
<!--                    </a>-->
<!--                    </li>-->
                    <li class="dropdown" style="display: none;">
                    <a class="nav-link menu-title link-nav" href="/user/hotels/">
                        <i class="icofont icofont-hotel-alt"></i>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Заказы отеля') ?></span>
                        <?php if (\common\models\hotel\HotelOrder::getCountOrderInWorking()) { ?>
                            <span class="pull-right badge badge-primary badge-pill">
                                <?= \common\models\hotel\HotelOrder::getCountOrderInWorking() ?>
                            </span>
                        <?php } ?>
                    </a>
                    </li>
                    <li class="dropdown" style="display: none;">
                    <a class="nav-link menu-title link-nav" href="/user/visa/">
                        <i class="icofont icofont-contacts"></i>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Заказы визы') ?></span>
                        <?php if (VisaOrder::getCountStatusIsChanged()) { ?>
                            <span class="pull-right badge badge-primary badge-pill">
                                <?= VisaOrder::getCountStatusIsChanged() ?>
                            </span>
                        <?php } ?>
                    </a>
                    </li>
                    <li class="dropdown" style="display: none;">
                    <a class="nav-link menu-title link-nav" href="/user/transfer/">
                        <i class="icofont icofont-car-alt-4"></i>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Заказы трансфера') ?></span>
                        <?php if (TransferOrder::getCountStatusIsChanged()) { ?>
                            <span class="pull-right badge badge-primary badge-pill">
                                <?= TransferOrder::getCountStatusIsChanged() ?>
                            </span>
                        <?php } ?>
                    </a>
                    </li>
                    <li class="dropdown" style="display: none;">
                        <a class="nav-link menu-title link-nav" href="/user/avia/">
                            <i class="icofont icofont-ui-flight"></i>
                            <div class="according-menu"> </div><span><?= Yii::t('app', 'Заказы авиабилетов') ?></span>
                            <?php if (AviaTicketOrder::getCountStatusIsChanged()) { ?>
                                <span class="pull-right badge badge-primary badge-pill">
                                <?= AviaTicketOrder::getCountStatusIsChanged() ?>
                            </span>
                            <?php } ?>
                        </a>
                    </li>
                    <li class="sidebar-main-title">
                    <div>
                        <h6><?= Yii::t('app', 'Финансы') ?></h6>
                    </div>
                    </li>
                    <li class="dropdown">
                    <a class="nav-link menu-title link-nav" href="/user-transaction/">
                        <i class="icofont icofont-money"></i>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Баланс') ?></span>
                    </a>
                    </li>
                    <?php if (Yii::$app->user->identity->isAgent()) { ?>
                        <li class="sidebar-main-title">
                        <div>
                            <h6><?= Yii::t('app', 'Сотрудники') ?></h6>
                        </div>
                        </li>
                        <li class="dropdown">
                        <a class="nav-link menu-title link-nav" href="/sub-agents">
                            <i class="icofont icofont-users-alt-5"></i>
                            <div class="according-menu"> </div><span><?= Yii::t('app', 'Мои сотрудники') ?></span>
                        </a>
                        </li>
                    <?php } ?>
                    <li class="sidebar-main-title">
                    <div>
                        <h6><?= Yii::t('app', 'Быстрый доступ') ?></h6>
                    </div>
                    </li>
                    <?php if (Yii::$app->user->identity->isAgent()) { ?>
                        <!-- <li class="dropdown">
                            <a class="nav-link menu-title link-nav" href="/user/clients/">
                                <i class="icofont icofont-users-alt-5"></i>
                                <div class="according-menu"> </div><span>Мои клиенты</span>
                            </a>
                            </li>
                            <li class="sidebar-main-title">
                            <div>
                                <h6>Личные данные</h6>
                            </div>
                        </li> -->
                    <?php } ?>
                    <li class="dropdown">
                    <a class="nav-link menu-title link-nav" href="/user/settings/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-user-check">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <polyline points="17 11 19 13 23 9"></polyline>
                        </svg>
                        <div class="according-menu"> </div><span><?= Yii::t('app', 'Профиль') ?></span>
                    </a>
                    </li>
<!--                    <li class="dropdown">-->
<!--                    <a class="nav-link menu-title link-nav" href="/userDocs/user-docs/">-->
<!--                        <i class="icofont icofont-law-document"></i>-->
<!--                        <div class="according-menu"> </div><span>Документы</span>-->
<!--                    </a>-->
<!--                    </li>-->
                    <?php if (!Yii::$app->user->identity->isSubAgent()) { ?>
                        <li class="sidebar-main-title">
                        <div>
                            <h6><?= Yii::t('app', 'Бонусные программы') ?></h6>
                        </div>
                        </li>
                        <li class="dropdown">
                        <a class="nav-link menu-title link-nav" href="/user/referral/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <div class="according-menu"> </div><span><?= Yii::t('app', 'Реф. программа') ?></span>
                        </a>
                        </li>
                    <?php } ?>
<!--                    <li class="sidebar-main-title">-->
<!--                    <div>-->
<!--                        <h6>Личный куратор</h6>-->
<!--                    </div>-->
<!--                    </li>-->
<!--                    <li class="dropdown">-->
<!--                    <a class="nav-link menu-title link-nav" href="/user/chat">-->
<!--                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"-->
<!--                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"-->
<!--                        class="feather feather-headphones">-->
<!--                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>-->
<!--                        <path-->
<!--                            d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z">-->
<!--                        </path>-->
<!--                        </svg>-->
<!--                        <div class="according-menu"> </div><span>Поддержка</span>-->
<!--                    </a>-->
<!--                    </li>-->
                </div>
                <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </div>
            </nav>
            <?php } ?>
      </header>
      
<style>
    .dropdown a {
        line-height: 1.5;
    }
</style>