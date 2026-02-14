$(document).ready(function () {

    function updateCountries(countries, items, item_id) {
        if (countries) {
            $('.' + items).css('display', 'none');
            countries.forEach(function (country) {
                console.log('country.id', country.id);
                $('#' + item_id + country.id).css('display', 'block');
            });
        } else {
            $('.city_item').css('display', 'none');
        }
    }

    function updateTypes(types, items, item_id) {
        if (types) {
            $('.' + items).css('display', 'none');
            types.forEach(function (type) {
                console.log('some15');
                $('#' + item_id + type.visa_view_id).css('display', 'block');
            });
        }
    }

    function formData() {

        var country = $('#visa_country_search').val();
        var country_id = $('.visaCountry').val();

        var data = {
            country: country,
            country_id: country_id,
        };

        return data;
    }

    function request() {

        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/visa-core-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var countries = response.countries;
                var types = response.types;

                if (countries.length === 0) {
                    $('#visa_country_error').css('display', 'block');
                } else {
                    $('#visa_country_error').css('display', 'none');
                }

                updateCountries(countries, 'visa_country_item', 'visa_country_');
                updateTypes(types, 'visa_type_item', 'visa_type_');


                $("#visa ._input-item").css('opacity', 1);
                $('#visa').css('opacity', 1);
            }
        });

    }


    /** Гражданин страны */
    $(document).on('keyup', '#visa_country_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.visa_country_input', function () {
        var country = $(this).data('id');

        $('.visaCountry').val(country);

        $('#visa_country_error').css('display', 'none');
        request();
    });

    /** Вид візи */
    $(document).on('click', '.visa_type_input', function () {
        var type = $(this).data('id');

        $('.visaViewCountry').val(type);

        $('#visa_type_error').css('display', 'none');
        request();
    });

    /** Кнопка форми */
    $(document).on('click', '#visa_form_btn', function (e) {
        e.preventDefault();

        var statusCountry = countriesValidation();
        var statusType = typeValidation();


        if (statusCountry && statusType) {
            $('#visa').submit();
        }
    });


    $(document).on('change', '.transferCheckbox', function (){
        if ($(this).is(':checked')) {
            $('.visaFormTransfer').val(1);
        } else {
            $('.visaFormTransfer').val(0);
        }
    });

    $(document).on('click', '.visa_tab', function () {
        $('.guide_buttons').css('display', 'flex');
        $('.transfer_div').css('display', 'flex');
        $('.guide_div').css('display', 'none');
    });

    /**
     * Валідація країн
     * @returns {boolean|*}
     */
    function countriesValidation() {
        var country = $('.visaCountry').val();
        if (country.length === 0) {
            $('#visa_country_error').css('display', 'block');
            var status = false;
        } else {
            $('#visa_country_error').css('display', 'none');
            var status = true;
        }

        return status;
    }

    /**
     * Типу візи
     * @returns {boolean|*}
     */
    function typeValidation() {
        var type = $('.visaViewCountry').val();
        if (type.length === 0) {
            $('#visa_type_error').css('display', 'block');
            var status = false;
        } else {
            $('#visa_type_error').css('display', 'none');
            var status = true;
        }

        return status;
    }

});