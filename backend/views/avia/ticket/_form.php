<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\avia\AviaTicket;
use common\models\RBAC;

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
/* @var $form yii\widgets\ActiveForm */
?>

<div class="avia-ticket-form">
    <?php $form = ActiveForm::begin(['id' => 'avia-ticket-form']); ?>

    <div class="avia-direction-form">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item active">
                <a class="nav-link active" data-toggle="tab" href="#link-main-information" role="tab">Основная информация</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-price" role="tab">Цена</a>
            </li>
            <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link-agent-profit" role="tab">Доход агента</a>
                </li>
            <?php } ?>
        </ul>

        <div class="tab-content mt-3 mb-5">
            <!-- Основная информация -->
            <?= $this->render('forms/_main-information-form', [
                'model' => $model,
                'modelBigTicket' => $modelBigTicket,
                'form' => $form,
                'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
                'modelAviaLuggageByHandForBigTicket' => $modelAviaLuggageByHandForBigTicket,
                'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
                'modelAviaLuggageByLuggageForBigTicket' => $modelAviaLuggageByLuggageForBigTicket,
                'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
                'modelAviaLuggageByOversizeForBigTicket' => $modelAviaLuggageByOversizeForBigTicket,
                'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
            ]) ?>

            <!-- Цена -->
            <?= $this->render('forms/_price-form', [
                'model' => $model,
                'form' => $form,
                'type' => AviaTicket::TICKET_DEPARTURE,
            ]) ?>

            <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
                <!-- Доход агента -->
                <?= $this->render('forms/_agent-profit-form', [
                    'model' => $model,
                    'form' => $form,
                    'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
                    'type' => AviaTicket::TICKET_DEPARTURE,
                ]) ?>
            <?php } ?>
        </div>
    </div>

    <div class="form-group">
        <?= $form->field($model, '['.AviaTicket::TICKET_DEPARTURE.']avia_direction_id')->hiddenInput()->label(false) ?>
        <?= $form->field($model, '['.AviaTicket::TICKET_ARRIVAl.']avia_direction_id')->hiddenInput()->label(false) ?>

        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>