<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use kartik\date\DatePicker;

/* @var $model common\models\Excursion */
/* @var $form kartik\form\ActiveForm */
/* @var $excursionDaysRangeRepeat common\models\excursion\ExcursionDaysRangeRepeat[] */
?>

<div class="panel panel-default">
    <div class="panel-body">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_voucher_info4',
            'widgetBody' => '.excursion_days_range_repeat-body',
            'widgetItem' => '.excursion_days_range_repeat-item',
            'min' => 0,
            'insertButton' => '.add-excursion_days_range_repeat-item',
            'deleteButton' => '.remove-excursion_days_range_repeat-item',
            'model' => $excursionDaysRangeRepeat[0],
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
                    <div class="btn btn-xs btn-success add-excursion_days_range_repeat-item">+</div>
                </div>
            </div>
            <div class="panel-body excursion_days_range_repeat-body">
                <?php foreach ($excursionDaysRangeRepeat as $i => $item): ?>
                    <div class="col-lg-2 excursion_days_range_repeat-item">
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

                        <?php if (!$model->isNewRecord) {
                            echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);

                            echo $form->field($item, "[{$i}]excursion_id")->hiddenInput(['class' => 'voucher_info_tour_core_id4'])->label(false);
                        } ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-excursion_days_range_repeat-item']) ?>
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
    $(".form_wrapper_voucher_info4").on('afterInsert', function(e, item) {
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
