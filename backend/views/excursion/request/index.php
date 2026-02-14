<?php

use common\models\ExcursionRequest;
use kartik\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TourCore */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelImportForm backend\models\form\tour\ImportForm */

$this->title = 'Экскурсии - Заказы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'id',
                'label' => 'ID заказа'
            ],
            'users',
            [
                'attribute' => 'full_name',
                'label' => 'Имя',
                'value' => function(ExcursionRequest $model) {
                    if (!empty($model->user->userDetail->full_name)) {
                        return $model->user->userDetail->full_name;
                    } else {
                        return $model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name . ' ' . $model->user->userDetail->middle_name;
                    }
                }
            ],
            'email',
            'phone',
            'date',
            [
                'label' => 'Статус',
                'value' => function(ExcursionRequest $model) {
                    return $model->getStatuses($model->status);
                }
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (ExcursionRequest $model) {
                    return '
                        <a href="/excursion/request-view/?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>
                        <a href="/excursion/request-delete/?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post" style="color: #bb4e4e; margin-left: 10px"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>
                    ';
                }
            ],
        ],
    ]); ?>

</div>
