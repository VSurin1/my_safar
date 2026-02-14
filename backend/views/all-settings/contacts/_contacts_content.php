<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Contacts */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Контакты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contacts-index">
    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Добавить контакт', ['create'], ['class' => 'btn btn-success contacts-create-btn']) ?>
    </p>

    <?php Pjax::begin(['id' => 'pjax-grid-view', 'enablePushState' => false]); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
   
                'typeAsText',
                'value',

                ['class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', '#', [
                                'class' => 'update-contact',
                                'data-id' => $model->id,
                                'title' => Yii::t('yii', 'Редактировать'),
                            ]);
                        },
                        'delete' => function ($url, $model, $key) {
                            return Html::a('<span class="glyphicon glyphicon-trash"></span>', '#', [
                                'class' => 'delete-contact',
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
