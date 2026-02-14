<?php

use common\models\City;
use frontend\models\form\UserRequestSearchForm;
use frontend\widgets\Loader;
use yii\data\ArrayDataProvider;
use yii\web\View;
use yii\widgets\ListView;
use frontend\widgets\Alert;

use frontend\assets\UserOrderAsset;

UserOrderAsset::register($this);

/* @var $this View */
/* @var $userRequestSearchForm UserRequestSearchForm */
/* @var $dataProvider ArrayDataProvider */
/* @var $userBalance float */

$this->registerJsFile('@web/js/user/popup-tour/script.js',
['depends' => [\yii\web\JqueryAsset::class]]);

$user = Yii::$app->user->identity;
$this->title = Yii::t('app', 'Заявки на тур');
$this->params['modals'][] = $this->render('../layouts/mobile-modal/_user-sidebar');
$allCities = City::find()->all();
?>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
        <div class="row">
            <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>

            <div class="col-sm-6">
            <h3><?= Yii::t('app', 'Все заказы туров') ?></h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                <li class="breadcrumb-item"><?= Yii::t('app', 'Туры') ?></li>
            </ol>
            </div>
        </div>
        </div>
    </div>
    
    <?php if ($dataProvider && $dataProvider->getCount() > 0) { ?>
        <div class="container-fluid list-products">
            <div class="row">
            <!-- Individual column searching (text inputs) Starts-->
            <div class="col-sm-12">
                <div class="card">
                <div class="card-body">
                    <div class="d-flex" style=" margin-bottom: 15px; ">
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                                data-bs-target=".search"
                                style=" background-color: var(--red-color) !important; border-color: var(--red-color) !important; margin-left: auto; display: block; ">
                            <?= Yii::t('app', 'Поиск по турам') ?>
                        </button>
                        <a href="#" class="clear-table"
                           style=" margin-left: 15px; display: block; padding-top: 5px; color: #d73023; font-weight: 700; display: none;"><?= Yii::t('app', 'Очистить фильтр') ?></a></div>
                    <div class="table-responsive product-table table-tours">
                    <table class="display" id="basic-1">
                        <thead>
                        <tr>
                            <th><?= Yii::t('app', 'Действие') ?></th>
                            <th style="display: none;"><?= Yii::t('app', 'ФИО') ?></th>
                            <th style="display: none;"><?= Yii::t('app', 'Город пребывания') ?></th>
                            <th><?= Yii::t('app', 'Услуга') ?></th>
                            <th><?= Yii::t('app', 'Дата тура/Дней') ?></th>
                            <th><?= Yii::t('app', 'Цена') ?></th>
                            <th><?= Yii::t('app', 'Статус') ?></th>
                            <th class="tour__order-id"><?= Yii::t('app', 'Номер заявки') ?></th>
                        </tr>
                        </thead>
                        <tbody>
                            <?= Loader::widget(['id' => 'order-list-view-loader']); ?>
                            <?= ListView::widget([
                                'dataProvider' => $dataProvider,
                                'itemView' => 'request/_item',
                                'viewParams' => [
                                    'userBalance' => $userBalance
                                ],
                                'options' => [
                                    'class' => 'order-requests',
                                ],
                                'summary' => false,
                            ]); ?>
                        </tbody>
                    </table>
                    </div>
                </div>
                </div>
            </div>
            <!-- Individual column searching (text inputs) Ends-->
            </div>
            <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                    </div>
                </div>
            </div>
            <div class="modal fade search" tabindex="-1" role="dialog"
                 aria-labelledby="chat" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title"><?= Yii::t('app', 'Поиск по турам') ?>
                            </h4>
                            <button class="btn-close" type="button" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="padding-bottom: 25px;">
                            <div class="search">
                                <form id="custom-search-table">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label"><?= Yii::t('app', 'Статус тура') ?></label>
                                            <select class="form-select" id="value__order-status-tour">
                                                <option selected><?= Yii::t('app', 'Активный') ?></option>
                                            </select>
                                            <label class="form-label" style="margin-top: 12px;"><?= Yii::t('app', 'Статус оплаты') ?></label>
                                            <select class="form-select" id="value__order-status">
                                                <option selected="" value=""><?= Yii::t('app', 'Выбрать...') ?></option>
                                                <option><?= Yii::t('app', 'Оплачен') ?></option>
                                                <option><?= Yii::t('app', 'Выполнен') ?></option>
                                                <option><?= Yii::t('app', 'В работе') ?></option>
                                                <option><?= Yii::t('app', 'Ожидает оплату') ?></option>
                                            </select>
                                            <label class="form-label" style="margin-top: 12px;"><?= Yii::t('app', 'Город пребывания') ?></label>
                                            <select class="form-select" id="value__order-city">
                                                <option selected="" value=""><?= Yii::t('app', 'Выбрать...') ?></option>
                                                <?php foreach ($allCities as $city) { ?>
                                                    <option value="<?= $city->title ?>"><?= $city->title ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label"><?= Yii::t('app', 'Номер заявки') ?></label>
                                            <input class="form-control" id="value__order-id" type="text" placeholder="<?= Yii::t('app', 'Указать') ?>">
                                            <label class="form-label" style="margin-top: 12px;"><?= Yii::t('app', 'Фамилия туриста') ?></label>
                                            <input class="form-control" id="value__order-surname" type="text" placeholder="<?= Yii::t('app', 'Указать') ?>">
                                            <button class="btn btn-primary" id="table__search-btn" type="submit"
                                                    style=" background-color: var(--red-color) !important; border-color: var(--red-color) !important; margin-top: 12px; display: block; margin-left: auto; ">
                                                <?= Yii::t('app', 'Начать поиск') ?>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <?= $this->render('request/not_found') ?>
    <?php } ?>

<div id="alert-wrapper" class="position-absolute text-center">
    <div class="container text-left"><?= Alert::widget() ?></div>
</div>

<div id="model-order-conversations"></div>
<div id="model-order-transactions"></div>
<div id="model-documents"></div>

<style>
    #alert-wrapper > div > div > div > div.popup__box-info > div > svg {
        display: none;
    }
    .popupBack .popup__box-info {
        min-width: 100%;
    }
    
    .btn:hover {
      opacity: 0.85;
    }

    .btnPay {
      display: flex;
      align-items: center;
      margin: 1px 0px;
      margin-bottom: 5px;
      width: 174px;
      font-size: 12px !important;
      padding: 12px 12px !important;
      font-weight: 600 !important;
    }

    .btn {
      font-size: 12px !important;
      padding: 8px 12px !important;
      font-weight: 400 !important;
      letter-spacing: 0;
    }

    .popover:not(.bs-popover-end) {
        display: none;
    }
</style>