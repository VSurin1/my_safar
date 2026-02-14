<?php

use frontend\models\form\visa\VisaOrderForm;
use kartik\form\ActiveForm;

/* @var $model VisaOrderForm */
/* @var $form ActiveForm */
?>

<div class="form-group find-tour__select input-date" data-text="Заполните поле">
    <?= $form->field($model, "date")->textInput([
        'placeholder' => 'Дата путешествия',
        'id' => 'calendar-date',
        'readonly' => 'true',
        'autocomplete' => 'off',
        'data-show-day' => 'true',
    ])->label(false) ?>

    <div class="input-date__calendar calendar">
        <div class="calendar__header">
            <div class="calendar__selects">
                <div id="months" class="custom-select custom-select__calendar">
                    <div class="custom-select__header">
                        <span class="custom-select__val">
                          Январь
                        </span>
                        <div class="select_arrow">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow"></use>
                            </svg>
                        </div>
                    </div>
                    <div class="custom-select__body">
                    </div>
                    <div class="select_arrow select_next_month_arrow">
                        <svg class="">
                            <use xlink:href="/img/icons/icons.svg#arrow"></use>
                        </svg>
                    </div>
                </div>
                <div id="year" class="custom-select custom-select__calendar">
                    <div class="custom-select__header">
                        <span class="custom-select__val">
                          <?= date('Y'); ?>
                        </span>
                        <div class="select_arrow">
                            <svg class="">
                                <use xlink:href="/img/icons/icons.svg#arrow"></use>
                            </svg>
                        </div>
                    </div>
                    <div class="custom-select__body">
                    </div>
                </div>
            </div>
            <div class="calendar__weeks calendar-grid">
                <div class="calendar-grid__item">Пн</div>
                <div class="calendar-grid__item">Вт</div>
                <div class="calendar-grid__item">Ср</div>
                <div class="calendar-grid__item">Чт</div>
                <div class="calendar-grid__item">Пт</div>
                <div class="calendar-grid__item">Сб</div>
                <div class="calendar-grid__item">Вс</div>
            </div>
        </div>
        <div class="calendar__body">
            <div class="calendar-grid calendar__days"></div>
        </div>
    </div>
</div>