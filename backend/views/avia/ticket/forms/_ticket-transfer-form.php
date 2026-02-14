<?php

use common\models\avia\AviaTransfer;
use common\models\City;
use kartik\select2\Select2;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var AviaTransfer $model */
/* @var $type string 'departure', 'arrival' */

$key = time() . $model->id;
?>
<div class="flight-form col-md-12">
    <div class="row">
        <div class="col-md-12">
            <h3>Перелет</h3>
            <hr>
        </div>

        <div class="col-md-4">
            <?php $idTimeDeparture = 'time_departure_' . time() . $model->id; ?>
            <?= Html::label('Время отправления', $idTimeDeparture) ?>
            <?= Html::textInput('AviaTransfer['.$type.']['.$key.'][time_departure]', (new \DateTime($model->time_departure))->format('d.m.Y H:i'), [
                'class' => 'form-control widget_time_departure',
                'autocomplete' => 'off',
                'id' => $idTimeDeparture,
            ]) ?>
        </div>

        <div class="col-md-4">
            <?php $idTimeArrival = 'time_arrival_' . time() . $model->id; ?>
            <?= Html::label('Время прибытия', $idTimeArrival) ?>
            <?= Html::textInput('AviaTransfer['.$type.']['.$key.'][time_arrival]', (new \DateTime($model->time_arrival))->format('d.m.Y H:i'), [
                'class' => 'form-control widget_time_arrival',
                'autocomplete' => 'off',
                'id' => $idTimeArrival,
            ]) ?>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <?php $id = 'flight_name_' . time() . $model->id; ?>
                <?= Html::label('Рейс', $id, ['class' => 'control-label']) ?>
                <?= Html::activeTextInput($model, '['.$type.']['.$key.']flight_name', [
                    'class' => 'form-control',
                    'maxlength' => true,
                    'id' => $id,
                    'value' => $model->flight_name
                ]) ?>
            </div>
        </div>

        <div class="col-md-4">
            <?php $idFlightWaitTime = 'flight_wait_time_' . time() . $model->id; ?>
            <?= Html::label('Время ожидания', $idFlightWaitTime) ?>
            <?= TimePicker::widget([
                'name' => 'AviaTransfer['.$type.']['.$key.'][flight_wait_time]',
                'value' => $model->flight_wait_time,
                'pluginOptions' => [
                    'showSeconds' => false,
                    'showMeridian' => false,
                ],
                'options' => [
                    'class' => 'form-control widget_time_arrival',
                    'autocomplete' => 'off',
                    'id' => $idFlightWaitTime,
                ]
            ]); ?>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <?php $id = 'class_' . time() . $model->id; ?>
                <div class="form-group">
                    <?= Html::label('Класс', $id, ['class' => 'control-label']) ?>
                    <?= Select2::widget([
                        'name' => 'AviaTransfer['.$type.']['.$key.'][class]',
                        'data' => (new \common\models\avia\AviaTicket())->getClassArray(),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'id' => $id,
                            'class' => 'form-control',
                        ],
                        'value' => $model->class,
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <?php $id = 'city_departure_id_' . time() . $model->id; ?>
                <div class="form-group">
                    <?= Html::label('Город', $id, ['class' => 'control-label']) ?>
                    <?= Select2::widget([
                        'name' => 'AviaTransfer['.$type.']['.$key.'][city_departure_id]',
                        'data' => City::getArrayForDropdown(),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'id' => $id,
                            'class' => 'form-control',
                        ],
                        'value' => $model->city_departure_id,
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <?php $id = 'avia_airline_' . time() . $model->id; ?>
                <?= Html::label('Название авиакомпании', $id, ['class' => 'control-label']) ?>
                <?= Html::activeDropDownList($model, '['.$type.']['.$key.']avia_airline_id',
                    \common\models\avia\AviaAirline::getArrayAviaAirlineForDropdown(),
                    ['class' => 'form-control', 'id' => $id]
                ) ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <?php $id = 'desc_avia_company_' . time() . $model->id; ?>
                <?= Html::label('Описание', $id, ['class' => 'control-label']) ?>
                <?= Html::activeTextarea($model, '['.$type.']['.$key.']desc_avia_company', [
                    'class' => 'form-control',
                    'maxlength' => true,
                    'id' => $id,
                    'value' => $model->desc_avia_company
                ]) ?>
            </div>
        </div>

        <div class="col-md-12 text-right">
            <button type="button" class="btn btn-danger remove-flight-btn" style="margin-bottom:25px;">Удалить</button>
        </div>
    </div>
</div>

<?php
$this->registerJs("
    $('#" . $idTimeDeparture . "').datetimepicker({
        format: 'dd.mm.yyyy hh:ii',
        autoclose: true,        
    });
    
    $('#" . $idTimeArrival . "').datetimepicker({
        format: 'dd.mm.yyyy hh:ii',
        autoclose: true,
    });    
");
?>