<?php

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $modelBigTicket common\models\avia\AviaTicket */
/* @var $modelAviaLuggageByHand common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByHandForBigTicket common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggage common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByLuggageForBigTicket common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversize common\models\avia\AviaLuggage */
/* @var $modelAviaLuggageByOversizeForBigTicket common\models\avia\AviaLuggage */
/* @var $aviaTicketAgentPrices common\models\avia\AviaTicketAgentPrices[] */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tab-pane active in" id="link-main-information" role="tabpanel">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-3">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="col-md-12 block-radio__buttons" style="display: flex; gap: 10px;">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flight" id="one-side" value="one-side" <?= !empty($model->bigTicket) ? '' : 'checked' ?> >
                                <label class="form-check-label" for="one-side">
                                    В одну сторону
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flight" id="two-side" value="two-side" <?= !empty($model->bigTicket) ? 'checked' : '' ?> >
                                <label class="form-check-label" for="two-side">
                                    В две стороны
                                </label>
                            </div>
                        </div>

                        <!-- Табы отправления и прибытия -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item active" id="tab-departure">
                                <a class="nav-link" data-toggle="tab" href="#link-departure" role="tab">Отправление</a>
                            </li>
                            <li class="nav-item" id="tab-arrival">
                                <a class="nav-link" data-toggle="tab" href="#link-arrival" role="tab">Прибытие</a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3 mb-5">
                            <!-- Билет в одну сторону -->
                            <div class="tab-pane active in" id="link-departure" role="tabpanel">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 p-3">
                                            <div class="panel panel-default">
                                                <div class="panel-body">
                                                    <?= $this->render('_ticket-form', [
                                                        'form' => $form,
                                                        'model' => $model,
                                                        'modelAviaLuggageByHand' => $modelAviaLuggageByHand,
                                                        'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggage,
                                                        'modelAviaLuggageByOversize' => $modelAviaLuggageByOversize,
                                                        'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
                                                        'type' => 'departure',
                                                    ]) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Билет с возвратом сторону -->
                            <div class="tab-pane fade in" id="link-arrival" role="tabpanel">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 p-3">
                                            <div class="panel panel-default">
                                                <div class="panel-body">
                                                    <?= $this->render('_ticket-form', [
                                                        'form' => $form,
                                                        'model' => $modelBigTicket,
                                                        'modelAviaLuggageByHand' => $modelAviaLuggageByHandForBigTicket,
                                                        'modelAviaLuggageByLuggage' => $modelAviaLuggageByLuggageForBigTicket,
                                                        'modelAviaLuggageByOversize' => $modelAviaLuggageByOversizeForBigTicket,
                                                        'aviaTicketAgentPrices' => $aviaTicketAgentPrices,
                                                        'type' => 'arrival',
                                                    ]) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<'JS'
    $(document).ready(function() {
        if ($('#one-side').prop('checked')) {
            $('#tab-arrival').hide();   
            $('#aviaticket-arrival-time_departure').val(1);
            $('#aviaticket-arrival-short_name_avia_company').val(1);
            $('#arrival-aviaticket-flight_name').val(1);
            $('#arrival-aviaticket-class').val('economy');
            $('#aviaticket-arrival-time_arrival').val(1);
        }
        
        $('input[type=radio][name=flight]').change(function() {
            if (this.value == 'two-side') {
                $('#tab-arrival').show();
                $('#aviaticket-arrival-time_departure').val('');
                $('#aviaticket-arrival-short_name_avia_company').val('');
                $('#arrival-aviaticket-flight_name').val('');
                $('#arrival-aviaticket-class').val('economy');
                $('#aviaticket-arrival-time_arrival').val('');                
            } else {
                $('#tab-arrival').hide();
                $('#tab-departure a').click();
                $('#aviaticket-arrival-time_departure').val(1);
                $('#aviaticket-arrival-short_name_avia_company').val(1);
                $('#arrival-aviaticket-flight_name').val(1);
                $('#arrival-aviaticket-class').val('economy');
                $('#aviaticket-arrival-time_arrival').val(1);                
            }
        });
    });
JS;
$this->registerJs($js);
?>
