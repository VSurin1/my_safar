<?php

use common\models\TourFlight;
use yii\helpers\Html;

use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Tour */
/* @var $tourFlightsDeparture TourFlight[] */
/* @var $tourFlightsArrival TourFlight[] */
/* @var $tourAccommodations common\models\TourAccommodation[] */
/* @var $tourTransports common\models\TourTransport[] */
/* @var $tourMadinahs common\models\tour\TourMadinah[] */
/* @var $tourMakkahs common\models\tour\TourMakkah[] */
/* @var $tourAirline common\models\tour\TourAirline[] */
/* @var $tourBasketInfoAdditionally common\models\tour\TourBasketInfoAdditionally[] */
/* @var $tourBasketInfoBenefit common\models\tour\TourBasketInfoBenefit[] */
/* @var $tourBasketInfoFlight common\models\tour\TourBasketInfoFlight[] */
/* @var $tourBasketInfoVoyage common\models\tour\TourBasketInfoVoyage[] */
/* @var $tourVisas common\models\tour\TourVisa[] */
/* @var $tourFoods common\models\tour\TourFood[] */
?>

<div class="tour-form">
    <?php $form = ActiveForm::begin(['id' => 'tour-form']); ?>

    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item active">
                    <a class="nav-link active" data-toggle="tab" href="#link-main-0" role="tab">Основная информация</a>
                </li>
            </ul>
            <div class="panel panel-default">
                <div class="tab-content mt-3 mb-5">
                    <div class="tab-pane fade  active in" id="link-main-0" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-main', compact(
                                            'form',
                                            'model',
                                            'tourVisas',
                                            'tourFoods',
                                    )) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="link-main-1" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-leader-group', compact('form', 'model')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-tabs" role="tablist">
                <?php if ($model->tourCore->is_flight) { ?>
                    <li class="nav-item active">
                        <a class="nav-link " data-toggle="tab" href="#link-6" role="tab">Отправление и прибытие</a>
                    </li>
                <?php } ?>
                <li class="nav-item <?= $model->tourCore->is_flight ? '' : 'active'?> ">
                    <a class="nav-link " data-toggle="tab" href="#link-3" role="tab">Трансфер</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= empty($model->tourCore->is_flight) ? 'active' : '' ?> " data-toggle="tab" href="#link-2" role="tab">
                        Проживание
                    </a>
                </li>
                <li class="nav-item hidden">
                    <a class="nav-link " data-toggle="tab" href="#link-8" role="tab">Дополнительно</a>
                </li>
            </ul>
            <div class="panel panel-default">
                <div class="tab-content mt-3 mb-5">
                    <div class="tab-pane fade" id="link-2" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-accommodation', compact('form', 'model', 'tourAccommodations')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade <?= $model->tourCore->is_flight ? '' : 'active in'?>" id="link-3" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-transport', compact('form', 'model', 'tourTransports')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade " id="link-4" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-madinah', compact('form', 'model', 'tourMadinahs')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="link-5" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-makkah', compact('form', 'model', 'tourMakkahs')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade <?= $model->tourCore->is_flight ? 'active in' : ''?>" id="link-6" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-dispatch', compact('form', 'model', 'tourAirline', 'tourBasketInfoVoyage')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="link-7" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-benefits', compact('form', 'model', 'tourBasketInfoBenefit', 'tourBasketInfoFlight')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="link-8" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-additionally', compact('form', 'model', 'tourBasketInfoAdditionally')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton(($model->isNewRecord ? 'Добавить' : 'Сохранить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
