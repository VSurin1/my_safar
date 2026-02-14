<?php

use common\models\Faq;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$type = $searchModel->type == Faq::TYPE_SITE ? 'Сайта' : 'Приложения';

$this->title = 'Вопрос - Ответ для ' . $type;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faq-index">
    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Добавить', ['create', 'type' => $searchModel->type], ['class' => 'btn btn-success faq-create-btn']) ?>
    </p>

    <?php Pjax::begin(['id' => 'pjax-grid-view', 'enablePushState' => false]); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [

                'title',
                'desc:raw',

                ['class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', '#', [
                                'class' => 'update-faq',
                                'data-id' => $model->id,
                                'title' => Yii::t('yii', 'Редактировать'),
                            ]);
                        },
                        'delete' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-trash"></span>', '#', [
                                'class' => 'delete-faq',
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
