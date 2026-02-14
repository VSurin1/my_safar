<?php

use common\models\avia\AviaAirline;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $aviaTicketAgentPrices common\models\avia\AviaTicketAgentPrices[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $type yii\widgets\ActiveForm */
?>

<div class="tab-pane fade in" id="link-agent-profit" role="tabpanel">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-3">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <?= $form->field($model, "[$type]agent_price_business_one_way")->textInput(['type' => 'number', 'maxlength' => true]) ?>

                        <?= $form->field($model, "[$type]agent_price_economy_one_way")->textInput(['type' => 'number', 'maxlength' => true]) ?>

                        <?= $form->field($model, "[$type]agent_price_business_round_trip")->textInput(['type' => 'number', 'maxlength' => true]) ?>

                        <?= $form->field($model, "[$type]agent_price_economy_round_trip")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <?php DynamicFormWidget::begin([
                            'widgetContainer' => 'form_wrapper_avia_ticket_agent_prices',
                            'widgetBody' => '.avia_ticket_agent_prices-body',
                            'widgetItem' => '.avia_ticket_agent_price-item',
                            'min' => 0,
                            'insertButton' => '.add-avia_ticket_agent_price-item',
                            'deleteButton' => '.remove-avia_ticket_agent_price-item',
                            'model' => $aviaTicketAgentPrices[0],
                            'formId' => 'avia-ticket-form',
                            'formFields' => [
                                'value',
                                'avia_ticket_id',
                            ],
                        ]); ?>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Доход за авиакомпании
                                <div class="pull-right">
                                    <div class="btn btn-xs btn-success add-avia_ticket_agent_price-item">+</div>
                                </div>
                            </div>
                            <div class="panel-body avia_ticket_agent_prices-body">
                                <?php foreach ($aviaTicketAgentPrices as $i => $item): ?>
                                    <div class="col-lg-12 avia_ticket_agent_price-item">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <?= $form->field($item, "[{$i}]value")->textInput(['maxlength' => true]) ?>
                                            </div>
                                            <div class="col-lg-6">
                                                <?= $form->field($item, "[{$i}]avia_airline_id")->dropDownList(
                                                    AviaAirline::getArrayAviaAirlineForDropdown(),
                                                    ['prompt' => 'Выберите авиакомпанию']
                                                ) ?>
                                            </div>
                                        </div>

                                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                                        <?php if (!empty($model->id)) { ?>
                                            <?= $form->field($item, "[{$i}]avia_ticket_id")->hiddenInput(['class' => 'avia_ticket_id'])->label(false) ?>
                                        <?php } ?>

                                        <div class="pull-right">
                                            <?= Html::button('-', ['class' => 'btn btn-danger remove-avia_ticket_agent_price-item']) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php DynamicFormWidget::end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
$js = '
    $(".form_wrapper_avia_ticket_agent_prices").on("afterInsert", function(e, item) {        
        $(this).find(".avia_ticket_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>