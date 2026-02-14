<?php

use common\models\transfer\TransferRoute;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferRoute */

$this->title = $model->place_departure . ' - ' . $model->place_arrival;
$this->params['breadcrumbs'][] = ['label' => 'Список маршрутов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="transfer-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Обновить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены что хотите удалть?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Страна',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteCountry->country->title;
                }
            ],
            [
                'label' => 'Город',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteCity->city->title;
                }
            ],
            'place_departure',
            'place_arrival',
            'price',
            [
                'label' => 'Трансфер',
                'value' => function (TransferRoute $model) {
                    return $model->transferRouteTypeTransfer->transfer->title;
                }
            ],
        ],
    ]) ?>

</div>
