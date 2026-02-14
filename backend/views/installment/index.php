<?php

use common\models\InstallmentOrder;
use kartik\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TourCore */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelImportForm backend\models\form\tour\ImportForm */

$this->title = 'Рассрочка - Заказы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            [
                'label' => 'Роль',
                'value' => function (InstallmentOrder $model) {
                    if ($model->full_name == null) {
                        return 'Турист';
                    } else {
                        return 'Агент';
                    }
                }
            ],
            [
                'label' => 'ФИО или Компания',
                'value' => function (InstallmentOrder $model) {
                    if ($model->full_name == null) {
                        return $model->last_name . ' ' . $model->first_name;
                    } else {
                        return $model->full_name;
                    }
                }
            ],
            'phone',
            'email',
            'name_tour',
            'sum_installment',
            'price_tour',
            'months_installment',
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (InstallmentOrder $model) {
                    return '
                        <a href="/installment/view/?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>
                    ';
                }
            ], 
        ],
    ]); ?>

</div>
