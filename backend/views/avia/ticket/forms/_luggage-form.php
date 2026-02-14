<?php

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $modelAviaLuggageByHand common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggage common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversize common\models\avia\AviaLuggage */
/* @var $form yii\widgets\ActiveForm */
/* @var $type string 'departure', 'arrival' */
?>

<div class="row">
    <div class="col-md-12">
        <div class="luggage-form" style="margin-left: 15px">
            <h3 style="margin-left: -15px;">Багаж</h3>
            <hr style="margin-left: -15px;">

            <div class="row checkbox">
                <div class="col-md-2">
                    <?= $form->field($modelAviaLuggageByHand, "[$type][hand]type")
                        ->checkbox([
                            'class' => 'luggage-type',
                            'label' => 'Ручная кладь',
                            'value' => \common\models\avia\AviaLuggage::TYPE_HAND,
                            'checked' => $modelAviaLuggageByHand->weight && $modelAviaLuggageByHand->price,
                        ]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByHand, "[$type][hand]weight")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByHand, "[$type][hand]price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
            </div>

            <div class="row checkbox">
                <div class="col-md-2">
                    <?= $form->field($modelAviaLuggageByLuggage, "[$type][luggage]type")
                        ->checkbox([
                            'class' => 'luggage-type',
                            'label' => 'Багаж',
                            'value' => \common\models\avia\AviaLuggage::TYPE_LUGGAGE,
                            'checked' => $modelAviaLuggageByLuggage->weight && $modelAviaLuggageByLuggage->price,
                        ]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByLuggage, "[$type][luggage]weight")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByLuggage, "[$type][luggage]price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
            </div>

            <div class="row checkbox">
                <div class="col-md-2">
                    <?= $form->field($modelAviaLuggageByOversize, "[$type][oversize]type")
                        ->checkbox([
                            'class' => 'luggage-type',
                            'label' => 'Негабаритный багаж',
                            'value' => \common\models\avia\AviaLuggage::TYPE_OVERSIZE,
                            'checked' => $modelAviaLuggageByOversize->weight && $modelAviaLuggageByOversize->price,
                        ]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByOversize, "[$type][oversize]weight")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
                <div class="col-md-2 additional-luggage-fields">
                    <?= $form->field($modelAviaLuggageByOversize, "[$type][oversize]price")->textInput(['type' => 'number', 'maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .checkbox label {
        margin-left: 0;
        padding-left: 0;
    }
</style>

<?php
$js = <<<'JS'
    // JavaScript section to handle luggage form toggling and additional fields
    $(document).ready(function() {
        $('.add-luggage-btn').click(function() {
            $(this).closest('.tab-pane.active').find('.luggage-form').toggle();
            
            if ($(this).closest('.tab-pane.active').find('.luggage-form').is(':hidden')) {
                $(this).closest('.tab-pane.active').find('.luggage-type').prop('checked', false);
            }
        });
    
        $('.luggage-type').change(function() {
            if ($(this).is(':checked')) {
                $(this).closest('.checkbox').find('.additional-luggage-fields').show();
            } else {
                $(this).closest('.checkbox').find('.additional-luggage-fields').hide();
            }
        });
        
        $('.luggage-form').hide();
        $('.luggage-type').each(function() {
            if (!$(this).is(':checked')) {
                $(this).closest('.checkbox').find('.additional-luggage-fields').hide();
            } else {
                $('.luggage-form').show();
            }
        });
    });
JS;
$this->registerJs($js);
?>
