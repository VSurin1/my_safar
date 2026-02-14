<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\UserTransaction;
use common\models\ExchangeRate;
use frontend\assets\UserBalanceAsset;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelExchangeRate ExchangeRate[] */
/* @var $model UserTransaction */
/* @var $searchModel frontend\models\search\UserTransaction */

UserBalanceAsset::register($this);

$this->title = Yii::t('app', 'Баланс');
$this->params['breadcrumbs'][] = $this->title;
?>

      <div class="page-body">
        <div class="container-fluid">
          <div class="page-header">
            <div class="row">
              <div class="col-sm-12">
                  <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>
              </div>

              <div class="col-sm-6">
                <h3><?= Yii::t('app', 'Мой Баланс') ?></h3>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                  <li class="breadcrumb-item"><?= Yii::t('app', 'Баланс') ?></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid list-products">
          <div class="row">
            <h4><?= Yii::t('app', 'Всего на балансе') ?>:</h4>
            <div class="col-12">
              <div class="pricing-block card text-center" style=" width: 221px; ">
                <div class="pricing-header" style=" height: 105px; ">
                  <div class="price-box"
                    style="bottom: 30px;-webkit-transform: rotate(0deg);transform: rotate(45deg);height: 50px;background-color: transparent;">
                    <div>
                      <h3 style="font-size: 27px;color: var(--red-color);">
                          <?= Yii::$app->formatter->asDecimal(UserTransaction::getBalance(Yii::$app->user->identity->id), 1);?>
                          <span style="font-size: 14px;">COM</span>
                      </h3>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-12">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive product-table">
                  <?php if ($dataProvider && $dataProvider->getCount() > 0) { ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'tableOptions' => ['class' => 'display', 'id' => 'basic-1'],
                        'columns' => [
                            'Дата/Время' => [
                                'attribute' => Yii::t('app', 'Дата/Время'),
                                'value' => function(UserTransaction $model) {
                                    return Yii::$app->formatter->asDate($model->date, 'php:d.m.Y') . ' ' . Yii::t('app', 'в'). ' ' . Yii::$app->formatter->asDate($model->date, 'php:G:i');
                                },
                            ],
                            'ID транзакции' => [
                                'attribute' => Yii::t('app', 'ID транзакции'),
                                'value' => function(UserTransaction $model) {
                                    return $model->id;
                                },
                            ],
                            'Статус' => [
                                'attribute' => Yii::t('app', 'Статус'),
                                'format' => 'raw',
                                'value' => function(UserTransaction $model) {
                                    $class = 'btn-secondary';
                                    $style = 'display: inline-block; padding: 3px 10px; border-radius: 3px;';
                                    if (in_array($model->type, 
                                        [
                                            $model::TYPE_PAID,
                                            $model::TYPE_FREEDOM_PAY_TOUR,
                                            $model::TYPE_FREEDOM_PAY_TRANSFER,
                                            $model::TYPE_FREEDOM_PAY_VISA,
                                            $model::TYPE_FREEDOM_PAY_EXCURSION,
                                            $model::TYPE_FREEDOM_PAY_HOTEL
                                        ]
                                    )) {
                                        $class = 'btn-warning';
                                        $style = 'display: inline-block; padding: 3px 10px; border-radius: 3px;';
                                    } elseif ($model->type == $model::TYPE_REPLENISHED) {
                                        $class = 'btn-success';
                                        $style = 'display: inline-block;padding: 3px 10px;border-radius: 3px;background-color: #1f7822 !important;border-color: #1f7822 !important;';
                                    } elseif ($model->type == $model::TYPE_REFERRAL) {
                                        $class = 'btn-info';
                                        $style = 'display: inline-block;padding: 3px 10px;border-radius: 3px;background-color: #2b902f !important;border-color: #2b902f !important;';
                                    }

                                    return '<div class="'.$class.'" style="'.$style.'">' . $model::getTypes()[$model->type] . '</div>';
                                },
                            ],
                            'Описание' => [
                                'attribute' => Yii::t('app', 'Описание'),
                                'value' => function(UserTransaction $model) {
                                    return $model->desc;
                               },
                            ],
                            'Сумма' => [
                                'attribute' => Yii::t('app', 'Сумма'),
                                'value' => function(UserTransaction $model) {
                                   return Yii::$app->formatter->asCurrency($model->amount, 'KGS');
                               },
                            ],
                        ],
                    ]); ?>
                    <?php } else { ?>
                        <div class="col-sm-12" style=" text-align: center; ">
                            <h3> <?= Yii::t('app', 'Транзакций не найдено') ?></h3>
                            <p class="information-box" style="width: 30%; margin: 18px auto;"><?= Yii::t('app', 'Вы еще не совершали транзакций. Нажмите на кнопку ниже, чтобы перейти к заказам') ?></p>
                                <?= Html::a('<span class="icon-face-smile" style="margin-right: 5px;"></span>'. Yii::t('app', 'Перейти к заказам'), ['site/index'], [
                                    'class' => 'btn btn-success btn-lg',
                                    'style' => 'display: inline-flex; align-items: center;',
                                ]) ?>
                        </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
            <!-- Individual column searching (text inputs) Ends-->
          </div>
        </div>
        <!-- Container-fluid Ends-->
      </div>

      <style>

        .summary {
          display: none;
        }
        .row {
          --bs-gutter-x: 1.5rem;
          --bs-gutter-y: 0;
          display: -webkit-box;
          display: -ms-flexbox;
          display: flex;
          -ms-flex-wrap: wrap;
          flex-wrap: wrap;
          margin-top: calc(var(--bs-gutter-y) * -1);
          margin-right: calc(var(--bs-gutter-x) / -2);
          margin-left: calc(var(--bs-gutter-x) / -2);
        }
        .row > * {
          -ms-flex-negative: 0;
          flex-shrink: 0;
          width: 100%;
          max-width: 100%;
          padding-right: calc(var(--bs-gutter-x) / 2);
          padding-left: calc(var(--bs-gutter-x) / 2);
          margin-top: var(--bs-gutter-y);
        }
        .page-item.active .page-link {
            background-color: #104050;
            border-color: #104050;
        }
        .page-link {
            color: #104050;
        }
      </style>