$(document).ready(function () {

    function updateCities(cities, items, item_id) {
        if (cities) {
            $('.' + items).css('display', 'none');
            cities.forEach(function (city) {
                $('#' + item_id + city.city_id).css('display', 'block');
            });
        } else {
            $('.city_item').css('display', 'none');
        }
    }

    function formData() {

        var city = $('#excursion_city_search').val();

        var data = {
            city: city,
        };

        return data;
    }

    function request() {

        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/excursion-core-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var cities = response.cities;

                if (cities.length === 0) {
                    $('#excursions_error').css('display', 'block');
                } else {
                    $('#excursions_error').css('display', 'none');
                }

                updateCities(cities, 'excursion_city_item', 'excursion_city_');
            }
        });

    }

    /** Екскурсії */
    $(document).on('keyup', '#excursion_city_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.excursion_city_input', function () {
        var id = $(this).data('id');
        var country_id = $(this).data('country_id');

        $('.excursionCity').val(id);
        $('.excursionCountry').val(country_id);

        request();
    });

    /** Кнопка форми */
    $(document).on('click', '#excursion_form_btn', function (e) {
        e.preventDefault();

        var cities = $('.excursionCity').val();
        if (cities == 0) {
            $('#excursions_error').css('display', 'block');
        } else {
            $('#excursions_error').css('display', 'none');
            $('#excursion').submit();
        }
    });


});