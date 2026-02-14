<?php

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

$user = Yii::$app->user->identity;
$this->title = 'Заявки на экскурсию';
$this->params['modals'][] = $this->render('../layouts/mobile-modal/_user-sidebar');
?>

<!-- Page Sidebar Ends-->
<div class="page-body">
  <div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Все заказы экскурсий</h3>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Главная</a></li>
            <li class="breadcrumb-item">Экскурсии</li>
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
              <table class="display" id="basic-1">
                <thead>
                  <tr>
                    <th class="excursion__order-id">ID</th>
                    <th>Фото/Дата экскурсии</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Статус</th>
                    <th>Действие</th>
                  </tr>
                </thead>
                <tbody>
                    <?= Loader::widget(['id' => 'transfer-list-view-loader']); ?>
                    <?= ListView::widget([
                        'dataProvider' => $dataProvider,
                        'itemView' => 'excursion/_item',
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
  </div>
  <!-- Container-fluid Ends-->
  <?php } else { ?>
      <?= $this->render('excursion/not_found') ?>
  <?php } ?>
</div>

<div id="alert-wrapper" class="position-absolute text-center">
    <div class="container text-left"><?= Alert::widget() ?></div>
</div>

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
</style>