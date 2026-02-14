<?php

use common\models\avia\AviaAirline;
use common\models\City;
use yii\helpers\Html;
use kartik\select2\Select2;
use kartik\datetime\DateTimePicker;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\avia\AviaTicket */
/* @var $modelAviaLuggageByHand common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggage common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversize common\models\avia\AviaLuggage */
/* @var $aviaTicketAgentPrices common\models\avia\AviaTicketAgentPrices[] */
/* @var $type string 'departure', 'arrival' */
?>

<div class="row">
    <div class="col-md-12">
        <h3>Отправление</h3>
        <hr>
    </div>

    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, "[$type]time_departure")->widget(DateTimePicker::className(), [
                    'pluginOptions' => [
                        'format' => 'dd.mm.yyyy hh:ii',
                    ],
                    'options' => [
                        'class' => 'widget_time_departure',
                        'autocomplete' => 'off',
                        'value' => (new \DateTime($model->time_departure))->format('d.m.Y H:i'),
                    ]
                ]) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, "[$type]city_departure_id")->widget(Select2::class, [
                    'data' => City::getArrayForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => ['id' => $type . '-aviaticket-city_departure_id']
                ]) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, "[$type]avia_airline_id")->widget(Select2::class, [
                    'data' => AviaAirline::getArrayAviaAirlineForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => ['id' => $type . '-aviaticket-avia_airline_id']
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, "[$type]short_name_avia_company")->textInput([
                    'maxlength' => true,
                    'options' => ['id' => $type . '-aviaticket-short_name_avia_company'],
                ]) ?>
            </div>

            <div class="col-md-4 d-flex" style="align-items: center;">
                <?= $form->field($model, "[$type]fileImageAviaCompany")->fileInput([
                    'options' => ['id' => $type . '-aviaticket-fileimageaviacompany'],
                ]) ?>

                <?php if ($model->image_avia_company) { ?>
                    <img src="<?= $model->getLinkToImageAviaCompany() ?>" style="max-height: 35px;">
                <?php } ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, "[$type]flight_name")->textInput([
                    'maxlength' => true,
                    'id' => $type . '-aviaticket-flight_name',
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, "[$type]class")->dropDownList(
                    $model->getClassArray(),
                    [
                        'prompt' => '',
                        'id' => $type . '-aviaticket-class',
                    ]
                ) ?>
            </div>
        </div>
    </div>
</div>

<!-- Блок для формы добавления перелета AJAX-->
<div class="row add-flight-<?= $type ?>">
    <?php foreach ($model->aviaTransfers as $aviaTransfer) { ?>
        <?= $this->render('_ticket-transfer-form', ['model' => $aviaTransfer, 'type' => $type]) ?>
    <?php } ?>
</div>

<div class="row">
    <div class="col-md-12">
        <h3>Прибытие</h3>
        <hr>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, "[$type]time_arrival")->widget(DateTimePicker::className(), [
            'pluginOptions' => [
                'format' => 'dd.mm.yyyy hh:ii',
            ],
            'options' => [
                'class' => 'widget_time_arrival',
                'autocomplete' => 'off',
                'value' => (new \DateTime($model->time_arrival))->format('d.m.Y H:i'),
            ]
        ]) ?>
    </div>
    <div class="col-md-4">
        <?= $form->field($model, "[$type]city_arrival_id")->widget(Select2::class, [
            'data' => City::getArrayForDropdown(),
            'theme' => Select2::THEME_DEFAULT,
        ]) ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h3>Общие</h3>
        <hr>
    </div>
</div>
<div class="row">
    <div class="col-md-3">
        <?= Html::label('Время пути') ?>
        <?= TimePicker::widget([
            'name' => 'AviaTicket['.$type.'][travel_time]',
            'value' => $model->travel_time,
            'pluginOptions' => [
                'showSeconds' => false,
                'showMeridian' => false,
            ],
            'options' => [
                'class' => 'form-control widget_travel_time',
                'autocomplete' => 'off',
                'id' => $type . '-aviaticket-travel_time',
            ]
        ]); ?>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="d-flex">
            <div class="form-group">
                <?= Html::button('Добавить перелет', ['class' => 'btn btn-primary add-flight-btn-' . $type, 'style' => 'margin-top: 25px']) ?>
            </div>
            <div class="form-group">
                <?= Html::button('Добавить багаж', ['class' => 'btn btn-primary add-luggage-btn', 'style' => 'margin-top: 25px; margin-left: 15px']) ?>
            </div>
        </div>
    </div>
</div>

<?= $this->render('_luggage-form', [
    'form' => $form,
    'model' => $model,
    'type' => $type,
    'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
    'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
    'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
    'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
]) ?>

<?php
$js = <<<JS
    $(document).ready(function() {
        // Удаление блока перелета при клике на кнопку "Удалить"
        $(document).on('click', '.remove-flight-btn', function() {
            $(this).closest('.flight-form').remove();
        });
        
        // Показывать форму для добавления перелета при клике на кнопку "Добавить перелет"
        $('.add-flight-btn-$type').click(function() {                
            $.ajax({
                url: '/avia/ticket/get-avia-transfer-from?type=$type',
                type: 'GET',
                dataType: 'json', 
                success: function(response) {
                    let className = '.add-flight-$type';
                    $(className).append(response.data.view);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
JS;
$this->registerJs($js);
?>
