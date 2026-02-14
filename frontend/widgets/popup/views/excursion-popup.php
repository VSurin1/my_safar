<?php

use common\models\Contacts;
use yii\web\View;

$this->registerJs('
(function ($) {
    "use strict";

    function initializeIntlTelInput(id, options) {
        $("#" + id).on("input", function () {
            var sanitizedValue = $(this).val().replace(/\D/g, "");
            $(this).val(sanitizedValue);
        }).intlTelInput(options);
    }

    function validate() {
        var number = $("#card__number").intlTelInput("getNumber");
        var iso = $("#card__number").intlTelInput("getSelectedCountryData").iso2;
        var exampleNumber = intlTelInputUtils.getExampleNumber(iso, 0, 0);

        if (number === "") {
            number = exampleNumber;
        }

        var formattedNumber = intlTelInputUtils.formatNumber(number, iso, intlTelInputUtils.numberFormat.NATIONAL);
        var isValidNumber = intlTelInputUtils.isValidNumber(number, iso);
        var validationError = intlTelInputUtils.getValidationError(number, iso);

        return number;
    }

    function setPlaceholderAndMaxLength(inputField, countryData) {
        var exampleNumber = intlTelInputUtils.getExampleNumber(countryData.iso2, true, intlTelInputUtils.numberType.MOBILE);
        var exampleNumberFormatted = intlTelInputUtils.formatNumber(exampleNumber, countryData.iso2, intlTelInputUtils.numberFormat.NATIONAL);
        
        var formattedWithoutLeadingZero = exampleNumberFormatted.replace(/^0+/, "");
        inputField.attr("placeholder", formattedWithoutLeadingZero);
        inputField.attr("maxlength", exampleNumber.replace(/\D/g, "").length);
    }

    $(document).ready(function () {
        var inputField = $("#card__number");

        initializeIntlTelInput("card__number", {
            "initialCountry": "KG",
            "preferredCountries": [],
            "separateDialCode": true,
        });

        var selectedCountry = inputField.intlTelInput("getSelectedCountryData");
        setPlaceholderAndMaxLength(inputField, selectedCountry);

        inputField.on("countrychange", function (e) {
            var newCountryData = inputField.intlTelInput("getSelectedCountryData");
            setPlaceholderAndMaxLength(inputField, newCountryData);
        });

        $(".card__info").on("submit", function (event) {
            var number = validate();
            inputField.val(number);
            if ($("#checkbox__personal-data").is(":checked")) {
                $(".block__personal-error").text("");
                return true;
            } else {
                $(".block__personal-error").text("Это поле обязательное");
                return false;
            }
        });
    });

})(jQuery);

', View::POS_END);

/* @var $model Contacts[] */
?>

<div class="popupBack excursion-popup">
    <div class="popup our-popup">
        <div id="closeExcursionPopup" class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <div class="card">
            <div class="card__content">
                <h1 class="card__h1">Запрос на бронирование экскурсии</h1>
                <div class="card__body">
                    <div class="card__left">
                        <h2 class="card__h2">Дата и Учасники</h2>
                        <div class="card__date-and-participants">
                            <div class="card__dates-block">
                                <div class="card__dates-left">
                                    <h3 class="card__h3">Дата</h3>
                                    <p id="excursion_date" class="card__dates-p"></p>
                                </div>
                            </div>
                        </div>
                        <hr class="card__hr1"/>
                        <div class="card__form">
                            <h2 class="card__h2">Информация</h2>
                            <form class="card__info" action="/excursion/save-requests/">
                                <input type="hidden" id="excursion_input_id" name="excursion_id" />
                                <input type="hidden" id="excursion_input_date" name="date" />
                                <div class="card__input">
                                    <input type="text" class="card__name" name="users" required/>
                                    <span>Учасники</span>
                                </div>
                                <div class="card__input">
                                    <input type="email" class="card__email" name="email" value="<?= Yii::$app->user->identity->email ?? '' ?>" required/>
                                    <span> Почта</span>
                                </div>
                                <div class="card__input">
                                    <input type="text" class="card__number" id="card__number" name="phone" value="<?= Yii::$app->user->identity->userDetail->phone ?? '' ?>" required/>
                                </div>

                                <?php if (Yii::$app->user->isGuest): ?>
                                    <div class="card__input">
                                        <input type="text" class="card__number" name="full_name" required/>
                                        <span>ФИО</span>
                                    </div>
                                <?php endif ?>
                                <div class="block__personal-data">
                                    <div class="block__personal-main">
                                        <input type="checkbox" name="personal-data" id="checkbox__personal-data">
                                        <label for="personal-data">Согласен на <a href="#" class="btn-privacy-polucy btn__for-personal-data">обработку персональных данных</a></label>
                                    </div>
                                    <div class="block__personal-error"></div>
                                </div>
                                <button class="card__submit-btn card__excursion_submit-btn" type="submit">Заказать</button>
                            </form>
                        </div>
                    </div>
                    <div class="card__right">
                        <div class="card__right-flex">
                            <img id="excursion_image" style="width: 130px; height: 120px;" alt="" class="card__img"/>
                            <div class="card__right-info">
                                <p class="card__p1">Экскурсия</p>
                                <p id="excursion_name" class="card__p2">Название</p>
                            </div>
                        </div>
                        <hr class="card__hr2"/>
                        <div class="card__pay">
                            <div class="card__pay-left">
                                <h2 class="card__h2 card__h2-pay">Детали оплаты</h2>
                                <p class="card__go-pay">К оплате</p>
                            </div>
                            <p class="card__pay-right"><span id="excursion_price">450.0</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
