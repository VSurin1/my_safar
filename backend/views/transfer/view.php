<?php

use common\models\Transfer;
use common\models\TransferStation;
use common\models\TransferType;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TransferStation */
/* @var $searchModel backend\models\search\Transfer */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$transferTypes = TransferType::getArrayForDropdown();
?>
<div class="transfer-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id, 'type' => $model->type], ['class' => 'btn btn-primary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            [
                'attribute' => 'city_id',
                'value' => function (TransferStation $model) {
                    return $model->type == TransferStation::TYPE_HOTEL ?
                        ($model->city ? $model->city->name : null) : ($model->city ? $model->city->title : null);
                },
            ],
            [
                'attribute' => 'type',
                'value' => function (TransferStation $model) {
                    return $model->strType;
                },
            ],
        ],
    ]) ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'transfer_type_id',
                'value' => function (Transfer $model) use ($transferTypes) {
                    return $transferTypes[$model->transfer_type_id];
                },
                'filter' => $transferTypes,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
            ],
            [
                'attribute' => 'from',
                'value' => function (Transfer $model) {
                    return TransferStation::getTypes($model->fromType) . ' ' . $model->from->title;
                }
            ],
            [
                'attribute' => 'to',
                'value' => function (Transfer $model) {
                    return TransferStation::getTypes($model->toType) . ' ' . Html::a($model->to->title, ['view', 'id' => $model->to->id, 'type' => $model->toType]);
                },
                'format' => 'raw'
            ],
            'price'
        ],
    ]); ?>

</div>
