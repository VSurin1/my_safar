<?php

use common\models\Country;
use common\models\City;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;

/* @var $model common\models\avia\AviaDirection */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'country_departure_id')->widget(Select2::class, [
                    'data' => Country::getArrayForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                ]) ?>

                <?= $form->field($model, 'city_departure_id')->widget(DepDrop::classname(), [
                    'type' => DepDrop::TYPE_SELECT2,
                    'data' => ArrayHelper::getColumn(City::getArrayForDropdownForCountries($model->countryDeparture), 'name'),
                    'pluginOptions'=>[
                        'depends' => ['aviadirection-country_departure_id'],
                        'placeholder' => '',
                        'url' => Url::to(['/avia/direction/sub-city-departure']),
                    ]
                ]); ?>

                <?= $form->field($model, 'country_arrival_id')->widget(Select2::class, [
                    'data' => Country::getArrayForDropdown(),
                    'theme' => Select2::THEME_DEFAULT,
                ]) ?>

                <?= $form->field($model, 'city_arrival_id')->widget(DepDrop::classname(), [
                    'type' => DepDrop::TYPE_SELECT2,
                    'data' => ArrayHelper::getColumn(City::getArrayForDropdownForCountries($model->countryArrival), 'name'),
                    'pluginOptions'=>[
                        'depends' => ['aviadirection-country_arrival_id'],
                        'placeholder' => '',
                        'url' => Url::to(['/avia/direction/sub-city-arrival']),
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>