<?php

use frontend\widgets\Loader;
use yii\data\ArrayDataProvider;
use yii\web\View;
use yii\widgets\ListView;
use frontend\widgets\Alert;

use frontend\assets\UserOrderAsset;

UserOrderAsset::register($this);

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */
/* @var $userBalance float */

$user = Yii::$app->user->identity;
$this->title = Yii::t('app', 'Заявки на отель');
$this->params['modals'][] = $this->render('../layouts/mobile-modal/_user-sidebar');
?>

<div class="page-wrapper" id="pageWrapper">
    <div class="page-body-wrapper horizontal-menu">
    <div class="page-body">
        <div class="container-fluid">
          <div class="page-header">
            <div class="row">
              <div class="col-sm-12">
                  <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>
              </div>
              <div class="col-sm-6">
                <h3><?= Yii::t('app', 'Все заказы отелей') ?></h3>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                  <li class="breadcrumb-item"><?= Yii::t('app', 'Отели') ?></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <?php if ($dataProvider && $dataProvider->getCount() > 0) { ?>
            <!-- Container-fluid starts-->
            <div class="container-fluid list-products">
                <div class="row">
                    <!-- Individual column searching (text inputs) Starts-->
                    <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                        <div class="table-responsive product-table">
                            <table class="display" id="other-table">
                            <thead>
                                <tr>
                                <th><?= Yii::t('app', 'Действие') ?></th>
                                <th><?= Yii::t('app', 'Отель | Заезд/Выезд') ?></th>
                                <th><?= Yii::t('app', 'Номер | Время регистраций') ?></th>
                                <th><?= Yii::t('app', 'Информация') ?></th>
                                <th><?= Yii::t('app', 'Цена') ?></th>
                                <th><?= Yii::t('app', 'Статус') ?></th>
                                <th class="hotel__order-id"><?= Yii::t('app', 'Номер заявки') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?= Loader::widget(['id' => 'order-list-view-loader']); ?>
                                <?= ListView::widget([
                                    'dataProvider' => $dataProvider,
                                    'itemView' => 'hotel/_item',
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
                </div>
            </div>
                <!-- Container-fluid Ends-->
            <?php } else { ?>
                <?= $this->render('hotel/not_found') ?>
            <?php } ?>
         </div>
    </div>
</div>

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

    .hotel-slider-1 img:first-child,
    .hotel-slider-2 > p:first-child {
        display: block;
    }

    .popover:not(.bs-popover-end) {
        display: none;
    }
</style>