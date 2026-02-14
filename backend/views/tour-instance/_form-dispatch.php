<?php

use wbraganca\dynamicform\DynamicFormWidget;
use common\models\Tour;
use common\models\tour\TourAirline;
use common\models\tour\TourBasketInfoVoyage;
use kartik\datetime\DateTimePicker;
use common\models\City;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $tourAirline TourAirline[] */
/* @var $form kartik\form\ActiveForm */
/* @var $model common\models\Tour */
/* @var $tourBasketInfoVoyage TourBasketInfoVoyage[] */
?>

<div class="panel-default">
    <div class="panel-heading">
        Передвижение
    </div>
    <div class="panel-body" style="padding: 0;">
        <div class="row">
            <div class="col-lg-4">
                <div class="row">
                    <div class="col-lg-12 tour__bus-block">
                        <?= $form->field($model, 'bus')->radioList([
                            0 => 'Самолет',
                            1 => 'Автобус'
                        ])->label(false); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_airline', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.tour-airline-body', // required: css class selector
    'widgetItem' => '.tour-airline-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-tour-airline-item', // css class
    'deleteButton' => '.remove-tour-airline-item', // css class
    'model' => $tourAirline[0],
    'formId' => 'tour-form',
    'formFields' => [
        'tour_id',
        'time_departure',
        'time_arrival',
        'city_from',
        'city_to',
        'flight_name',
        'company_name',
        'class',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Отправление и прибытие
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-tour-airline-item">+</div>
            </div>
        </div>
        <div class="panel-body tour-airline-body">
            <div class="row hidden">
                <div class="col-lg-4 hidden">
                    <div class="row">
                        <div class="col-lg-12">
                            <?= $form->field($tourBasketInfoVoyage[1], "[1]title")->textInput(['type' => 'text'])->label('Время пути') ?>
                            <?= $form->field($tourBasketInfoVoyage[1], "[1]id")->hiddenInput()->label(false) ?>
                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($tourBasketInfoVoyage[1], "[1]tour_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                            <?php } ?>
                            <?= $form->field($tourBasketInfoVoyage[1], "[1]type")->hiddenInput(['value' => TourBasketInfoVoyage::TYPE_TIME])->label(false) ?>
                            <br>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 hidden">
                    <div class="row">
                        <div class="col-lg-12">
                            <?= $form->field($tourBasketInfoVoyage[0], "[0]title")->textInput(['type' => 'text'])->label('Рейс') ?>
                            <?= $form->field($tourBasketInfoVoyage[0], "[0]id")->hiddenInput()->label(false) ?>
                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($tourBasketInfoVoyage[0], "[0]tour_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                            <?php } ?>
                            <?= $form->field($tourBasketInfoVoyage[0], "[0]type")->hiddenInput(['value' => TourBasketInfoVoyage::TYPE_VOYAGE])->label(false) ?>
                            <br>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <?= $form->field($tourBasketInfoVoyage[1], "[2]id")->hiddenInput()->label(false) ?>
                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($tourBasketInfoVoyage[1], "[2]tour_id")->hiddenInput(['value' => $model->id])->label(false) ?>
                            <?php } ?>
                            <?= $form->field($tourBasketInfoVoyage[1], "[2]type")->hiddenInput(['value' => TourBasketInfoVoyage::TYPE_TIME])->label(false) ?>
                            <br>
                        </div>
                    </div>
                </div>
            </div>

            <?php foreach ($tourAirline as $i => $item): ?>
                <div class="row tour-airline-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]time_departure")->widget(DateTimePicker::className(), [
                                    'pluginOptions' => [
                                        'format' => 'dd.mm.yyyy hh:ii',
                                    ],
                                    'options' => [
                                        'class' => 'widget_time_departure',
                                        'autocomplete' => 'off',
                                        'value' => (new \DateTime($item->time_departure))->format('d.m.Y H:i'),
                                    ]
                                ]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]time_arrival")->widget(DateTimePicker::className(), [
                                    'pluginOptions' => [
                                        'format' => 'dd.mm.yyyy hh:ii',
                                    ],
                                    'options' => [
                                        'class' => 'widget_time_departure',
                                        'autocomplete' => 'off',
                                        'value' => (new \DateTime($item->time_arrival))->format('d.m.Y H:i'),
                                    ],
                                ]) ?>
                            </div>

                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]city_from")->dropDownList(
                                    City::getArrayForDropdown(),
                                    ['prompt' => 'Выберете город...', 'class' => 'form-control', 'id' => "city_from_{$i}"]
                                )->label('Город отправления'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]city_to")->dropDownList(
                                    City::getArrayForDropdown(),
                                    ['prompt' => 'Выберете город...', 'class' => 'form-control', 'id' => "city_to_{$i}"]
                                )->label('Город прибытия'); ?>
                            </div>

                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]flight_name")->textInput(['type' => 'text']) ?>
                            </div>

                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]company_name")->textInput(['type' => 'text']) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]class")->dropDownList(
                                    TourAirline::getClasses(),
                                    ['prompt' => 'Выберете Класс...', 'class' => 'form-control', 'id' => "class_{$i}"]
                                )->label('Класс'); ?>
                            </div>

                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]time_of_travel")->textInput(['type' => 'text']) ?>
                            </div>

                            <div class="col-lg-4">
                                <?= $form->field($item, "[{$i}]weight")->textInput(['type' => 'number']) ?>
                            </div>
                        </div>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput(['class' => 'tour_airline_id'])->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]tour_id")->hiddenInput(['class' => 'tour_airline_tour_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour-airline-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2">
                    <?= $form->field($model, 'logo_airline')->fileInput(['accept' => 'image/*']) ?>
                </div>
                <div class="col-lg-4">
                    <?php if ($model->logo_airline) { ?>
                        <img src="<?= $model->getImageLogoAirline() ?>" style="height: 50px">
                        <?= Html::a(
                            'Удалить',
                            ['tour-instance/delete-logo-airline', 'id' => $model->id],
                            [
                                'class' => 'text-danger',
                                'data-method' => 'post',
                                'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                            ]
                        ) ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_tour_airline").on("afterInsert", function(e, item) {        
        $(this).find(".tour_airline_tour_id").val("'.$model->id.'");    
        $(item).find(".tour_airline_id").remove();    
        
        $(".widget_time_departure").each(function() {
             $(this).datetimepicker({
                autoclose: "true",
                format: "dd.mm.yyyy hh:ii"                           
             });          
        });              
    });
';
$this->registerJs($js);
?>
