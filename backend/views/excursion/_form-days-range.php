<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use kartik\date\DatePicker;

/* @var $model common\models\Excursion */
/* @var $form kartik\form\ActiveForm */
/* @var $excursionDaysRange common\models\excursion\ExcursionDaysRange[] */
?>
<div class="panel panel-default">
    <div class="panel-body">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_voucher_info3',
            'widgetBody' => '.days-range-body',
            'widgetItem' => '.day-range-item',
            'min' => 0,
            'insertButton' => '.add-day-range-item',
            'deleteButton' => '.remove-day-range-item',
            'model' => $excursionDaysRange[0],
            'formId' => 'excursion-form',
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
                    <div class="btn btn-xs btn-success add-day-range-item">+</div>
                </div>
            </div>
            <div class="panel-body days-range-body">
                <?php foreach ($excursionDaysRange as $i => $item): ?>
                    <div class="col-lg-2 day-range-item">
                        <?= $form->field($item, "[{$i}]date_from")->widget(DatePicker::class, [
                            'options' => [
                                'autocomplete' => 'off',
                                'class' => 'form-control picker excursionDaysRange-date_from'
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
                                'class' => 'form-control picker excursionDaysRange-date_to'
                            ],
                            'pluginOptions' => [
                                'autoclose' => true,
                                'format' => 'php:Y-m-d',
                            ],
                            'convertFormat' => true,
                            'type' => DatePicker::TYPE_INPUT,
                        ]) ?>

                        <?= $form->field($item, "[{$i}]price")->textInput(['maxlength' => true]) ?>

                        <?php if (!$model->isNewRecord) {
                            echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);

                            echo $form->field($item, "[{$i}]excursion_id")->hiddenInput(['class' => 'voucher_info_tour_core_id3'])->label(false);
                        } ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-day-range-item']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    $(".form_wrapper_voucher_info3").on('afterInsert', function(e, item) {
        // excursion_id
        $(item).find(".voucher_info_tour_core_id3").val('$model->id');  
        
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