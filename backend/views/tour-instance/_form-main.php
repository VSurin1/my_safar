<?php

use common\models\Tour;
use kartik\date\DatePicker;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use common\models\guide\Guide;

/* @var $form ActiveForm */
/* @var $model common\models\Tour */
/* @var $tourFoods common\models\tour\TourFood[] */
/* @var $tourVisas common\models\tour\TourVisa[] */
?>

<div class="panel-default">
    <div class="panel-heading">
        Основная информация
    </div>
    <div class="panel-body">
        <label class="radio-head">Дата тура</label>
        <?=
            $form->field($model, 'isOn')
                ->radioList(
                    [1 => 'Вкл', 0 => 'Выкл'],
                    [
                        'item' => function($index, $label, $name, $checked, $value) use ($model) {
                            if ($model->status == Tour::STATUS_ENABLED && $checked == 1) {
                                $checked = 'checked';
                            } elseif ($model->status == Tour::STATUS_DISABLED && $checked == 0) {
                                $checked = 'checked';
                            }

                            $return = '<label class="modal-radio">';
                            $return .= '<input type="radio" name="' . $name . '" value="' . $value . '" tabindex="3" ' . $checked . ' >';
                            $return .= '<i></i>';
                            $return .= '<span>' . ucwords($label) . '</span>';
                            $return .= '</label>';

                            return $return;
                        }
                    ]
                )
                ->label(false);
        ?>

        <?= $form->field($model, 'startDate')->widget(DatePicker::class, [
            'type' => DatePicker::TYPE_INPUT,
            'pluginOptions' => [
                'autoclose' => true,
                'startDate' => date('d.m.Y')
            ],
            'options' => [
                'placeholder' => 'Дата начала тура',
                'autocomplete' => 'off',
                'data-url' => Url::to(['tour-instance/get-flights', 'coreId' => $model->tour_core_id]),
            ],
        ]) ?>

        <?= $form->field($model, 'start_time')->widget(\kartik\time\TimePicker::class, [
            'pluginOptions' => [
                'autoclose' => true,
                'startDate' => date('H:i'),
                'showMeridian' => false,
            ],
            'options' => [
                'placeholder' => 'Время начала тура',
                'autocomplete' => 'off',
                'data-url' => Url::to(['tour-instance/get-flights', 'coreId' => $model->tour_core_id]),
            ],
        ]) ?>

        <?= $this->render('_form-visas', compact(
            'model',
            'form',
            'tourVisas',
        )) ?>

        <?= $this->render('_form-foods', compact(
            'model',
            'form',
            'tourFoods',
        )) ?>

        <?= $form->field($model, 'number_of_seats')->textInput(['type' => 'number', 'maxlength' => true]) ?>

        <?= $form->field($model, 'days_medina')->textInput() ?>

        <?= $form->field($model, 'days_mecca')->textInput() ?>

        <?php if ($model->tourCore->is_flight) { ?>
            <?= $form->field($model, 'baggage')->textInput(['maxlength' => true]) ?>
        <?php } ?>

        <?= $form->field($model, 'price_percent')->textInput(['type' => 'number', 'maxlength' => true]) ?>

        <div class="form-group">
            <span>Пример: если стоимость повышаем пишем 50 / если понижаем -50</span>
        </div>

        <?= $form->field($model, 'guidesIds')->widget(Select2::class, [
            'data' => Guide::getArrayForDropdown(),
            'theme' => Select2::THEME_DEFAULT,
            'options' => [
                'multiple' => true,
                'value' => $model->getGuideIds(),
            ],
        ])->label('Гиды') ?>

        <?= $form->field($model, 'small_desc')->textInput(); ?>
        <?php if ($model->hasErrors('small_desc')) {
            echo $model->getFirstError('small_desc');
        } ?>

        <?= $form->field($model, 'insurance')->widget(Select2::class, [
            'data' => $model::getInsuranceArrayForDropdown(),
            'theme' => Select2::THEME_DEFAULT,
            'hideSearch' => true,
        ]) ?>
    </div>
</div>

<?php

$js = <<<JS
    $(document).ready(function () {
        let selectVisaVal = $('#tour-visa').val();
        let selectFoodVal = $('#tour-food').val();
            
        if (!selectVisaVal || selectVisaVal === '0') {
            $('.field-tour-visa_price').hide();
            $('#tour-visa_price').val(0);
        }
        
        if (!selectFoodVal || selectFoodVal === '0') {
            $('.field-tour-food_price').hide();
        }
    });
    
    // visa checkbox
    $('#tour-visa').on('change', function() {
        let selectedVal = $(this).val();

        if (!selectedVal || selectedVal === '0') {
            $('.field-tour-visa_price').hide();
            $('#tour-visa_price').val(0);
        } else {
            $('.field-tour-visa_price').show();
        }
    });
      
    // food checkbox
    $('#tour-food').on('change', function() {
        let selectedVal = $(this).val();
        
        if (!selectedVal || selectedVal === '0') {
            $('.field-tour-food_price').hide();
        } else {
            $('.field-tour-food_price').show();
        }
    });
JS;

$this->registerJs($js);
?>

<style>
    #tour-ison .modal-radio{
        margin-right: 15px;
        cursor: pointer;
    }
    #tour-ison .modal-radio span{
        margin-left: 5px;
    }
</style>
