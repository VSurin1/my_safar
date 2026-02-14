<?php

use common\models\News;
use common\models\Page;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Page */
/* @var $dataProvider yii\data\ActiveDataProvider */

$type = $searchModel->type == News::TYPE_SITE ? 'Сайта' : 'Приложения';

$this->title = 'Новости для ' . $type;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить новость', ['create', 'type' => $searchModel->type], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'small_desc:raw',
            'title',
            ['class' => ActionColumn::class],
        ],
    ]); ?>


</div>
