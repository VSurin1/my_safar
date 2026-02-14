<?php

use yii\web\View;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use frontend\assets\TransferAsset;
use frontend\models\form\transfer\TransferForm;
use common\models\Country;
use common\models\CountryType;

/* @var $this View */
/* @var $model TransferForm */

$this->title = 'Туры - Трансфер';
TransferAsset::register($this);
?>
<section class="offer page-transfer-search">
    <div class="container">
        <h1 class="offer__title">
            Удобный Трансфер по лучшим ценам
        </h1>
        <div class="offer__description">
            Индивидуальный транфер только для вас и вашей семьи,  <br>
            Наш транфер - это комфор по оптимальной цене.
        </div>
        <div class="offer__form">
            <?php $form = ActiveForm::begin([
                'method' => 'GET',
                'action' => ['transfer/order'],
            ]); ?>
                <div class="form__inputs">
                    <div class="form__input_block citystart">
                        <?= $form->field($model, "from_country")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => Country::getArrayForDropdown([CountryType::TYPE_TRANSFER]),
                            'options' => [
                                'placeholder' => 'Страна отправления',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="form__input_block citystart">
                        <?= $form->field($model, "from_city")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => $model->from_country ? $model::getCityForDropdown($model->from_country) : [],
                            'options' => [
                                'placeholder' => 'Город',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="form__input_block citystart">
                        <?= $form->field($model, "airport")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => $model->from_city ? $model::getAirportsForDropdown($model->from_city) : [],
                            'options' => [
                                'placeholder' => 'Аэропорт',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="form__input_block data input-date">
                        <?= $this->render('partials/calendar', ['form' => $form, 'model' => $model]) ?>
                    </div>

                    <div class="form__input_block tourists">
                        <?= $form->field($model, 'count_people')->textInput(['type' => 'number', 'min' => 1, 'maxlength' => true, 'placeholder' => 'Количество человек'])->label(false) ?>
                    </div>

                    <div class="form__input_block transfer">
                        <?= $form->field($model, "transfer")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => $model::getTransfersForDropdown(),
                            'options' => [
                                'placeholder' => 'Вид трансфера',
                            ],
                        ])->label(false) ?>
                    </div>
                </div>

                <div class="d-flex transfer-block-guide">
                    <div class="checkbox flex-column d-flex">
                        <label class="toggler-wrapper style-1 ">
                            <input type="checkbox" name="TransferForm[guide_is]' ?>" value="1">
                            <div class="toggler-slider">
                                <div class="toggler-knob"></div>
                            </div>
                        </label>
                        <span>Нужен гид</span>
                    </div>
                    <div>
                        <button type="submit" class="find-transfer__btn btn">Найти</button>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    <div class="offer__partners">
        <div class="partners__box">
            <div class="partners__block">
                <img src="/img/partners/logo-partner-1.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-2.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-3.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-4.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-5.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-6.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-7.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-1.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-2.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-3.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-4.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-5.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-6.svg" alt="partners">
            </div>
            <div class="partners__block">
                <img src="/img/partners/logo-partner-7.svg" alt="partners">
            </div>
        </div>
    </div>
</section>