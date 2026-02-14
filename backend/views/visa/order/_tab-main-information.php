<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\visa\VisaOrder;
use common\models\service\AdditionalService;
use common\models\OrderInvoices;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaOrder */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Роль',
                'value' => function(VisaOrder $model) {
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
                'value' => function (VisaOrder $model) {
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
                'value' => function(VisaOrder $model) {
                    return VisaOrder::getStatuses()[$model->status];
                }
            ],
            [
                'attribute' => 'user_id',
                'label' => 'ФИО',
                'value' => function (VisaOrder $model) {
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
                'value' => function (VisaOrder $model) {
                    return ($model->user ? $model->user->email : '');
                }
            ],
            [
                'attribute' => 'phone',
                'label' => 'Телефон',
                'value' => function (VisaOrder $model) {
                    return ($model->user ? $model->user->userDetail->phone : '');
                }
            ],
            [
                'attribute' => 'country_id',
                'label' => 'Гражданин страны',
                'value' => function (VisaOrder $model) {
                    return ($model->country ? $model->country->title : '');
                }
            ],
            [
                'attribute' => 'visa_view_id',
                'label' => 'Вид визы',
                'value' => function (VisaOrder $model) {
                    return ($model->visaView ? $model->visaView->title : '');
                }
            ],
            'people_count',
            [
                'label' => 'Цена',
                'value' => function(VisaOrder $model) {
                    return Yii::$app->formatter->asCurrency($model->fullPrice, 'USD');
                }
            ],
        ],
    ]) ?>
</div>

<?= \backend\widgets\OrderInvoiceWidget::widget([
    'objectId' => $model->id,
    'type' => OrderInvoices::TYPE_ORDER_VISA,
    'user' => $model->user,
]) ?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Ваучер',
                'format' => 'raw',
                'visible' => in_array($model->status, [VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE]),
                'value' => function (VisaOrder $model) {
                    $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/visa/vouchers/$model->id/voucher.pdf";
                    return Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;']);
                }
            ],
        ],
    ]) ?>
</div>

<?= $this->render('_tabs', ['model' => $model, 'modelAdditionalService' => $modelAdditionalService]) ?>