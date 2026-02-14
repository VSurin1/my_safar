<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use kartik\rating\StarRating;
use common\models\Reviews;

/* @var $this yii\web\View */
/* @var $model common\models\Reviews */

$this->title = 'Отзыв №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Reviews', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="reviews-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить отзыв?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function (Reviews $model) {
                    return $model->user->userDetail->full_name;
                },
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'theme' => 'krajee-svg',
                        'showCaption' => false,
                        'step' => 1,
                    ],
                ],
            ],
            [
                'attribute' => 'rate',
                'format' => 'raw',
                'value' => function ($model) {
                    return StarRating::widget(['name' => 'rating_' . $model->id,
                        'value' => $model->rate,
                        'pluginOptions' => [
                            'theme' => 'krajee-svg',
                            'readonly' => true,
                            'showClear' => false,
                            'showCaption' => false,
                        ],
                    ]);
                },
                'filterWidgetOptions' => [
                    'pluginOptions' => [
                        'theme' => 'krajee-svg',
                        'showCaption' => false,
                        'step' => 1,
                    ],
                ],
            ],
            'desc:raw',
        ],
    ]) ?>
</div>
