<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use kartik\date\DatePicker;

/* @var $model common\models\Excursion */
/* @var $form kartik\form\ActiveForm */
/* @var $excursionDaysInfo common\models\excursion\ExcursionDaysInfo[] */
/* @var $excursionDaysRange common\models\excursion\ExcursionDaysRange[] */
/* @var $excursionDaysRangeRepeat common\models\excursion\ExcursionDaysRangeRepeat[] */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?php DynamicFormWidget::begin([
                    'widgetContainer' => 'form_wrapper_voucher_info2',
                    'widgetBody' => '.voucher_info-body',
                    'widgetItem' => '.voucher_info-item',
                    'min' => 0,
                    'insertButton' => '.add-voucher_info-item',
                    'deleteButton' => '.remove-voucher_info-item',
                    'model' => $excursionDaysInfo[0],
                    'formId' => 'excursion-form',
                    'formFields' => [
                        'date',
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
                        <?php foreach ($excursionDaysInfo as $i => $item): ?>
                            <div class="col-lg-2 voucher_info-item">
                                <?= $form->field($item, "[{$i}]date")->widget(DatePicker::class, [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'convertFormat' => true,
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'php:Y-m-d',
                                    ],
                                    'options' => [
                                        'autocomplete' => 'off',
                                        'class' => 'form-control picker excursionDaysInfo-picker'
                                    ],
                                ]) ?>

                                <?= $form->field($item, "[{$i}]price")->textInput(['maxlength' => true]) ?>

                                <?php if (!$model->isNewRecord) {
                                    echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);

                                    echo $form->field($item, "[{$i}]excursion_id")->hiddenInput(['class' => 'voucher_info_tour_core_id2'])->label(false);
                                } ?>

                                <div class="pull-right">
                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-voucher_info-item']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php DynamicFormWidget::end() ?>
            </div>
            <?= $this->render('_form-days-range', compact(
                'model', 'form', 'excursionDaysRange'
            )) ?>
            <!--?= $this->render('_form-days-range-repeat', compact(
                'model', 'form', 'excursionDaysRangeRepeat'
            )) ?-->
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    $(".form_wrapper_voucher_info2").on('afterInsert', function(e, item) {
        // excursion_id
        $(item).find(".voucher_info_tour_core_id2").val('$model->id');
        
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

<style>
    .datepicker.datepicker-inline {
        top: 64px;
        left: 15px;
    }
</style>
