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

$this->title = 'Кровати';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hotel-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить кровать', ['/hotels/create-bed'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'icon',
            'capacity',

            [
                'class' => 'kartik\grid\ActionColumn',
                'urlCreator' => function ($action, $model, $key) {
                    return Url::toRoute([$action . '-bed', 'id' => $key]);
                },
            ],
        ],
    ]); ?>

</div>
