<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\transfer\TransferCity;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferCity */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Города трансферов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="transfer-city-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалить?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'country_id',
                'value' => function (TransferCity $model) {
                    return $model->country->title;
                }
            ],
            'title',
        ],
    ]) ?>
</div>
