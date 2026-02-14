<?php

use yii\widgets\DetailView;
use common\models\avia\AviaTicketOrder;
use common\models\service\AdditionalService;
use common\models\avia\AviaTicketOrderTourist;

/* @var $model AviaTicketOrder */
/* @var $modelAdditionalService AdditionalService */
?>

<ul class="nav nav-tabs" role="tablist">
    <?php foreach ($model->aviaTicketOrderTourists as $key => $tourist) { ?>
        <li class="nav-item <?php echo ($key == 0) ? 'active' : '' ?>">
            <a class="nav-link <?php echo ($key == 0) ? 'active' : '' ?>" data-toggle="tab" href="#link-<?= $key ?>" role="tab">Турист <?= $key + 1 ?></a>
        </li>
    <?php } ?>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#link-add_service" role="tab">Дополнительные услуги</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#note" role="tab">Примечание к заявке</a>
    </li>
</ul>

<div class="tab-content mt-3 mb-5">
    <?php foreach ($model->aviaTicketOrderTourists as $key => $tourist) { ?>
        <div class="tab-pane fade <?php echo ($key == 0) ? ' active in' : '' ?>" id="link-<?= $key ?>" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?= DetailView::widget([
                            'model' => $tourist,
                            'attributes' => [
                                [
                                    'label' => 'Этот клиент указан как основной для этого заказа',
                                    'captionOptions' => [
                                        'class' => 'bg-blue'
                                    ],
                                    'contentOptions' => [
                                        'class' => 'bg-blue'
                                    ],
                                    'format' => 'raw',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return "";
                                    },
                                ],
                                [
                                    'attribute' => 'person_category',
                                    'label' => 'Индивид',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->person_category;
                                    }
                                ],
                                [
                                    'attribute' => 'gender',
                                    'label' => 'Пол',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->gender == 1 ? 'Мужской' : 'Женский';
                                    }
                                ],
                                [
                                    'attribute' => 'last_name',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->last_name;
                                    }
                                ],
                                [
                                    'attribute' => 'first_name',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->first_name;
                                    }
                                ],
                                [
                                    'attribute' => 'date_of_birth',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return Yii::$app->formatter->asDateTime($model->date_of_birth, 'php:d.m.Y');
                                    }
                                ],
                                'email',
                                [
                                    'attribute' => 'phone',
                                    'label' => 'Телефон',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->phone;
                                    }
                                ],
                                [
                                    'attribute' => 'nationality',
                                    'label' => 'Гражданство',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->countryName;
                                    }
                                ],
                                [
                                    'attribute' => 'type_of_document',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->type_of_document ? 'Паспорт' : '';
                                    }
                                ],
                                [
                                    'attribute' => 'passport_series',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->passport_series;
                                    }
                                ],
                                [
                                    'attribute' => 'passport_number',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->passport_number;
                                    }
                                ],
                                [
                                    'attribute' => 'passport_validity_period',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return Yii::$app->formatter->asDateTime($model->passport_validity_period, 'php:d.m.Y');
                                    }
                                ],
                                [
                                    'attribute' => 'passport_date_issue',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return Yii::$app->formatter->asDateTime($model->passport_date_issue, 'php:d.m.Y');
                                    }
                                ],
                                [
                                    'attribute' => 'passport_scan',
                                    'format' => 'raw',
                                    'value' => function (AviaTicketOrderTourist $model) {
                                        return $model->passport_scan
                                            ?
                                            '<img src="'.Yii::$app->params['passport_site_url'].'/uploads/avia/passports/'.$model->avia_ticket_order_id .'/'.$model->passport_scan.'" width="100" style="margin-right: 15px">'
                                            : '';
                                    }
                                ],
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="tab-pane fade" id="link-add_service" role="tabpanel">
        <?= $this->render('@backend/views/common/services/additional-services/order-info', [
                'type' => 'avia', 'orderId' => $model->id, 'modelAdditionalService' => $modelAdditionalService,
        ]) ?>
    </div>
    <div class="tab-pane fade" id="note" role="tabpanel">
        <?php if (!empty($model['note'])) { ?>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                'note'
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
