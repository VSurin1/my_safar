<?php

use common\models\filter\Filter;
use frontend\models\form\visa\VisaOrderForm;
use frontend\components\calendars\calendarFullDays\CalendarFullDays;
use kartik\form\ActiveForm;

/* @var $modelVisaOrderForm VisaOrderForm */
?>

<?= CalendarFullDays::widget(['name' => 'visa']) ?>

<?php $form = ActiveForm::begin([
    'method' => 'GET',
    'action' => ['visa/order'],
    'id' => 'visa'
]); ?>
    <input type="hidden" class="visaCountry" name="<?= 'VisaOrderForm[country_id]' ?>" value="">
    <input type="hidden" class="visaViewCountry" name="<?= 'VisaOrderForm[visa_view_id]' ?>" value="">
    <input type="hidden" class="visaFormTransfer" name="<?= 'VisaOrderForm[transfer]' ?>" value="0">
    <input type="hidden" class="visaOrderFormDate" name="<?= 'VisaOrderForm[date]' ?>" value="<?= date('d.m.Y') ?>">

    <div class="form-visa__body">
        <div class="form-visa__search-line">

            <div data-select data-spoiler-close
                 class="form-visa__input form-visa__input_city _icon-location _input-item">
                <input readonly data-selected data-search-input type="text"
                       placeholder="<?= Yii::t('app', 'Гражданин страны') ?>"
                       name="Citizen_of_the_country"
                       class="_input-wrapper"
                       autocomplete="off">
                <div class="form-transfer__items items-dropdown items-dropdown_visa-cities">
                    <div class="items-dropdown__item">
                        <div class="items-dropdown__wrapper items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="visa_country_search" autocomplete="off" type="search"
                                       name="search city visa"
                                       placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                       class="items-dropdown__search-input">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach ($modelVisaOrderForm::getCountriesForDropdown() as $key => $item) { ?>
                                    <li class="items-dropdown__item visa_country_item" id="visa_country_<?= $key ?>">
                                        <label class="items-dropdown__label">
                                            <input data-search-input
                                                   class="inp-hidden" type="radio"
                                                   name="visa_country"
                                                   value="<?= $item ?>">
                                            <span data-serch-line
                                                  class="items-dropdown__content visa_country_input"
                                                  data-id="<?= $key ?>">
                                            <span class="items-dropdown__title"><?= $item ?></span>
                                        </span>
                                        </label>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>

                </div>
                <div id="visa_country_error" style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>

            <div class="form-visa__column">
                <div data-spoiler-close data-select
                     class="form-visa__input form-visa__input_type _icon-topic _input-item _bg-checked">
                    <input readonly data-selected data-search-input
                           class="form-visa__date _input-wrapper" type="text"
                           name="Visa_type" placeholder="<?= Yii::t('app', 'Вид визы') ?>"
                           autocomplete="off">
                    <div class="form-transfer__items items-dropdown items-dropdown_type-of-visa">
                        <div class="items-dropdown__item">
                            <div class="items-dropdown__wrapper items-dropdown__wrapper">
                                <ul data-simplebar class="items-dropdown__list items-dropdown__list_visa-list">
                                    <?php foreach (Filter::getVisaTypes() as $key => $item) { ?>
                                        <li class="items-dropdown__item visa_type_item" id="visa_type_<?= $item['id'] ?>">
                                            <label class="items-dropdown__label">
                                                <input data-search-input
                                                       class="inp-hidden"
                                                       type="radio"
                                                       name="visa_type"
                                                       value="<?= $item['title'] ?>">
                                                <span data-serch-line
                                                      class="items-dropdown__content visa_type_input"
                                                      data-id="<?= $item['id'] ?>">
                                                <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                            </span>
                                            </label>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="visa_type_error" style="display: none;" class="error">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>
            </div>
            <div data-quantity-wrapper data-select
                 class="form-visa__input form-visa__input_persons close-block _input-item">
                <button data-selected type="button"
                        class="row-tourists__selected _input-wrapper">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_0_1956" style="mask-type:alpha"
                              maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                              height="24">
                            <rect width="24" height="24" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_0_1956)">
                            <path
                                    d="M10 22V15H8V9C8 8.45 8.19583 7.97917 8.5875 7.5875C8.97917 7.19583 9.45 7 10 7H14C14.55 7 15.0208 7.19583 15.4125 7.5875C15.8042 7.97917 16 8.45 16 9V15H14V22H10ZM12 6C11.45 6 10.9792 5.80417 10.5875 5.4125C10.1958 5.02083 10 4.55 10 4C10 3.45 10.1958 2.97917 10.5875 2.5875C10.9792 2.19583 11.45 2 12 2C12.55 2 13.0208 2.19583 13.4125 2.5875C13.8042 2.97917 14 3.45 14 4C14 4.55 13.8042 5.02083 13.4125 5.4125C13.0208 5.80417 12.55 6 12 6Z"
                                    fill="#7D7D7D"/>
                        </g>
                    </svg>

                    <?= Yii::t('app', 'Количество человек') ?>:<span
                            data-quantity-render="Number of persons visa"></span>
                </button>
                <ul class="items-dropdown items-dropdown_tourists-visa">
                    <li class="row-tourists__item">
                        <div><?= Yii::t('app', 'Количество') ?></div>
                        <div class="row-tourists__quantity quantity">
                            <button data-quantity-minus type="button"
                                    class="quantity__button quantity__button_minus"></button>
                            <div class="quantity__input">
                                <input data-quantity-value="Number of persons visa"
                                       autocomplete="off" type="text"
                                       name="<?= 'VisaOrderForm[people_count]' ?>" value="1">
                            </div>
                            <button data-quantity-plus type="button"
                                    class="quantity__button quantity__button_plus"></button>
                        </div>
                    </li>
                    <li class="row-tourists__item ">
                        <button type="button"
                                class="row-tourists__button button-completed _fw">
                            <?= Yii::t('app', 'Готово') ?>
                        </button>
                    </li>
                </ul>
                <div style="display: none;" class="error">
                    <?= Yii::t('app', 'Поле обязательно') ?>
                </div>
            </div>
            <button id="visa_form_btn" type="submit"
                    class="form-visa__button search-btn _icon-tour-search"></button>
        </div>
        <button id="visa_form_btn" type="submit"
                class="form-visa__button search-btn mobile-visa-search__btn"><?= Yii::t('app', 'Подать на визу') ?></button>
    </div>
<?php ActiveForm::end(); ?>