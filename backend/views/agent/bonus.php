<?php

use backend\models\AuthItem;
use common\models\RBAC;
use common\models\User as UserModel;
use kartik\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\UserTransaction;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\User */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js');
$this->registerJsFile('@web/js/tableHelper.js');
$this->registerCssFile('@web/css/table.css');

$this->title = 'Уникальные бонусы Агентов и Субагентов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'id' => 'user-gridview-1',
        'pjax' => true,
        'containerOptions' => [
            'style' => 'overflow: visible;'
        ],
        'columns' => [
            [
                'class' => 'yii\grid\CheckboxColumn',
                'headerOptions' => ['class' => 'checkbox-column'],
            ],
            [
                'attribute' => 'full_name',
                'label' => 'ФИО',
                'value' => 'userDetail.fullNameWithMiddleName',
            ],
            [
                'attribute' => 'phone',
                'label' => 'Телефон',
                'value' => 'userDetail.phone',
            ],
            'email:email',
            [
                'attribute' => 'status',
                'filter' => UserModel::getStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'value' => function (UserModel $model) {
                    return UserModel::getStatuses()[$model->status];
                },
            ],
            [
                'attribute' => 'amount',
                'label' => 'Баланс',
                'value' => function (UserModel $model) {
                    return Yii::$app->formatter->asCurrency(UserTransaction::getBalance($model->id), 'USD');
                },
            ],
            [
                'attribute' => 'role',
                'label' => 'Роли',
                'filter' => ['agent' => 'Агент', 'sub-agent' => 'Субагент'],
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'value' => function (UserModel $model) {
                    return implode(', ', ArrayHelper::getColumn($model->roles, 'description'));
                },
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<button class="btn btn-default">Редактировать</button>', $url);
                    },
                ]
            ],
        ],
    ]); ?>

</div>
