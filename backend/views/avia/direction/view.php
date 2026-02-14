<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\web\YiiAsset;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaDirection */

$this->title = $model->getTitle();
$this->params['breadcrumbs'][] = ['label' => 'Направление', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
YiiAsset::register($this);
?>

<div class="avia-direction-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этот элемент?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Страна отправления',
                'attribute' => 'countryDeparture.title',
            ],
            [
                'label' => 'Город отправления',
                'attribute' => 'cityDeparture.title',
            ],
            [
                'label' => 'Страна прибытия',
                'attribute' => 'countryArrival.title',
            ],
            [
                'label' => 'Город прибытия',
                'attribute' => 'cityArrival.title',
            ],
            'desc_for_order_page:raw',
            'note_for_order_page:raw',
        ],
    ]) ?>

</div>
