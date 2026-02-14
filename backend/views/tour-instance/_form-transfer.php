<?php
/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */

/* @var $transferModels common\models\TourCoreTransferRoute[] */

use common\models\TourTransfer;
use kartik\grid\GridView;
use yii\bootstrap\Html;
use yii\data\ArrayDataProvider;
?>
<div class="col-lg-3">
    <div class="panel panel-default">
        <div class="panel-heading">Трансфер</div>
        <?= GridView::widget([
            'layout' => "{items}",
            'tableOptions' => ['class' => 'panel-body'],
            'dataProvider' => new ArrayDataProvider([
                'allModels' => $transferModels,
                'pagination' => false,
            ]),
            'columns' => [
                [
                    'attribute' => 'type',
                    'value' => 'transfer.transferType.title'
                ],
                [
                    'attribute' => 'transfer_id',
                    'value' => function (TourTransfer $model) {
                        return Html::a($model->transfer->from->title . ' - ' . $model->transfer->to->title, ['transfer/view', 'id' => $model->transfer->from->id, 'type' => $model->transfer->fromType], ['target' => '_blank']);
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'dateStr',
                    'contentOptions' => function (TourTransfer $model) {
                        return [
                            'class' => 'dep-date',
                            'data-r-date-in-day' => $model->tourCoreTransferRoute->relative_date_in_day,
                        ];
                    },
                ],
                'time',
            ],
        ]) ?>
    </div>
</div>