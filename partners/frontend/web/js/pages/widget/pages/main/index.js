var widgetJQuery = jQuery.noConflict();

widgetJQuery(document).ready(function ($) {
    $('.widget-modal-window .close').on('click', function () {
        $('#myModal').css('display', 'none');
        $('body').removeClass('body-no-scroll');
    });

    $(window).on('click', function (event) {
        if ($(event.target).is('#myModal')) {
            $('#myModal').css('display', 'none');
            $('body').removeClass('body-no-scroll');
        }
    });

    $('.widgets-form-btn-search-tour').on('click', function(e) {
        e.preventDefault();

        $('#myModal').css('display', 'block');
        $('body').addClass('body-no-scroll');

        $.ajax({
            url: widgetPartnerSite_5ef9b197c865f + '/widget/tour/index/',
            method: 'POST',
            data: $('#tour').serialize(),
            success: function(response) {
                $('.pre_loader_search_tour').css('display', 'none');
                document.querySelector('.widgets-form-content').innerHTML = response;

                loadScripts(response, '#widget-container-5ef9b197c865f');
            },
            error: function(xhr, status, error) {
                console.log(error);
            }
        });

        $('.pre_loader_search_tour').css('display', 'flex');
    });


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

    function updateTours(tours, items, item_id) {
        $('.' + items).css('display', 'none');

        if (tours) {
            tours.forEach(function (tour) {
                $('#' + item_id + tour.id).css('display', 'block');
            });
        }
    }

    function updateDays(days) {
        if (days) {
            $('.' + 'days_item').css('display', 'none');
            days.forEach(function (day) {
                $('#d_' + day.days).css('display', 'block').data('id', day.days);
            });
        } else {
            $('.days_item').css('display', 'none');
        }
    }

    function formData() {

        var is_flight = $('.tourFormIsFlight').val();
        var from_city_search = $('#from_city_search').val();
        var from_city_id = $('.tourFormFromCity').val();

        var to_city_search = $('#to_city_search').val();
        var to_city_id = $('.tourFormToCity').val();
        var site = $('.preTourFormSite').val();

        var data = {
            is_flight: is_flight,
            from_city_search: from_city_search,
            from_city_id: from_city_id,
            to_city_search: to_city_search,
            to_city_id: to_city_id,
            site: site,
        };

        return data;
    }

    function request() {

        var data = formData();

        $.ajax({
            method: 'post',
            url: widgetPartnerSite_5ef9b197c865f + '/widget/filter/tour-core-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var from_cities = response.from_cities;
                var tours = response.tours;
                var days = response.days

                updateCities(from_cities, 'from_city_item', 'from_city_');
                updateTours(tours, 'form_tour_item', 'form_tour_id_');
                updateDays(days);
            }
        });

    }

    /**
     * Зміна статуса С перелетом або Без перелета
     */
    widgetJQuery(document).on('change', '.btn_flight-tour', function () {
        var val = $(this).val();

        if (val === 'false') {
            $('#from_id_text').val('');
            $('.tourFormFromCity').val(0);
            $('#from_city_search').val('');
            $('.tourFormIsFlight').val(0);
            $('.widget-form-tour-field-country_from').val('');
        } else {
            $('.tourFormIsFlight').val(1);
        }

        request();
    });

    /** Город вилєта */
    widgetJQuery(document).on('keyup', '#from_city_search', function (e) {
        e.preventDefault();

        request();
    });

    widgetJQuery(document).on('click', '.from_city_input', function () {
        var from_id = $(this).data('id');

        $('.tourFormFromCity').val(from_id);
        $('#tour_from_city_error').css('display', 'none');

        request();
    });

    /** Куда */
    widgetJQuery(document).on('keyup', '#to_city_search', function (e) {
        e.preventDefault();

        request();
    });

    widgetJQuery(document).on('click', '.to_city_input', function () {
        var to_id = $(this).data('id');

        $('.tourFormToCity').val(to_id);
        $('#to_city_error').css('display', 'none');

        request();
    });

    /** Дата */
    widgetJQuery(document).on('click', '.days_item', function () {
        var days = $(this).data('id');

        $('.tourNumberOfNights').val(days);

        request();
    });

    /** Розміщення */
    widgetJQuery(document).on('click', '.tour_type_item', function () {
        var id = $(this).data('id');

        $('.tourFormTourType').val(id);

        request();
    });

    /** Кнопка форми */
    widgetJQuery(document).on('click', '#tour_from_btn', function (e) {
        e.preventDefault();

        var fromCity = fromCityValidation();
        var toCity = toCityValidation();
        var days = daysValidation();
        var date = dateValidation();

        if (fromCity && toCity && days && date) {
            var date = $('.preTourFormStartDate').val();
            $('.tourFormStartDate').val(date);
        }
    });

    /**
     * Валідація From City
     * @returns {boolean|*}
     */
    function fromCityValidation() {
        var from = $('.tourFormFromCity').val();
        if (from) {
            $('#tour_from_city_error').css('display', 'none');
            var status = true;
        } else {
            $('#tour_from_city_error').css('display', 'block');
            var status = false;
        }

        return status;
    }

    /**
     * Валідація To City
     * @returns {boolean|*}
     */
    function toCityValidation() {
        var to = $('.tourFormToCity').val();
        if (to) {
            $('#to_city_error').css('display', 'none');
            var status = true;
        } else {
            $('#to_city_error').css('display', 'block');
            var status = false;
        }

        return status;
    }

    /**
     * Валідація To City
     * @returns {boolean|*}
     */
    function daysValidation() {
        var days = $('.tourNumberOfNights').val();
        if (days) {
            $('#days_error').css('display', 'none');
            var status = true;
        } else {
            $('#days_error').css('display', 'block');
            var status = false;
        }

        return status;
    }

    /**
     * Валідація To City
     * @returns {boolean|*}
     */
    function dateValidation() {
        var date = $('.preTourFormStartDate').val();
        if (date) {
            $('#calendar_error').css('display', 'none');
            var status = true;
        } else {
            $('#calendar_error').css('display', 'block');
            var status = false;
        }

        return status;
    }
});