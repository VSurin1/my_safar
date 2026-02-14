<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
/* @var $tourCoreServices common\models\tour\TourCoreServices[] */
/* @var $tourCoreMark common\models\tour\TourCoreMark[] */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $tourNight common\models\tour\TourNight[] */
/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[] */
/* @var $additionalServiceSearchModel common\models\service\search\AdditionalServiceSearch */
/* @var $additionalServiceDataProvider yii\data\ActiveDataProvider */
?>

<div class="tour-core-form">
    <?php $form = ActiveForm::begin(['id' => 'tour-form']); ?>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">Материалы тура</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-3" role="tab">Описание для страницы оформления тура</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-4" role="tab">Услуги под запрос</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">Настройка ваучера</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-settings" role="tab">Настройки</a>
        </li>
    </ul>

    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-0" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-main', compact(
                            'model', 'form', 'modelTourHotels', 'tourCoreCountryFrom',
                            'tourCoreCountryTo', 'tourCoreCityFrom', 'tourCoreCityTo', 'tourNight', 'tourCoreTypeRooms'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-1" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-voucher', compact('model', 'form', 'tourCoreVoucherInfo')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-2" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-tour', compact('model', 'form', 'tourCoreProgram', 'tourCoreGallery')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-3" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-order', compact('model', 'form', 'tourCoreMark')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-4" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-tour-services', compact('model', 'form', 'tourCoreServices')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade in" id="link-settings" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-tour-settings', compact('model', 'form', 'additionalServiceSearchModel', 'additionalServiceDataProvider')) ?>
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
