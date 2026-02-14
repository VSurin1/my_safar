<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
?>

<div class="tour-core-form">

    <?php $form = ActiveForm::begin(['id' => 'excursion-form']); ?>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">Критерии экскурсии</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">Туроператор</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-3" role="tab">Галерея</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-4" role="tab">Настройка дат</a>
        </li>
    </ul>

    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-0" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-main', compact(
                            'model', 'form', 'cities', 'countries'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-1" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-criteria', compact(
                            'model', 'form'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-2" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-guide', compact(
                            'model', 'form'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-3" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-gallery', compact(
                            'model', 'form', 'excursionGallery'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-4" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-days', compact(
                            'model', 'form', 'excursionDaysInfo', 'excursionDaysRange', 'excursionDaysRangeRepeat'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
