$(function() {
    "use strict";

    var inputDate = $('.hotelOrderFormDate').val();

    const [start, end] = inputDate.split(' - ');
    const [startDay, startMonth, startYear] = start.split('.');
    const [endDay, endMonth, endYear] = end.split('.');

    const formattedStartDate = `${startMonth}-${startDay.slice(0, 2)}-${startYear.slice(2)}`;
    const formattedEndDate = `${endMonth}-${endDay.slice(0, 2)}-${endYear.slice(2)}`;

    let hotelId = $('#bookingform').data('hotel_id');

    //Datepicker embedded
    if (currentLang == 'tr') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // Turkish day and month names
                daysOfWeek: ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
                monthNames: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
            }
        });
    } else if (currentLang == 'en') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // English day and month names
                daysOfWeek: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
            }
        });
    } else if (currentLang == 'ru') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // ru day and month names
                daysOfWeek: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
                monthNames: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь']
            }
        });
    } else if (currentLang == 'uz') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // Uzbekistan day and month names
                daysOfWeek: ['Якш', 'Душ', 'Сеш', 'Чор', 'Пай', 'Жум', 'Шан'],
                monthNames: ['Январ', 'Феврал', 'Март', 'Апрел', 'Май', 'Июн', 'Июл', 'Август', 'Сентябр', 'Октябр', 'Ноябр', 'Декабр']
            }
        });
    } else if (currentLang == 'ky') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // Kyrgyzstan day and month names
                daysOfWeek: ['Жек', 'Дуй', 'Шей', 'Шар', 'Бей', 'Жум', 'Ише'],
                monthNames: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь']
            }
        });
    } else if (currentLang == 'kk') {
        var picker = $('#hotels-date_booking').daterangepicker({
            parentEl: '#hotels-data-embedded-container',
            autoUpdateInput: false,
            autoApply :true,
            alwaysShowCalendars:true,
            startDate: formattedStartDate,
            endDate: formattedEndDate,
            locale: {
                // Kazakhstan day and month names
                daysOfWeek: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                monthNames: ['Қаңтар', 'Ақпан', 'Наурыз', 'Сәуір', 'Мамыр', 'Маусым', 'Шілде', 'Тамыз', 'Қыркүйек', 'Қазан', 'Қараша', 'Желтоқсан']
            }
        });
    }

    // range update listener
    picker.on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('MM-DD-YY') + ' to ' + picker.endDate.format('MM-DD-YY'));

        let originalDateStart = new Date(picker.startDate.format('MM-DD-YY'));
        let originalDateEnd = new Date(picker.endDate.format('MM-DD-YY'));

        let months = ['янв.', 'февр.', 'марта', 'апр.', 'мая', 'июня', 'июля', 'авг.', 'сент.', 'окт.', 'нояб.', 'дек.'];

        if (currentLang == 'tr') {
            months = ['oca.', 'şub.', 'mar.', 'nis.', 'may.', 'haz.', 'tem.', 'ağu.', 'eyl.', 'eki.', 'kas.', 'ara.'];
        } else if (currentLang == 'en') {
            months = ['jan.', 'feb.', 'mar.', 'apr.', 'may', 'jun.', 'jul.', 'aug.', 'sep.', 'oct.', 'nov.', 'dec.'];
        } else if (currentLang == 'ru') {
            months = ['янв.', 'февр.', 'марта', 'апр.', 'мая', 'июня', 'июля', 'авг.', 'сент.', 'окт.', 'нояб.', 'дек.'];
        } else if (currentLang == 'uz') {
            months = ['янв.', 'февр.', 'марта', 'апр.', 'мая', 'июня', 'июля', 'авг.', 'сент.', 'окт.', 'нояб.', 'дек.'];
        } else if (currentLang == 'ky') {
            months = ['янв.', 'февр.', 'марта', 'апр.', 'мая', 'июня', 'июля', 'авг.', 'сент.', 'окт.', 'нояб.', 'дек.'];
        } else if (currentLang == 'kk') {
            months = ['қаң.', 'ақп.', 'нау', 'сәу.', 'мам', 'мау', 'шіл', 'там.', 'қыр.', 'қаз.', 'қар.', 'жел.'];
        }

        let dayOfMonth = originalDateStart.getDate();
        let monthName = months[originalDateStart.getMonth()];

        let dayOfMonth2 = originalDateEnd.getDate();
        let monthName2 = months[originalDateEnd.getMonth()];

        let formattedDateStart = dayOfMonth + ' ' + monthName;
        let formattedDateEnd= dayOfMonth2 + ' ' + monthName2;

        $("#hotels-daterange").val(formattedDateStart + ' - ' + formattedDateEnd);

        $('.hotelOrderFormDate').val(picker.startDate.format('DD.MM.YYYY') + ' - ' + picker.endDate.format('DD.MM.YYYY'));
        inputDate = picker.startDate.format('DD.MM.YYYY') + ' - ' + picker.endDate.format('DD.MM.YYYY');

        renderTable(inputDate);
        calcRoomsPrice();
    });

    // prevent hide after range selection
    picker.data('daterangepicker').hide = function () {

    };

    // show picker on load
    picker.data('daterangepicker').show();

    $('.hoels-change-order').on('click', function() {
        renderTable(inputDate);
        calcRoomsPrice();
    });

    $('#hotels-number, #adults, #hotels-childrens').on('input', function() {
        renderTable(inputDate);
        calcRoomsPrice();
    });

    function renderTable(inputDate) {
        $.ajax({
            url: "/hotels/table-roms/" + hotelId + '/',
            method: "POST",
            data: {
                'daterange': $('#hotels-daterange').val(),
                'hotel-date': inputDate,
                'adults': $('#hotels-adults').val(),
                'childrens': $('#hotels-childrens').val(),
                'babies': 0,
                'rooms': $('#hotels-number').val(),
            },
            success: function (data) {
                $('#rooms-form-table-ajax').html(data);

                var hotelsDay = $('.hotels-day').html();
                var hotelDaysCountLabel = trueWordForm(hotelsDay, 'ночь', 'ночи', 'ночей', false);
                $('.hotel-days-count').html(hotelsDay);
                $('.hotel-days-count-label').html(hotelDaysCountLabel);
            }
        });
    }

    function calcRoomsPrice() {
        var price = 0;
        var rooms = 0;
        $('.hotel-rooms-title').html('');

        let roomTitles = [];
        $('.custom_select.hotel-field-select-room select').each(function(index, element) {
            var selectedOption = $(element).find(':selected');
            var selectedPrice = selectedOption.data('price');
            var selectedRooms = selectedOption.data('rooms-count');
            var selectedRoomTitle = selectedOption.data('room-title');

            if (selectedPrice !== undefined) {
                price += selectedPrice;
            }

            if (selectedRooms !== undefined) {
                rooms += selectedRooms;
            }

            if (selectedRooms) {
                roomTitles.push(selectedRoomTitle);
            }
        });

        let roomsTitleString = roomTitles.join(', ' + '<br>');
        $('.hotel-rooms-title').append(roomsTitleString + '<br>');

        let addServicePrice = 0;

        $('.additional-service-price').each(function() {
            let serviceItem = $(this).closest('.additional-service-item');
            if ($(serviceItem).find('.add_service_is_submit').val() == 'true') {
                let price = parseFloat($(this).data('price'));

                if (!isNaN(price)) {
                    addServicePrice += price;
                }
            }
        });

        let priceProduct = price + addServicePrice;

        $('.hotel-rooms-price').html(priceProduct);

        var hotelRoomsCountLabel = trueWordForm(rooms, 'номер', 'номера', 'номеров', false);
        $('.hotel-rooms-count-label').html(hotelRoomsCountLabel);
    }

    setInterval(function() {
        calcRoomsPrice();
    }, 2000);

    function initializeIntlTelInput(id, options) {
        $("#" + id).on("input", function () {
            var sanitizedValue = $(this).val().replace(/\D/g, "");
            $(this).val(sanitizedValue);
        }).intlTelInput(options);
    }

    function validate() {
        var number = $("#phone_booking").intlTelInput("getNumber");
        var iso = $("#phone_booking").intlTelInput("getSelectedCountryData").iso2;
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
        var inputField = $("#phone_booking");

        initializeIntlTelInput("phone_booking", {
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

        function checkSelectedOptions() {
            var anySelected = false;

            $(".hotel-field-select-room select").each(function () {
                var selectedValue = $(this).val();

                if (selectedValue !== "0") {
                    anySelected = true;
                    return false;
                }
            });

            if (!anySelected) {
                $(".hotel-field-select-room .error").show();
            } else {
                $(".hotel-field-select-room .error").hide();
            }

            return anySelected;
        }

        $("#bookingform").on("submit", function (event) {
            $('#submit-booking').prop('disabled', true);

            let number = validate();
            inputField.val(number);

            let isValidate = true;

            $(".form-group .error").hide();

            if (!checkSelectedOptions()) {
                isValidate = false;
            }

            if ($("#first_name").val().trim() === "") {
                $("#first_name").closest(".form-group").find(".error").show();
                isValidate = false;
            }

            if ($("#last_name").val().trim() === "") {
                $("#last_name").closest(".form-group").find(".error").show();
                isValidate = false;
            }

            if ($("#phone_booking").val().trim() === "") {
                $("#phone_booking").closest(".form-group").find(".error").show();
                isValidate = false;
            }

            if ($("#middle_name").val().trim() === "") {
                $("#middle_name").closest(".form-group").find(".error").show();
                isValidate = false;
            }

            if ($("#email_booking").val().trim() === "") {
                $("#email_booking").closest(".form-group").find(".error").show();
                isValidate = false;
            }

            if ($("#checkbox__personal-data").is(":checked")) {
                $(".block__personal-error").text("");
                isValidate = isValidate && true;
            } else {
                $(".block__personal-error").text(translations["Это поле обязательное"]);
                isValidate = false;
            }

            if ($("#checkbox__offerta").is(":checked")) {
                $(".block__offerta-error").text("");
                isValidate = isValidate && true;
            } else {
                $(".block__offerta-error").text(translations["Это поле обязательное"]);
                isValidate = false;
            }

            return isValidate;
        });

        $("#rooms-form-table-ajax").on("change", ".hotel-field-select-room select", function () {
            checkSelectedOptions();
        });
    });

    $('#bookingform input').on('change', function() {
        $('#submit-booking').prop('disabled', false);
        console.log('BUTTON_DISABLED_INPUT', 'change 2');
    });

    function trueWordForm(n, one, few, many, withCount = true) {
        const nOrigin = n;
        n = Math.abs(n) % 100;
        const n_x = n % 10;

        if (n > 10 && n < 20)
            return withCount ? n + ' ' + many : many;
        if (n_x > 1 && n_x < 5)
            return withCount ? n + ' ' + few : few;
        if (n_x === 1)
            return withCount ? n + ' ' + one : one;

        return withCount ? nOrigin + ' ' + many : many;
    }
});