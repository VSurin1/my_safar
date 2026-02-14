<?php

use common\models\Hotel;
use kartik\rating\StarRating;
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Hotel */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $cities [] */

$this->title = $title;
$this->params['breadcrumbs'][] = $this->title;
// In your controller or view file:
$css = <<<CSS
#icon-show {
    	font-size:40px;
		display:block;
		text-align: center;
}
CSS;

$this->registerCss($css, [], 'custom-css');
?>
<div class="hotel-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить параметер', ['hotels/'.$type.'-param-create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'icon',
                'format' => 'raw', // Render the column value as raw HTML
                'value' => function ($model) {
                    // Assuming the 'icon' column stores the class name for the <i> tag
                    return '<i id="icon-show" class="' . $model->icon . '"></i>';
                },
            ],
            'title',
            'key',

            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{edit} {delete}', // Налаштування шаблону для відображення дій
                'buttons' => [
                    'edit' => function ($url, $model, $key) {
                        return Html::a('<i class="glyphicon glyphicon-pencil"></i>', ['hotels/hotel-params-update', 'id' => $model->id], [
                            'title' => Yii::t('yii', 'Edit'),
                            'class' => 'btn btn-default btn-xs',
                        ]);
                    },
                    'show' => function ($url, $model, $key) {
                        return Html::a('<i class="glyphicon glyphicon-eye-open"></i>', ['hotels/hotel-params-show', 'id' => $model->id], [
                            'title' => Yii::t('yii', 'Show'),
                            'class' => 'btn btn-default btn-xs',
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="glyphicon glyphicon-trash"></i>', ['hotels/hotel-params-delete', 'id' => $model->id], [
                            'title' => Yii::t('yii', 'Delete'),
                            'class' => 'btn btn-default btn-xs',
                            'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                            'data-method' => 'post',
                        ]);
                    },
                ],
                'buttonOptions' => ['class' => 'btn-group-xs'], // Збільшення розміру іконок
            ],
        ],
    ]); ?>

</div>

