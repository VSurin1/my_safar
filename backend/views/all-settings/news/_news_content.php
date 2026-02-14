<?php

use common\models\News;
use common\models\Page;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\Pjax;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Page */
/* @var $dataProvider yii\data\ActiveDataProvider */

$type = $searchModel->type == News::TYPE_SITE ? 'Сайта' : 'Приложения';

$this->title = 'Новости для ' . $type;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">

    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Добавить новость', ['create', 'type' => $searchModel->type], ['class' => 'btn btn-success news-create-btn']) ?>
    </p>

    <?php Pjax::begin(['id' => 'pjax-grid-view', 'enablePushState' => false]); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [

                'small_desc:raw',
                'title',

                ['class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', '#', [
                                'class' => 'update-news',
                                'data-id' => $model->id,
                                'title' => Yii::t('yii', 'Редактировать'),
                            ]);
                        },
                        'delete' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-trash"></span>', '#', [
                                'class' => 'delete-news',
                                'data-id' => $model->id,
                                'title' => Yii::t('yii', 'Удалить'),
                            ]);
                        },
                    ],
                ],
            ],
        ]); ?>
    <?php Pjax::end(); ?>


</div>
