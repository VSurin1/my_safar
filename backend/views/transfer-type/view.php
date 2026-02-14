<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TransferType */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['transfer/index']];
$this->params['breadcrumbs'][] = ['label' => 'Виды трансфера', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-type-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить этот вид трансфера?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'place_count',
            'price',
            'type',
            'desc:raw',
            'flight_code',
            'pick_up',
            'desc_second:raw',
        ],
    ]) ?>

</div>
