<?php

use common\models\OrderInvoices;
use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\transfer\TransferOrder;
use common\models\transfer\TransferOrderFile;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferOrder */
/* @var $modelTransferOrderFile TransferOrderFile */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Роль',
                'value' => function(TransferOrder $model) {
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
                'format' => 'raw',
                'value' => function (TransferOrder $model) {
                    if (empty($model->user->subAgent->agent)) {
                        return null;
                    }

                    $agentFullName = $model->user->subAgent->agent->userDetail->getFullName() ?? '';
                    $agentEmail = $model->user->subAgent->agent->email ?? '';

                    return $agentEmail ? '<strong>' . $agentFullName . ' (' . $agentEmail . ')' . '</strong>' : '';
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
                'value' => function(TransferOrder $model) {
                    return TransferOrder::getStatuses()[$model->status];
                }
            ],
            [
                'attribute' => 'user_id',
                'label' => 'ФИО',
                'value' => function (TransferOrder $model) {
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
                'value' => function (TransferOrder $model) {
                    return ($model->user ? $model->user->email : '');
                }
            ],
            'phone',
            [
                'attribute' => 'from_city',
                'label' => 'Город',
                'value' => function (TransferOrder $model) {
                    return ($model->fromCity ? $model->fromCity->title : '');
                }
            ],
            [
                'label' => 'Маршрут',
                'value' => function (TransferOrder $model) {
                    return $model->transferRoute->place_departure . ' - ' . $model->transferRoute->place_arrival;
                }
            ],
            [
                'attribute' => 'transfer_id',
                'label' => 'Вид трансфера',
                'value' => function (TransferOrder $model) {
                    return ($model->transfer ? $model->transfer->title : '');
                }
            ],
            [
                'attribute' => 'price',
                'label' => 'Цена',
                'value' => function (TransferOrder $model) {
                    return '$' . $model->fullPrice;
                }
            ],
            'count_people',
        ],
    ]) ?>
</div>

<?= \backend\widgets\OrderInvoiceWidget::widget([
    'objectId' => $model->id,
    'type' => OrderInvoices::TYPE_ORDER_TRANSFER,
    'user' => $model->user,
]) ?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'last_name',
            'first_name',
            [
                'attribute' => 'phone',
                'label' => 'Мобильный телефон',
                'value' => function (TransferOrder $model) {
                    return $model->phone;
                }
            ],
            'whatsapp',
            [
                'attribute' => 'date_arrival',
                'value' => function (TransferOrder $model) {
                    $dateTime = new DateTime($model->date_arrival);

                    $date = $dateTime->format('d.m.Y');
                    $time = $dateTime->format('H:i:s');

                    return $date . ' ' . $time;
                }
            ],
            'flight_number',
            'terminal_number',
            [
                'label' => 'Дата и время вылета',
                'visible' => $model->return_flight == 1,
                'value' => function (TransferOrder $model) {
                    return Yii::$app->formatter->asDate($model->date_of_departure, 'php:d.m.Y') . ' ' . $model->time_of_departure;
                }
            ],
            [
                'attribute' => 'flight_number_of_departure',
                'visible' => $model->return_flight == 1,
                'value' => function (TransferOrder $model) {
                    return $model->flight_number_of_departure;
                }
            ],
            [
                'attribute' => 'terminal_number_of_departure',
                'visible' => $model->return_flight == 1,
                'value' => function (TransferOrder $model) {
                    return $model->terminal_number_of_departure;
                }
            ],
        ],
    ]) ?>
</div>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Ваучер',
                'format' => 'raw',
                'visible' => in_array($model->status, [TransferOrder::STATUS_PAID, TransferOrder::STATUS_DONE]),
                'value' => function (TransferOrder $model) {
                    $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/transfer/vouchers/$model->id/voucher.pdf";
                    return Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;']);
                }
            ],
        ],
    ]) ?>
</div>

<div class="panel panel-default">
    <h4 style="padding: 5px 8px">Дополнительные услуги</h4>
    <?= $this->render('@backend/views/common/services/additional-services/order-info', [
        'type' => 'transfer', 'orderId' => $model->id, 'modelAdditionalService' => $modelAdditionalService,
    ]) ?>
</div>