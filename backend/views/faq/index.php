<?php

use common\models\Faq;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$type = $searchModel->type == Faq::TYPE_SITE ? 'Сайта' : 'Приложения';

$this->title = 'Вопрос - Ответ для ' . $type;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faq-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить', ['create', 'type' => $searchModel->type], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'desc:raw',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
