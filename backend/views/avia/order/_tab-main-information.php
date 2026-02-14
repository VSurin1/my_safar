<?php

use common\models\OrderInvoices;
use yii\widgets\DetailView;
use common\models\avia\AviaTicketOrder;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model AviaTicketOrder */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Статус',
                'contentOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'captionOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'value' => function(AviaTicketOrder $model) {
                    return AviaTicketOrder::getStatuses()[$model->status];
                }
            ],
            [
                'label' => 'Роль',
                'value' => function(AviaTicketOrder $model) {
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
                'value' => function (AviaTicketOrder $model) {
                    if (empty($model->user->subAgent->agent)) {
                        return null;
                    }

                    $agentFullName = $model->user->subAgent->agent->userDetail->getFullName() ?? '';
                    $agentEmail = $model->user->subAgent->agent->email ?? '';

                    return $agentEmail ? '<strong>' . $agentFullName . ' (' . $agentEmail . ')' . '</strong>' : '';
                }
            ],
            [
                'attribute' => 'user_id',
                'label' => 'ФИО',
                'value' => function (AviaTicketOrder $model) {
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
                'value' => function (AviaTicketOrder $model) {
                    return ($model->user ? $model->user->email : '');
                }
            ],
        ],
    ]) ?>
</div>

<?= \backend\widgets\OrderInvoiceWidget::widget([
    'objectId' => $model->id,
    'type' => OrderInvoices::TYPE_ORDER_AVIA,
    'user' => $model->user,
]) ?>

<?= $this->render('_tourists', ['model' => $model, 'modelAdditionalService' => $modelAdditionalService]) ?>