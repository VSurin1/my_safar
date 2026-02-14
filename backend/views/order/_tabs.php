<?php

use yii\widgets\DetailView;
use common\models\OrderTourist;
use common\models\service\AdditionalService;
use yii\helpers\Url;
use yii\helpers\Html;

/* @var $model common\models\Order */
/* @var $modelAdditionalService AdditionalService */
?>

<ul class="nav nav-tabs" role="tablist">
    <?php foreach ($model->orderTourist as $key => $tourist) { ?>
        <li class="nav-item <?php echo ($key == 0) ? 'active' : '' ?>">
            <a class="nav-link <?php echo ($key == 0) ? 'active' : '' ?>" data-toggle="tab" href="#link-<?= $key ?>" role="tab">
                <?= $tourist->first_name ?>
            </a>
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
    <?php foreach ($model->orderTourist as $key => $tourist) { ?>
        <?php
            $urlUpdateOrderTourist = Url::to(['order/update-order-tourist', 'id' => $tourist->id]);
            $fieldsInitTourist = json_encode([
                'gender' => $tourist->gender == 1 ? 'Мужской' : 'Женский',
                'first_name' => $tourist->first_name,
                'last_name' => $tourist->last_name,
                'date_of_birth' => $tourist->date_of_birth,
                'email' => $tourist->email,
                'phone' => $tourist->phone,
                'nationality' => $tourist->countryName,
                'type_of_document' => $tourist->type_of_document ? 'Паспорт' : '',
                'passport_number' => $tourist->passport_number,
                'passport_validity_period' => $tourist->passport_validity_period,
            ], JSON_UNESCAPED_UNICODE);
        ?>

        <div class="tab-pane fade <?php echo ($key == 0) ? ' active in' : '' ?>" id="link-<?= $key ?>" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div
                            class="col-12 tab-pane fade in border p-3 rounded"
                            id="link-<?= $key ?>"
                            role="tabpanel"
                            x-data='editableFields(<?= Html::encode($fieldsInitTourist) ?>, "<?= $urlUpdateOrderTourist ?>", "<?= Yii::$app->request->csrfToken ?>")'
                    >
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
                                    'visible' => $tourist->tourist_count > 0,
                                    'value' => function (OrderTourist $model) {
                                        return "";
                                    },
                                ],
                                [
                                    'label' => 'Количество туристов',
                                    'format' => 'raw',
                                    'visible' => $tourist->tourist_count > 0,
                                    'value' => function (OrderTourist $model) {
                                        return $model->tourist_count;
                                    }
                                ],
                                [
                                    'attribute' => 'person_category',
                                    'label' => 'Индивид',
                                    'value' => function (OrderTourist $model) {
                                        return $model->person_category;
                                    }
                                ],
                                [
                                    'attribute' => 'gender',
                                    'label' => 'Пол',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'gender',
                                            'inputType' => 'select',
                                            'options' => ['1' => 'Мужской', '2' => 'Женский'],
                                        ]);
                                    },
                                ],
                                [
                                    'attribute' => 'last_name',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'last_name',
                                            'inputType' => 'text'
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'first_name',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'first_name',
                                            'inputType' => 'text'
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'date_of_birth',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'date_of_birth',
                                            'inputType' => 'date',
                                            'dateFormat' => 'd.m.Y'
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'email',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'email',
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'phone',
                                    'label' => 'Телефон',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'phone',
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'nationality',
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'nationality',
                                            'inputType' => 'select',
                                            'options' => \common\models\Country::getSortedCountries()
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'not_document',
                                    'label' => 'Паспорт',
                                    'format' => 'raw',
                                    'visible' => $tourist->not_document > 0,
                                    'value' => function () {
                                        return "<span style='color: red;'>". "Клиенту необходимо загрузить паспорт" ."</span>";
                                    }
                                ],
                                [
                                    'attribute' => 'type_of_document',
                                    'visible' => $tourist->not_document == 0,
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'type_of_document',
                                            'inputType' => 'select',
                                            'options' => ['1' => 'Паспорт'],
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'passport_number',
                                    'visible' => $tourist->not_document == 0,
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'passport_number',
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'passport_validity_period',
                                    'visible' => $tourist->not_document == 0,
                                    'format' => 'raw',
                                    'value' => function () {
                                        return $this->render('/components/forms/edit-inline-field', [
                                            'fieldName' => 'passport_validity_period',
                                            'inputType' => 'date',
                                            'dateFormat' => 'd.m.Y'
                                        ]);
                                    }
                                ],
                                [
                                    'attribute' => 'passport_scan',
                                    'visible' => $tourist->not_document == 0,
                                    'format' => 'raw',
                                    'value' => function (OrderTourist $model) {
                                        return $model->passport_scan
                                            ?
                                                '                                                    
                                                    <img src="'.Yii::$app->params['passport_site_url'].'/uploads/passports/'.$model->order_id .'/'.$model->passport_scan.'" width="100" style="margin-right: 15px">                                                    
                                                    <a 
                                                        href="/order/image-download/?file='.$model->order_id.'/'.$model->passport_scan.'"                                                         
                                                        class="btn btn-success"
                                                    >Загрузить паспорт</a>
                                                '
                                            : '';
                                    }
                                ],
                                /* [
                                    'attribute' => 'photo',
                                    'format' => 'raw',
                                    'value' => function (OrderTourist $model) {
                                        return $model->photo
                                            ?
                                            '                                                    
                                                    <img src="'.Yii::$app->params['passport_site_url'].'/uploads/passports/'.$model->order_id .'/'.$model->photo.'" width="100" style="margin-right: 15px">                                                    
                                                    <a 
                                                        href="/order/image-download/?file='.$model->order_id.'/'.$model->photo.'"                                                         
                                                        class="btn btn-success"
                                                    >Загрузить фото</a>
                                                '
                                            : '';
                                    }
                                ], */
                                /* 'comment', */
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="tab-pane fade" id="link-add_service" role="tabpanel">
        <?= $this->render('@backend/views/common/services/additional-services/order-info', [
                'type' => 'tour', 'orderId' => $model->id, 'modelAdditionalService' => $modelAdditionalService,
                'modelOrder' => $model,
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
        <?php if (!empty($model->orderNote)) { ?>
            <div class="panel panel-default">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        [
                            'label' => 'Услуги под запрос',
                            'format' => 'raw',
                            'value' => function ($model) {
                                $result = '';

                                foreach ($model->orderNote as $key => $item) {
                                    $result .= $key+1 . '. ' . $item->note . '<br>';
                                }

                                return $result;
                            },
                        ],
                    ],
                ]) ?>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .tab-pane table th:first-child {
        width: 30%
    }
</style>