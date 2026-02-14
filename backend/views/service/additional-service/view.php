<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\service\AdditionalService */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Дополнительные услуги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="additional-service-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'desc',
            'sub_desc',
            [
                'attribute' => 'type',
                'format' => 'raw',
                'value' => function (\common\models\service\AdditionalService $model) {
                    return $model->getTypes()[$model->type] ?? null;
                },
            ],
            [
                'attribute' => 'price',
                'label' => $model->type === $model::TYPE_TRAIN ? 'Цена (Эконом)' : 'Цена',
            ],
            [
                'attribute' => 'price_business',
                'visible' => $model->type === $model::TYPE_TRAIN,
            ],
            [
                'attribute' => 'enabled_in_tour',
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->enabled_in_tour ? 'Выводить' : 'Не выводить';
                },
            ],
            [
                'attribute' => 'enabled_in_transfer',
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->enabled_in_transfer ? 'Выводить' : 'Не выводить';
                },
                'visible' => false,
            ],
            [
                'attribute' => 'enabled_in_visa',
                'format' => 'raw',
                'value' => function ($model) {
                    return $model->enabled_in_visa ? 'Выводить' : 'Не выводить';
                },
                'visible' => false,
            ],
        ],
    ]) ?>

</div>
