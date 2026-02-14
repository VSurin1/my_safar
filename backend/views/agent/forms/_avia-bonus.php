<?php

use common\models\agent\AgentBonus;
use common\models\avia\AviaAirline;
use wbraganca\dynamicform\DynamicFormWidget;
use common\models\agent\AgentBonusForAviaCompany;
use yii\helpers\Html;

/* @var $form yii\widgets\ActiveForm */
/* @var $aviaAgentBonus AgentBonus */
/* @var $agentBonusForAviaCompany AgentBonusForAviaCompany[] */
?>

<div class="tab-pane fade in" id="link-avia-bonus" role="tabpanel">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-3">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <?= $form->field($aviaAgentBonus, "[$aviaAgentBonus->type]agent_price_business_one_way")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                                <?= $form->field($aviaAgentBonus, "[$aviaAgentBonus->type]agent_price_economy_one_way")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                                <?= $form->field($aviaAgentBonus, "[$aviaAgentBonus->type]agent_price_business_round_trip")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                                <?= $form->field($aviaAgentBonus, "[$aviaAgentBonus->type]agent_price_economy_round_trip")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <?php DynamicFormWidget::begin([
                                    'widgetContainer' => 'form_wrapper_agent_bonus_for_avia_company',
                                    'widgetBody' => '.agent_bonus_for_avia_company-body',
                                    'widgetItem' => '.agent_bonus_for_avia_company-item',
                                    'min' => 0,
                                    'insertButton' => '.add-agent_bonus_for_avia_company-item',
                                    'deleteButton' => '.remove-agent_bonus_for_avia_company-item',
                                    'model' => $agentBonusForAviaCompany[0],
                                    'formId' => 'agent-bonus-form',
                                    'formFields' => [
                                        'price',
                                        'avia_airline_id',
                                    ],
                                ]); ?>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        Доход за авиакомпании
                                        <div class="pull-right">
                                            <div class="btn btn-xs btn-success add-agent_bonus_for_avia_company-item">+</div>
                                        </div>
                                    </div>
                                    <div class="panel-body agent_bonus_for_avia_company-body">
                                        <?php foreach ($agentBonusForAviaCompany as $i => $item): ?>
                                            <div class="col-lg-12 agent_bonus_for_avia_company-item">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <?= $form->field($item, "[{$i}]price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <?= $form->field($item, "[{$i}]avia_airline_id")->dropDownList(
                                                            AviaAirline::getArrayAviaAirlineForDropdown(),
                                                            ['prompt' => 'Выберите авиакомпанию']
                                                        ) ?>
                                                    </div>
                                                </div>

                                                <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>

                                                <div class="pull-right">
                                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-agent_bonus_for_avia_company-item']) ?>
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
    </div>
</div>