<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\chat\ChatDepartment;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\chat\ChatDepartmentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Отделы чаты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chat-department-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить отдел', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'name',
            [
                'attribute' => 'manager_id',
                'value' => function (ChatDepartment $model) {
                    return $model->manager->userDetail->full_name;
                },
                'filter' => ChatDepartment::getManagersArrayForDropdown(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true]
                ],
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'visibleButtons' => [
                    'delete' => function (ChatDepartment $model) {
                        return $model->type != $model::TYPE_TRASH;
                    }
                ]
            ],
        ],
    ]); ?>


</div>
