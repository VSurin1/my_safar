<?php

use common\models\avia\AviaAirline;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $aviaDirectionAgentPrices common\models\avia\AviaDirectionAgentPrices[] */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'agent_price_business_one_way')->textInput(['type' => 'number', 'maxlength' => true]) ?>

                <?= $form->field($model, 'agent_price_economy_one_way')->textInput(['type' => 'number', 'maxlength' => true]) ?>

                <?= $form->field($model, 'agent_price_business_round_trip')->textInput(['type' => 'number', 'maxlength' => true]) ?>

                <?= $form->field($model, 'agent_price_economy_round_trip')->textInput(['type' => 'number', 'maxlength' => true]) ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_avia_direction_agent_prices',
            'widgetBody' => '.avia_direction_agent_prices-body',
            'widgetItem' => '.avia_direction_agent_price-item',
            'min' => 0,
            'insertButton' => '.add-avia_direction_agent_price-item',
            'deleteButton' => '.remove-avia_direction_agent_price-item',
            'model' => $aviaDirectionAgentPrices[0],
            'formId' => 'avia-direction-form',
            'formFields' => [
                'value',
                'avia_direction_id',
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Доход за авиакомпании
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-avia_direction_agent_price-item">+</div>
                </div>
            </div>
            <div class="panel-body avia_direction_agent_prices-body">
                <?php foreach ($aviaDirectionAgentPrices as $i => $item): ?>
                    <div class="col-lg-12 avia_direction_agent_price-item">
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
                            <?= $form->field($item, "[{$i}]avia_direction_id")->hiddenInput(['class' => 'avia_direction_id'])->label(false) ?>
                        <?php } ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-avia_direction_agent_price-item']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_avia_direction_agent_prices").on("afterInsert", function(e, item) {        
        $(this).find(".avia_direction_id").val("'.$model->id.'");       
    });
';
$this->registerJs($js);
?>