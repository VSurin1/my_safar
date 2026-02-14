<?php

/* @var $model array */

use common\models\UserTransaction;

$this->title = 'Статистика';
?>

<div class="container-scroller">
    <div class="sidebar sidebar-offcanvas" id="sidebar">
        <?= $this->render('@backend/views/dashboard/dashboard/left') ?>
    </div>

    <div class="container-fluid page-body-wrapper">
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

        <div class="main-panel">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 style="color: #212529;">Топ покупатели</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                                <li class="breadcrumb-item"><a href="/dashboard/dashboard">Панель статистики</a></li>
                                <li class="breadcrumb-item active">Топ покупатели</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="card card-solid">
                    <div class="card-body pb-0">
                        <div class="row">
                            <?php foreach ($model as $item) { ?>
                                <?php
                                    $user = \common\models\User::findOne($item['user_id']);
                                    $countOrder = (int)$user->getCountOrders() + (int)$user->getCountTransfers() + (int)$user->getCountVisaOrder();
                                ?>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                    <div class="card bg-light d-flex flex-fill">
                                        <div class="card-header text-muted border-bottom-0">
                                            <span style=" background: #20c997; color: #ffffff; padding: 3px 12px; border-radius: 16px; "><?= $user->isAgent() ? 'Агент' : 'Клиент' ?></span>
                                        </div>
                                        <div class="card-body card-user-body pt-0">
                                            <div class="row">
                                                <div class="col-7">
                                                    <h2 class="lead"><b><?= $item['full_name'] ?></b></h2>
                                                    <ul class="ml-4 mb-0 fa-ul text-muted">
                                                        <li class="small" style="margin-bottom: 10px;">
                                                            <span class="fa-li">
                                                              <i class="fa fa-folder" aria-hidden="true"></i>
                                                            </span> <b>Заказов:</b> <?= $countOrder ?>
                                                        </li>
                                                        <li class="small" style="margin-bottom: 10px;">
                                                            <span class="fa-li">
                                                              <i class="fa fa-credit-card" aria-hidden="true"></i>
                                                            </span> <b>Баланс:</b> <?= Yii::$app->formatter->asCurrency(UserTransaction::getBalance($item['user_id']), 'USD') ?>
                                                        </li>
                                                        <li class="small" style="margin-bottom: 10px;">
                                                            <span class="fa-li">
                                                              <i class="fa fa-envelope" aria-hidden="true"></i>
                                                            </span> <b>Почта:</b> <?= $item['email'] ?>
                                                        </li>
                                                        <li class="small" style="margin-bottom: 10px;">
                                                            <span class="fa-li">
                                                              <i class="fa fa-phone" aria-hidden="true"></i>
                                                            </span> <b>Телефон:</b>  <?= $item['phone'] ?>
                                                        </li>
                                                        <li class="small" style="margin-bottom: 10px;">
                                                            <span class="fa-li">
                                                              <i class="fa fa-flag" aria-hidden="true"></i>
                                                            </span> <b>Регистрация:</b> <?= date('d-m-Y', $item['created_at']) ?>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="col-5 text-center">
                                                    <?php $img = Yii::$app->params['frontSite'] . '/uploads/users/' . $item['img']; ?>

                                                    <?php if (!empty($item['img']) && file_exists(Yii::getAlias('@frontend') . '/web/uploads/users/' . $item['img'])) { ?>
                                                        <img src="<?= $img ?>" alt="user-avatar" class="user-img img-circle img-fluid">
                                                    <?php } else { ?>
                                                        <img src="<?= Yii::$app->params['frontSite'] ?>/img/icons/default_man.png" alt="user-avatar" class="user-img img-circle img-fluid">
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="text-right">
                                                <div class="small" style="color: #329678;font-size: 16px;">
                                                    <span class="fa-li">
                                                    </span> <b><span style="margin-right: 1px;">Сделано заказов на сумму:</span> <?= Yii::$app->formatter->asCurrency($item['sum'], 'USD') ?> </b>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </section>

            <footer class="footer"></footer>
        </div>
    </div>
</div>

<style>
    .content {
        width: 100%;
    }
    .content-header {
        margin-bottom: -10px;
    }
    .content > .card.card-solid {
        background-color: #fff;
    }
    .content > .card .card-body {
        padding: 1.25rem !important;
    }
    .card-body {
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0,0,0,.125);
        border-radius: 0.25rem;
    }
    .card {
        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
        margin-bottom: 1rem;
    }
    .lead {
        color: #212529;
    }
    .card-user-body ul > li > b,
    .card-user-body ul > li > span > i {
        color: #6c757d;
    }
    .card-user-body ul > li {
        color: #6c757d;
    }

    .card-user-body .user-img {
        border-radius: 50%;
        width: 125px;
        height: 125px;
        object-fit: cover;
    }
</style>