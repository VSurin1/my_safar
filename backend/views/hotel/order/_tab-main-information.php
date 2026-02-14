<?php

use common\models\hotel\HotelOrder;
use common\models\OrderInvoices;
use yii\widgets\DetailView;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaOrder */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <div class="panel-heading">Заказчик</div>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Роль',
                'value' => function(HotelOrder $model) {
                    if ($model->user->firstRole->description == 'Пользователь') {
                        return 'Турист';
                    } else {
                        return ($model->user->firstRole->description);
                    }
                }
            ],
            [
                'label' => 'Ваш агент',
                'visible' => $model->user->isSubAgent(),
                'value' => function (HotelOrder $model) {
                    $agentFullName = $model->user->subAgent->agent->userDetail->getFullName() ?? '';
                    $agentEmail = $model->user->subAgent->agent->email ?? '';

                    return $agentEmail ? $agentFullName . ' (' . $agentEmail . ')' : '';
                }
            ],
            [
                'label' => 'Статус',
                'contentOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'captionOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'value' => function(HotelOrder $model) {
                    return $model->getStatusName();
                }
            ],
            [
                'attribute' => 'user_id',
                'label' => 'ФИО',
                'value' => function (HotelOrder $model) {
                    if (!empty($model->user->userDetail->full_name)) {
                        return $model->user->userDetail->full_name;
                    } else {
                        return $model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name . ' ' . $model->user->userDetail->middle_name;
                    }
                }
            ],
            [
                'attribute' => 'email',
                'label' => 'E-mail',
                'format' => 'email',
                'value' => function (HotelOrder $model) {
                    return $model->user->email;
                }
            ],
            [
                'attribute' => 'phone',
                'label' => 'Телефон',
                'value' => function (HotelOrder $model) {
                    return $model->user->userDetail->phone;
                }
            ],
        ],
    ]) ?>
</div>

<?= \backend\widgets\OrderInvoiceWidget::widget([
    'objectId' => $model->id,
    'type' => OrderInvoices::TYPE_ORDER_HOTEL,
    'user' => $model->user,
]) ?>

<div class="panel panel-default">
    <div class="panel-heading">Основная информация</div>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'ФИО',
                'value' => function (HotelOrder $model) {
                    return $model->last_name . ' ' . $model->first_name . ' ' . $model->middle_name;
                }
            ],
            'phone_booking',
            [
                'attribute' => 'email_booking',
                'label' => 'E-mail',
                'format' => 'email',
                'value' => function(HotelOrder $model) {
                    return $model->email_booking;
                }
            ],
            [
                'label' => 'Дата заезда',
                'value' => function(HotelOrder $model) {
                    return Yii::$app->formatter->asDate($model->date_from, 'php:d.m.Y');
                }
            ],
            [
                'label' => 'Дата выезда',
                'value' => function(HotelOrder $model) {
                    return Yii::$app->formatter->asDate($model->date_to, 'php:d.m.Y');
                }
            ],
            [
                'label' => 'Цена',
                'value' => function(HotelOrder $model) {
                    return Yii::$app->formatter->asCurrency($model->price, 'USD');
                }
            ],
            [
                'attribute' => 'adults',
                'label' => 'Количество взрослых'
            ],
            [
                'attribute' => 'childrens',
                'label' => 'Количество детей'
            ],
            [
                'attribute' => 'babies',
                'label' => 'Количество младенцев'
            ],
        ],
    ]) ?>
</div>

<?= $this->render('_tabs', ['model' => $model, 'modelAdditionalService' => $modelAdditionalService]) ?>