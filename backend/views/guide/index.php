<?php

use common\models\guide\Guide;
use common\models\TourCore;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TourCore */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelImportForm backend\models\form\tour\ImportForm */

$this->title = 'Гиды';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить гида', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'leader_group',
            [
                'attribute' => 'status',
                'filter' => Guide::getStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (Guide $model) {
                    return Guide::getStatuses()[$model->status];
                },
            ],
            [
                'attribute' => 'verified',
                'filter' => Guide::getVerified(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (Guide $model) {
                    return Guide::getVerified()[$model->verified];
                },
            ],

            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (Guide $model) {
                    return '
                        <a href="/guide/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0" style="margin-right: 8px;"><button>Посмотреть</button></a>
                        <a href="/guide/update?id='.$model->id.'" title="Редактировать" aria-label="Редактировать" data-pjax="0" style="margin-right: 5px;"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:1em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M498 142l-46 46c-5 5-13 5-17 0L324 77c-5-5-5-12 0-17l46-46c19-19 49-19 68 0l60 60c19 19 19 49 0 68zm-214-42L22 362 0 484c-3 16 12 30 28 28l122-22 262-262c5-5 5-13 0-17L301 100c-4-5-12-5-17 0zM124 340c-5-6-5-14 0-20l154-154c6-5 14-5 20 0s5 14 0 20L144 340c-6 5-14 5-20 0zm-36 84h48v36l-64 12-32-31 12-65h36v48z"></path></svg></a>
                        <a href="/guide/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>
                         ';
                }
            ],
        ],
    ]); ?>


</div>
