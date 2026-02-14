<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\widgets\Pjax;
use common\models\Reviews;
use kartik\rating\StarRating;
use yii\widgets\ActiveForm;
use common\models\Options;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Reviews */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelOptions Options */

$this->title = 'Отзывы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reviews-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить отзв', ['hotels/review-create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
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

            ],
            'desc:raw',
            [
                'class' => 'yii\grid\ActionColumn',
                'urlCreator' => function ($action, $model) {
                    if ($action === 'update') {
                        // Replace 'your-update-prefix' with your desired custom update URL prefix
                        $url = Url::to(['hotels/review-update', 'id' => $model->id]);
                        return $url;
                    }
                    if ($action === 'delete') {
                        // Replace 'your-delete-prefix' with your desired custom delete URL prefix
                        $url = Url::to(['hotels/review-delete', 'id' => $model->id]);
                        return $url;
                    }
                    if($action === 'view'){
                        $url = Url::to(['hotels/review-view', 'id' => $model->id]);
                        return $url;
                    }
                    // For other actions, use the default URL
                    return Url::to([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>


</div>
