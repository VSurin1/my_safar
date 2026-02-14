<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\InstallmentOrder;

$this->title = 'Заказ рассрочки: ' . $modelInstallmentRequest->name_tour;
$this->params['breadcrumbs'][] = ['label' => 'Рассрочка - Заказы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Заказчик</div>
                <?= DetailView::widget([
                    'model' => $modelInstallmentRequest,
                    'options' => ['class' => 'table table-striped table-bordered detail-view panel-body'],
                    'attributes' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID заказа'
                        ],
                        [
                            'label' => 'Роль',
                            'value' => function (InstallmentOrder $model) {
                                if ($model->full_name == null) {
                                    return 'Турист';
                                } else {
                                    return 'Агент';
                                }
                            }
                        ],
                        [
                            'label' => 'ФИО или Компания',
                            'value' => function (InstallmentOrder $model) {
                                if ($model->full_name == null) {
                                    return $model->last_name . ' ' . $model->first_name;
                                } else {
                                    return $model->full_name;
                                }
                            }
                        ],
                        'phone',
                        'email',
                        'name_tour',
                        'sum_installment',
                        'price_tour',
                        'months_installment',
                        [
                            'attribute' => 'passport_photo',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return $model->passport_photo
                                    ?
                                        '                                                    
                                            <img src="'.Yii::$app->params['passport_site_url'].'/uploads/installment/'.$model->id . '/' .$model->passport_photo.'" width="100" style="margin-right: 15px">
                                        '
                                    : '';
                            }
                        ],
                    ],
                ]) ?>
            </div>

        </div>
    </div>
</div>
