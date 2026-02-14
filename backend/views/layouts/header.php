<?php

use common\models\api\Token;
use yii\helpers\Html;
use yii\httpclient\Client;
use backend\widgets\ApiData;

/* @var $this \yii\web\View */
/* @var $content string */
$apiDataWidget = new ApiData();
$apiDataWidget->init();
$data = $apiDataWidget->apiData ?? null;
?>

<header class="main-header">
    <?= Html::a('<span class="logo-mini">Админ панель</span><span class="logo-lg">Админ панель</span>', Yii::$app->homeUrl, ['class' => 'logo']) ?>
    <nav class="navbar navbar-static-top main-admin-navbar" role="navigation">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <?php if(!empty($data)) { ?>
            <ul class="navbar-nav ml-auto new-nav">
                <a href="/support/messenger/index" class="navbar-support" style="
                    color: #3d3d3d;
                    padding: 6px 18px;
                    background-color: rgb(177 177 177 / 10%);
                    border: 1px solid #e9e9e9;
                    margin-right: 15px;
                    display: none !important;
                ">
                    <i class="far fa-comments"></i>
                    Поддержка
                </a>
                <a href="https://docs.wts.online" class="navbar-support documentation-btn hidden" target="_blank">
                    <i class="far">📃</i>
                    Документация по сервису
                </a>
                <a href="/subscription/index" class="navbar-support hidden">
                    <i class="far fa-star"></i>
                    Ваш тарифный план
                </a>
                <li class="nav-item dropdown hidden">
                    <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="far fa-comments"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-notifications" style="left: inherit; right: 0px;">
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <p class="text-center">Здесь будут сообщения</p>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">Отметить прочитаным</a>
                    </div>
                </li>
                <li class="nav-item dropdown hidden">
                    <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">2</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-notifications" style="left: inherit; right: 0px;">
                        <span class="dropdown-item dropdown-header">0 Уведомлений</span>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">Отметить прочитаным</a>
                    </div>
                </li>
                <?php if ($data['subscriptionPlan']['days'] <= 2) { ?>
                    <li class="nav-item dropdown nav-progress-link">
                        <a class="nav-link row" style="display: flex; align-items: center;" data-toggle="dropdown" href="#">
                            <div class="progress progress-xs progress-striped active" style="width: 100px;margin-right: 12px;">
                                <div class="progress-bar bg-danger" style="width: 10%"></div>
                            </div>
                            <span class="badge bg-danger"><?= $data['subscriptionPlan']['days'] ?> день</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <div class="card card-outline" style="margin-bottom: 0px; border-top: 3px solid #dc3545;">
                                <div class="card-header">
                                    <h3 class="card-title">Статус подписки</h3>
                                </div>
                                <div class="card-body">
                                    Остался <span
                                            style=" background: #dc3545; color: #fff; border-radius: 15px; padding: 3px 10px; padding-bottom: 4px; font-size: 12.9px; margin: 0px 4px;"><?= $data['subscriptionPlan']['days'] ?> день</span>активной
                                    подписки
                                    <a href="/subscription/index" id="extend-button" class="btn btn-block btn-success btn-sm" style="margin-top: 15px;">
                                        Продлить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php } else if ($data['subscriptionPlan']['days'] <= 6) { ?>
                    <li class="nav-item dropdown nav-progress-link">
                        <a class="nav-link row" style="display: flex; align-items: center;" data-toggle="dropdown" href="#">
                            <div class="progress progress-xs progress-striped active" style="width: 100px;margin-right: 12px;">
                                <div class="progress-bar bg-success" style="width: 30%"></div>
                            </div>
                            <span class="badge bg-success"><?= $data['subscriptionPlan']['days'] ?> дней</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <div class="card card-outline card-success" style="margin-bottom: 0px">
                                <div class="card-header">
                                    <h3 class="card-title">Статус подписки</h3>
                                </div>
                                <div class="card-body">
                                    Осталось <span
                                            style=" background: #28a745; color: #fff; border-radius: 15px; padding: 3px 10px; padding-bottom: 4px; font-size: 12.9px; margin: 0px 4px;"><?= $data['subscriptionPlan']['days'] ?> дней</span>активной
                                    подписки
                                    <a href="/subscription/index" id="extend-button" class="btn btn-block btn-success btn-sm" style="margin-top: 15px;">
                                        Продлить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php } else if ($data['subscriptionPlan']['days'] > 6) { ?>
                    <li class="nav-item dropdown">
                        <div class="nav-link-box" data-toggle="dropdown">
                            <a class="nav-link row"
                               style="display: flex;align-items: center;background: #28a745;border-radius: 50%;width: 32px;height: 31px;justify-content: center;margin-left: 10px;margin-right: 8px;"
                               href="#"> <i class="fas fa-user bg-green" style=" font-size: 15px; "></i> </a>
                            <div class="nav-link-box-union">
                                <span class="nav-link-box-title">Статус подписки</span>
                                <span class="nav-link-box-description">
                                    <span class="hidden"><?= $data['subscriptionPlan']['days'] ?> дней</span>
                                    <span>Акетивная</span>
                                </span>
                            </div>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-subscription hidden">
                                <div class="card card-outline card-success" style="margin-bottom: 0px">
                                    <div class="card-header">
                                        <h3 class="card-title">Статус подписки</h3>
                                    </div>
                                    <div class="card-body">
                                        Осталось <span
                                                style=" background: #28a745; color: #fff; border-radius: 15px; padding: 3px 10px; padding-bottom: 4px; font-size: 12.9px; margin: 0px 4px; margin-left: 1px;"><?= $data['subscriptionPlan']['days'] ?> дней</span>активной
                                        подписки
                                        <a href="/subscription/index" id="extend-button" class="btn btn-block btn-success btn-sm"
                                           style="margin-top: 15px;">
                                            Продлить
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('extend-button').addEventListener('click', function(event) {
            event.stopPropagation();
        });
    });
</script>