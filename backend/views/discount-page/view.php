<?php

use common\models\DiscountPage;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\DiscountPage */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Страницы скидок', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="discount-page-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            [
                'attribute' => 'image',
                'value' => function (DiscountPage $model) {
                    return $model->imageUrl;
                },
                'format' => 'image'
            ],
            'date',
            'content:raw',
            'enable:boolean',
        ],
    ]) ?>

</div>
