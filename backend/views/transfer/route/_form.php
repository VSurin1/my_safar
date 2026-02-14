<?php

use common\models\transfer\TransferRouteBasketInfo;
use common\models\transfer\Transfer;
use common\models\Country;
use common\models\City;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferRoute */
/* @var $form yii\widgets\ActiveForm */
/* @var $transferRouteBasketInfo TransferRouteBasketInfo[] */
/* @var $transferRouteCountry common\models\transfer\TransferRouteCountry[] */
/* @var $transferRouteCity common\models\transfer\TransferRouteCity[] */
/* @var $transferRouteTypeTransfer common\models\transfer\TransferRouteTypeTransfer[] */
?>

<div class="transfer-route-form">
    <?php $form = ActiveForm::begin(['id' => 'transfer-route-form']); ?>

    <?= $form->field($transferRouteCountry, 'country_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => Country::getArrayForDropdown([], false),
        'options' => [
            'placeholder' => 'Выберите страну',
        ],
    ])->label('Страна'); ?>

    <?= $form->field($transferRouteCity, 'city_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => City::getArrayForDropdown(),
        'options' => [
            'placeholder' => 'Выберите город',
        ],
    ])->label('Город'); ?>

    <?= $form->field($model, 'place_departure')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'place_arrival')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($transferRouteTypeTransfer, 'transfer_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => Transfer::getArrayForDropdownWithoutDeleted([], false),
        'options' => [
            'placeholder' => 'Выберите трансфер',
        ],
    ])->label('Тип трансфера'); ?>

    <div class="panel panel-default">
        <div class="tab-content mt-3 mb-5">
            <div class="tab-pane fade  active in" id="link-0" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_form-advantages', compact('form', 'model', 'transferRouteBasketInfo')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
