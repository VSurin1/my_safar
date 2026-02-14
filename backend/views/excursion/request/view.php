<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\ExcursionRequest;

/* @var $this yii\web\View */
/* @var $modelExcursionRequest common\models\ExcursionRequest */

$this->title = 'Заказ экскурсии: ' . $modelExcursionRequest->excursion->title;
$this->params['breadcrumbs'][] = ['label' => 'Экскурсии - Заказы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($modelExcursionRequest->status == $modelExcursionRequest::STATUS_WAIT_MODERATOR ) { ?>
        <p>
            <?= Html::a('Подтвердить', ['excursion/request-confirm', 'id' => $modelExcursionRequest->id], [
                'class' => 'btn btn-primary',
                'data' => [
                    'confirm' => 'Вы уверены что хотите подтвердить бронь?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php } ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Заказчик</div>
                <?= DetailView::widget([
                    'model' => $modelExcursionRequest,
                    'options' => ['class' => 'table table-striped table-bordered detail-view panel-body'],
                    'attributes' => [
                        'id',
                        [
                            'label' => 'Роль',
                            'value' => function(ExcursionRequest $model) {
                                if ($model->user->firstRole->description == 'Пользователь') {
                                    return 'Турист';
                                } else {
                                    return ($model->user->firstRole->description);
                                }
                            }
                        ],
                        [
                            'label' => 'Статус',
                            'contentOptions' => [
                                'class' => ($modelExcursionRequest->status == $modelExcursionRequest::STATUS_PAID) ? 'bg-green' : ''
                            ],
                            'captionOptions' => [
                                'class' => ($modelExcursionRequest->status == $modelExcursionRequest::STATUS_PAID) ? 'bg-green' : ''
                            ],
                            'value' => function(ExcursionRequest $model) {
                                return $model->getStatuses($model->status);
                            }
                        ],
                        [
                            'attribute' => 'user_id',
                            'label' => 'ФИО',
                            'value' => function (ExcursionRequest $model) {
                                if (!empty($model->user->userDetail->full_name)) {
                                    return $model->user->userDetail->full_name;
                                } else {
                                    return $model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name . ' ' . $model->user->userDetail->middle_name;
                                }
                            }
                        ],
                        [
                            'attribute' => 'phone',
                            'label' => 'Телефон',
                            'value' => function (ExcursionRequest $model) {
                               return $model->user->userDetail->phone;
                            }
                        ],
                        [
                            'attribute' => 'email',
                            'label' => 'E-mail',
                            'format' => 'email',
                            'value' => function (ExcursionRequest $model) {
                                return ($model->user ? $model->user->email : '');
                            }
                        ],
                    ],
                ]) ?>
            </div>

            <div class="panel panel-default">
                <?= DetailView::widget([
                    'model' => $modelExcursionRequest,
                    'attributes' => [
                        [
                            'label' => 'Ваучер',
                            'format' => 'raw',
                            'visible' => in_array($modelExcursionRequest->status, [ExcursionRequest::STATUS_PAID, ExcursionRequest::STATUS_DONE]),
                            'value' => function (ExcursionRequest $model) {
                                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/excursion/vouchers/$model->id/voucher.pdf";
                                return Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;']);
                            }
                        ],
                    ],
                ]) ?>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">Основная информация</div>
                <?= DetailView::widget([
                    'model' => $modelExcursionRequest,
                    'options' => ['class' => 'table table-striped table-bordered detail-view panel-body'],
                    'attributes' => [
                        [
                            'attribute' => 'excursion.title',
                            'label' => 'Название экскурсии'
                        ],
                        'users',
                        'email',
                        'phone',
                        [
                            'attribute' => 'date',
                            'label' => 'Дата',
                            'value' => function (ExcursionRequest $model) {
                                $formattedDate = Yii::$app->formatter->asDate($model->date, 'php:d.m.Y');
                                $timePart = date('H:i:s', strtotime($model->date));
                                return $formattedDate . ' ' . $timePart;
                            },
                            
                        ],
                        [
                            'label' => 'Цена',
                            'value' => function (ExcursionRequest $model) {
                                $priceExcursion = '$' . $model->excursion->getPriceByDate($model->date, false);
                                if ($model->excursion->getDiscount()) {
                                    $priceExcursion .= ' (Скидка ' . $model->excursion->getDiscount(true) . ')';
                                }
                                return $priceExcursion;
                            },
                        ],
                    ],
                ]) ?>
            </div>
        </div>
    </div>
</div>
