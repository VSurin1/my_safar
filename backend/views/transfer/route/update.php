<?php

use yii\helpers\Html;
use common\models\transfer\TransferRouteBasketInfo;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferRoute */
/* @var $transferRouteBasketInfo TransferRouteBasketInfo[] */
/* @var $transferRouteCountry common\models\transfer\TransferRouteCountry[] */
/* @var $transferRouteCity common\models\transfer\TransferRouteCity[] */
/* @var $transferRouteTypeTransfer common\models\transfer\TransferRouteTypeTransfer[] */

$this->title = 'Редактировать маршрут: ' . $model->place_departure . ' - ' . $model->place_arrival;
$this->params['breadcrumbs'][] = ['label' => 'Список маршрутов', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->place_departure . ' - ' . $model->place_arrival, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="transfer-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'transferRouteBasketInfo' => $transferRouteBasketInfo,
        'transferRouteCountry' => $transferRouteCountry,
        'transferRouteCity' => $transferRouteCity,
        'transferRouteTypeTransfer' => $transferRouteTypeTransfer,
    ]) ?>
</div>
