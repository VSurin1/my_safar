<?php 

namespace frontend\widgets;

use Yii;
use yii\base\Widget;
use borales\extensions\phoneInput\PhoneInput;
use yii\web\View;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;

class CustomPhoneInput extends PhoneInput
{
    public function init()
    {
        parent::init();

        $id = ArrayHelper::getValue($this->options, 'id');
        $jsOptions = $this->jsOptions ? Json::encode($this->jsOptions) : "";

        $jsInit = <<<JS
        (function ($) {
            "use strict";

            function initializeIntlTelInput(id, options) {
                $('#' + id).on('input', function() {
                    var sanitizedValue = $(this).val().replace(/\D/g, '');
                    $(this).val(sanitizedValue);
                }).intlTelInput(options);
            }

            initializeIntlTelInput('$id', $jsOptions);
        })(jQuery);
JS;

        $this->view->registerJs($jsInit, View::POS_READY);

        $customJs = <<<JS
        (function ($) {
            "use strict";
            
            function validate() {
                var number = $("#$id").intlTelInput('getNumber');
                var iso = $("#$id").intlTelInput('getSelectedCountryData').iso2;
                var exampleNumber = intlTelInputUtils.getExampleNumber(iso, 0, 0);

                if (number === '') {
                    number = exampleNumber;
                }

                var formattedNumber = intlTelInputUtils.formatNumber(number, iso, intlTelInputUtils.numberFormat.NATIONAL);
                var isValidNumber = intlTelTelInputUtils.isValidNumber(number, iso);
                var validationError = intlTelInputUtils.getValidationError(number, iso);
            }

            var inputField = $('#$id');
            var selectedCountry = inputField.intlTelInput('getSelectedCountryData');
            var exampleNumber = intlTelInputUtils.getExampleNumber(selectedCountry.iso2, true, intlTelInputUtils.numberType.MOBILE);
            var exampleNumberFormatted = intlTelInputUtils.formatNumber(exampleNumber, selectedCountry.iso2, intlTelInputUtils.numberFormat.NATIONAL);

            function setPlaceholderAndMaxLength(countryData) {
                var exampleNumber = intlTelInputUtils.getExampleNumber(countryData.iso2, true, intlTelInputUtils.numberType.MOBILE);
                var exampleNumberFormatted = intlTelInputUtils.formatNumber(exampleNumber, countryData.iso2, intlTelInputUtils.numberFormat.NATIONAL);
                
                var formattedWithoutLeadingZero = exampleNumberFormatted.replace(/^0+/, '');
                inputField.attr('placeholder', formattedWithoutLeadingZero);
                inputField.attr('maxlength', exampleNumber.replace(/\D/g, '').length);
            }

            setPlaceholderAndMaxLength(selectedCountry);

            inputField.on('countrychange', function(e) {
                var newCountryData = inputField.intlTelInput('getSelectedCountryData');
                setPlaceholderAndMaxLength(newCountryData);
            });

        })(jQuery);
JS;

        $this->view->registerJs($customJs, View::POS_READY);
    }
}

?>