<?php

use yii\web\View;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use frontend\assets\VisaAsset;
use frontend\models\form\visa\VisaOrderForm;

/* @var $this View */
/* @var $model VisaOrderForm */

$this->title = 'Туры -  Виза';
VisaAsset::register($this);
?>

<section class="offer offer-visa">
    <div class="container">
        <h1 class="offer__title">
            Визы - быстро и не дорого
        </h1>
        <div class="offer__description">
            Отслеживайте статус паспорта в личном кабинете <br>
            Специальные условия для наших клиентов!
        </div>
        <div class="offer__form offer__form-visa">
            <?php $form = ActiveForm::begin([
                'method' => 'GET',
                'action' => ['visa/order'],
            ]); ?>
                <div class="form__inputs">
                    <div class="form__input_block form__input_block-gra citystart">
                        <?= $form->field($model, "country_id")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => $model::getCountriesForDropdown(),
                            'options' => [
                                'placeholder' => 'Гражданин страны',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="form__input_block form__input_block-vid citystart">
                        <?= $form->field($model, "visa_view_id")->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => $model::getVisaViewForDropdown(0),
                            'options' => [
                                'placeholder' => 'Вид визы',
                            ],
                        ])->label(false) ?>
                    </div>

                    <div class="form__input_block form__input_block_count-people package">
                        <?= $form->field($model, 'people_count')->textInput(['type' => 'number', 'min' => 1, 'maxlength' => true, 'placeholder' => 'Количество человек'])->label(false) ?>
                    </div>

                    <div class="form__input_block form__input_block-calendar data input-date"">
                        <?= $this->render('partials/calendar', ['form' => $form, 'model' => $model]) ?>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="checkbox flex-column d-flex">
                        <label class="toggler-wrapper style-1 ">
                            <input type="checkbox" name="VisaOrderForm[transfer]' ?>" value="1">
                            <div class="toggler-slider">
                                <div class="toggler-knob"></div>
                            </div>
                        </label>
                        <span>Нужен <br> трансфер</span>
                    </div>

                    <div>
                        <button type="submit" class="find-visa__btn btn">Заказать</button>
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