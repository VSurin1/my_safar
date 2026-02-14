<?php

use common\models\agent\AgentBonus;

/* @var $form yii\widgets\ActiveForm */
/* @var $transferAgentBonus AgentBonus */
?>

<div class="tab-pane fade in" id="link-transfer-bonus" role="tabpanel">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-3">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_PERCENT ? 'active' : '' ?>">
                                <a class="nav-link <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_PERCENT ? 'active' : '' ?>" data-toggle="tab" data-key="percent" href="#transfer-bonus-link-1" role="tab">Процент</a>
                            </li>
                            <li class="nav-item <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_FIX ? 'active' : '' ?>">
                                <a class="nav-link <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_FIX ? 'active' : '' ?>" data-toggle="tab" data-key="fix" href="#transfer-bonus-link-2" role="tab">Фиксированная стоимость</a>
                            </li>
                        </ul>
                        <div class="tab-content mb-5">
                            <div class="tab-pane <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_PERCENT ? 'active' : '' ?>" id="transfer-bonus-link-1" role="tabpanel">
                                <?= $form->field($transferAgentBonus, "[$transferAgentBonus->type]agent_percent_price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                            </div>
                            <div class="tab-pane <?= $transferAgentBonus->agent_type_price == $transferAgentBonus::PRICE_TYPE_FIX ? 'active' : '' ?>" id="transfer-bonus-link-2" role="tabpanel">
                                <?= $form->field($transferAgentBonus, "[$transferAgentBonus->type]agent_fix_price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                            </div>
                        </div>

                        <?= $form->field($transferAgentBonus, "[$transferAgentBonus->type]agent_type_price")->hiddenInput(['id' => 'transfer_agent_type_price', 'value' => $transferAgentBonus->agent_type_price ? $transferAgentBonus->agent_type_price : '0'])->label(false) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$script = <<< JS

$('#link-transfer-bonus .nav-link').on('click', function () {
    if ($(this).attr('data-key') == 'fix') {
        $('#transfer_agent_type_price').val(1);
    }
    if ($(this).attr('data-key') == 'percent') {
        $('#transfer_agent_type_price').val(0);
    }
});

JS;

$this->registerJs($script, \yii\web\View::POS_READY);
?>