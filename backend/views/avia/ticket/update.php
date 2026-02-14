<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $modelBigTicket common\models\avia\AviaTicket */
/* @var $modelAviaLuggageByHand common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByHandForBigTicket common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggage common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggageForBigTicket common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversize common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversizeForBigTicket common\models\avia\AviaLuggage */
/* @var $aviaTicketAgentPrices common\models\avia\AviaTicketAgentPrices[] */

$this->title = 'Редактирование билета: ' . $model->getTitle();
$this->params['breadcrumbs'][] = ['label' => 'Направление', 'url' => ['avia/direction/update', 'id' => $model->aviaDirection->id]];
$this->params['breadcrumbs'][] = ['label' => 'Билет', 'url' => ['avia/ticket/view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="avia-ticket-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelBigTicket' => $modelBigTicket,
        'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
        'modelAviaLuggageByHandForBigTicket' => $modelAviaLuggageByHandForBigTicket,
        'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
        'modelAviaLuggageByLuggageForBigTicket' => $modelAviaLuggageByLuggageForBigTicket,
        'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
        'modelAviaLuggageByOversizeForBigTicket' => $modelAviaLuggageByOversizeForBigTicket,
        'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
    ]) ?>
</div>
