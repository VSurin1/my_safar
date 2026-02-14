<?php

use common\models\filter\Filter;
use kartik\form\ActiveForm;

$form = ActiveForm::begin([
    'action' => ['excursion/index'],
    'id' => 'excursion',
    'method' => 'GET',
]); ?>
    <input type="hidden" class="excursionCountry" name="<?= 'country' ?>" value="0">
    <input type="hidden" class="excursionCity" name="<?= 'city' ?>" value="0">

    <div class="form-excursions">
        <div class="form-excursions__body">
            <div class="form-excursions__search-line">
                <div data-spoiler-close data-select="text" class="form-excursions__input _icon-location _input-item">
                    <input readonly class="_input-wrapper" data-selected data-search-input name="Excursion"
                           placeholder="<?= Yii::t('app', 'Направление, где будет экскурсия') ?>" autocomplete="off" type="text">
                    <div class="form-excursions__items items-dropdown  items-dropdown_excursions">
                        <div class="items-dropdown__wrapper">
                            <div class="items-dropdown__search-header">
                                <input id="excursion_city_search" autocomplete="off" type="search" name="city excursions search"
                                       placeholder="<?= Yii::t('app', 'Введите значение для сортировки') ?>"
                                       class="items-dropdown__search-input">
                            </div>
                            <ul data-simplebar class="items-dropdown__list">
                                <?php foreach (Filter::getExcursionCities() as $key => $item) { ?>
                                    <li class="items-dropdown__item excursion_city_item" id="excursion_city_<?= $item['city_id'] ?>">
                                        <label class="items-dropdown__label">
                                            <input data-search-input class="inp-hidden" type="radio" name="city_name"
                                                   value="<?= $item['title'] ?>">
                                            <span data-serch-line class="items-dropdown__content excursion_city_input"
                                                  data-id="<?= $item['city_id'] ?>"
                                                  data-country_id="<?= $item['country_id'] ?>">
                                                    <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                            </span>
                                        </label>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>

                    </div>
                    <div id="excursions_error" style="display: none;" class="error">
                        <?= Yii::t('app', 'Поле обязательно') ?>
                    </div>
                </div>
                <button id="excursion_form_btn" type="submit" class="form-excursions__button search-btn _icon-search"><?= Yii::t('app', 'Найти') ?></button>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>