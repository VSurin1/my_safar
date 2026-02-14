<?php

use kartik\date\DatePicker;
use kidzen\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">
    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>

            <?= $form->field($model, 'price_person')->hiddenInput(['value' => '0'])->label(false) ?>

            <div style="display: none"> <!-- Не удалять, скрыто на время -->
                <?php DynamicFormWidget::begin([
                    'widgetContainer' => 'form_wrapper_voucher_info3', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                    'widgetBody' => '.voucher_info-body', // required: css class selector
                    'widgetItem' => '.voucher_info-item', // required: css class
                    'min' => 0, // 0 or 1 (default 1)
                    'insertButton' => '.add-voucher_info-item', // css class
                    'deleteButton' => '.remove-voucher_info-item', // css class
                    'model' => $roomDaysRange[0],
                    'formId' => 'room-form',
                    'formFields' => [
                        'date_from',
                        'date_to',
                        'price',
                    ],
                ]); ?>
                <div class="panel-default">
                    <div class="panel-heading">
                        Установка цены на даты
                        <div class="pull-right">
                            <div class="btn btn-xs btn-success add-voucher_info-item">+</div>
                        </div>
                    </div>
                    <div class="panel-body voucher_info-body">
                        <?php foreach ($roomDaysRange as $i => $item): ?>
                            <div class="col-lg-2 voucher_info-item">
                                <?= $form->field($item, "[{$i}]date_from")->widget(DatePicker::class, [
                                    'options' => [
                                        'autocomplete' => 'off',
                                    ],
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'php:Y-m-d',
                                    ],
                                    'convertFormat' => true,
                                    'type' => DatePicker::TYPE_INPUT,
                                ]) ?>

                                <?= $form->field($item, "[{$i}]date_to")->widget(DatePicker::class, [
                                    'options' => [
                                        'autocomplete' => 'off',
                                    ],
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'php:Y-m-d',
                                    ],
                                    'convertFormat' => true,
                                    'type' => DatePicker::TYPE_INPUT,
                                ]) ?>

                                <?= $form->field($item, "[{$i}]price")->textInput(['maxlength' => true]) ?>
                                <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>

                                <?php if (!empty($model->id)) { ?>
                                    <?= $form->field($item, "[{$i}]id")->hiddenInput(['class' => 'voucher_info_tour_core_id3'])->label(false) ?>
                                <?php } ?>
                                <div class="pull-right">
                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-voucher_info-item']) ?>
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

<?php
$this->registerJs(<<<JS
    $(".form_wrapper_voucher_info3").on('afterInsert', function(e, item) {
        // excursion_id
        $(item).find(".voucher_info_tour_core_id4").val('$model->id');  
        
        // Data Picker
        let datepickerInput = $(item).find('[data-krajee-kvdatepicker]');
           
        datepickerInput.parent().kvDatepicker({
            format: 'yyyy-mm-dd',
            language: 'ru',
            autoclose: true,
        }).on('changeDate', function() {
            datepickerInput.parent().find('.datepicker').hide(); // Закрыть календарь
        }).kvDatepicker('update');
    
        $(item).find('.datepicker.datepicker-inline').addClass('datepicker datepicker-dropdown dropdown-menu datepicker-orient-left datepicker-orient-bottom');
    });
JS
    , \yii\web\View::POS_END);
?>

