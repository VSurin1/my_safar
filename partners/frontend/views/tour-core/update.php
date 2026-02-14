<?php

use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $tourCoreModel common\models\TourCore */
/* @var $tourModel common\models\Tour | null */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
/* @var $tourFlightsDeparture common\models\tour_flight\TourFlightDeparture[] */
/* @var $tourFlightsArrival common\models\tour_flight\TourFlightArrival[] */
/* @var $tourAccommodations common\models\TourAccommodation[] */
/* @var $tourTransports common\models\TourTransport[] */
/* @var $tourAirline common\models\tour\TourAirline[] */
/* @var $tourBasketInfoVoyage common\models\tour\TourBasketInfoVoyage[] */
/* @var $tourBasketInfoBenefit common\models\tour\TourBasketInfoFlight[] */
/* @var $tourBasketInfoAdditionally common\models\tour\TourBasketInfoAdditionally[] */
/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[] */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?= Url::to(['tour-core/index']) ?>">Туры</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Публикация тура
                </li>
            </ol>
        </nav>
    </div>
</div>
<div class="card">
    <div class="card-body p-4">
        <h5 class="card-title">Публикация</h5>
        <hr />
        <div class="form-body mt-4">
            <div id="smartwizard">
                <?= $this->render('partials/tour/nav-steps') ?> <br>

                <?php $form = ActiveForm::begin(['id' => 'tour-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>
                    <div class="tab-content">
                        <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                            <h3>Основная информация</h3>

                            <?= $this->render('forms/tour-core', [
                                'form' => $form,
                                'tourCoreModel' => $tourCoreModel,
                                'tourCoreCountryFrom' => $tourCoreCountryFrom,
                                'tourCoreCityFrom' => $tourCoreCityFrom,
                                'tourCoreCountryTo' => $tourCoreCountryTo,
                                'tourCoreCityTo' => $tourCoreCityTo,
                                'modelTourHotels' => $modelTourHotels,
                                'tourCoreTypeRooms' => $tourCoreTypeRooms,
                            ]) ?>
                        </div>
                        <div id="step-2" class="tab-pane" role="tabpanel" aria-labelledby="step-2">
                            <?= $this->render('partials/tour/list-tours', ['tourCoreModel' => $tourCoreModel]) ?>

                            <h3>Создание новой даты тура</h3>
                            <div class="col-lg-12">
                                <div class="border border-3 p-4 rounded">
                                    <?= $this->render('@partners/frontend/views/tour-instance/forms/tour-date', ['form' => $form, 'tourModel' => $tourModel]) ?>

                                    <div class="card-body">
                                        <?= $this->render('@partners/frontend/views/tour-instance/partials/tab-steps') ?>

                                        <div class="tab-content py-3">
                                            <?php $this->render('@partners/frontend/views/tour-instance/forms/tour-departure', [
                                                    'form' => $form,
                                                    'tourFlightsDeparture' => $tourFlightsDeparture,
                                            ]) ?>
                                            <?php $this->render('@partners/frontend/views/tour-instance/forms/tour-arrival', [
                                                'form' => $form,
                                                'tourFlightsArrival' => $tourFlightsArrival,
                                            ]) ?>
                                            <?= $this->render('@partners/frontend/views/tour-instance/forms/tour-accommodation', [
                                                'form' => $form,
                                                'tourAccommodations' => $tourAccommodations,
                                                'tourModel' => $tourModel,
                                            ]) ?>
                                            <?= $this->render('@partners/frontend/views/tour-instance/forms/tour-transport', [
                                                'form' => $form,
                                                'tourTransports' => $tourTransports,
                                                'tourModel' => $tourModel,
                                            ]) ?>
                                            <?= $this->render('@partners/frontend/views/tour-instance/forms/tour-departure_arrival', [
                                                'form' => $form,
                                                'tourAirline' => $tourAirline,
                                                'model' => $tourModel,
                                                'tourBasketInfoVoyage' => $tourBasketInfoVoyage,
                                            ]) ?>
                                            <?php $this->render('@partners/frontend/views/tour-instance/forms/tour-benefits', [
                                                'form' => $form,
                                                'model' => $tourModel,
                                                'tourBasketInfoBenefit' => $tourBasketInfoBenefit,
                                            ]) ?>
                                            <?php $this->render('@partners/frontend/views/tour-instance/forms/tour-additionally', [
                                                'form' => $form,
                                                'model' => $tourModel,
                                                'tourBasketInfoAdditionally' => $tourBasketInfoAdditionally,
                                            ]) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="step-3" class="tab-pane" role="tabpanel" aria-labelledby="step-3">
                            <?= $this->render('forms/tour-core-voucher', ['form' => $form, 'tourCoreModel' => $tourCoreModel]) ?>
                            <?= $this->render('forms/tour-core-voucher-fields', ['form' => $form, 'tourCoreModel' => $tourCoreModel, 'tourCoreVoucherInfo' => $tourCoreVoucherInfo,]) ?>
                        </div>
                        <div id="step-4" class="tab-pane" role="tabpanel" aria-labelledby="step-4">
                            <?= $this->render('forms/tour-core-main-photo', ['form' => $form, 'tourCoreModel' => $tourCoreModel]) ?>
                            <?= $this->render('forms/tour-core-text-fields', ['form' => $form, 'tourCoreModel' => $tourCoreModel]) ?>
                            <?= $this->render('forms/tour-core-gallery', ['form' => $form, 'tourCoreModel' => $tourCoreModel, 'tourCoreGallery' => $tourCoreGallery]) ?>
                            <?= $this->render('forms/tour-core-programs', ['form' => $form, 'tourCoreModel' => $tourCoreModel, 'tourCoreProgram' => $tourCoreProgram]) ?>
                        </div>
                    </div>

                    <?php if (!empty($tourCoreModel->id)) { ?>
                        <?= $form->field($tourCoreModel, "id")->hiddenInput(['id' => 'tourcore-id'])->label(false) ?>
                    <?php } ?>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>