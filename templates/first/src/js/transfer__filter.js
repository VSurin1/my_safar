$(document).ready(function () {

    function updateCountries(countries, items, item_id) {
        if (countries) {
            $('.' + items).css('display', 'none');
            countries.forEach(function (country) {
                $('#' + item_id + country.id).css('display', 'block');
            });
        } else {
            $('.city_item').css('display', 'none');
        }
    }

    function updateTransferRoutes(routes) {
        if (routes) {
            $('form#transfer .form-transfer__body .form-transfer__items.items-dropdown .simplebar-content').html('');
            routes.forEach(function (route) {
                $('form#transfer .form-transfer__body .form-transfer__items.items-dropdown .simplebar-content').append(`
                    <li class="items-dropdown__item transfer_route_item" id="transfer_route_${route.id}" style="display: block;">
                        <label class="items-dropdown__label">
                            <input data-search-input="" class="inp-hidden" type="radio" name="transfer_route" value="${route.place_departure} - ${route.place_arrival}">
                            <span data-serch-line="" class="items-dropdown__content transfer_route_input" data-id="${route.id}">
                                    <span class="items-dropdown__title">${route.place_departure} - ${route.place_arrival}</span>
                            </span>
                        </label>
                    </li>
                `);
            });
        }
    }

    function updateTransfers(transfers) {
        if (transfers) {
            $('form#transfer .form-transfer__body .form-transfer.items-dropdown_type-of-transfer .simplebar-content').html('');
            transfers.forEach(function (transfer) {
                $('form#transfer .form-transfer__body .form-transfer.items-dropdown_type-of-transfer .simplebar-content').append(`
                    <li class="items-dropdown__item transfer_type_item" id="transfer_type_${transfer.id}" style="display: block;">
                        <label class="items-dropdown__label">
                            <input data-search-input="" class="inp-hidden" type="radio" name="transfer_type" value="${transfer.title}">
                            <span data-serch-line="" class="items-dropdown__content transfer_type_input" data-id="${transfer.id}">
                            <span class="items-dropdown__title">${transfer.title}</span>
                        </span>
                        </label>
                    </li>
                `);
            });
        }
    }

    function formData() {
        return {
            from_city_id: $('.transferFormFromCity').val(),
            to_city_id: $('.transferToToCity').val(),
            route: $('.transferRoute').val()
        };
    }

    function request() {
        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/transfer-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var fromCities = response.fromCities;
                $('#transfer_from_cities').html(fromCities);

                var toCities = response.toCities;
                $('#transfer_to_cities').html(toCities);

                $("#transfer ._input-item").css('opacity', 1);
                $('#transfer').css('opacity', 1);

                var transfers = response.transfers;
                var routes = response.routes;

                updateTransfers(transfers);
                updateTransferRoutes(routes);
            }
        });

    }

    /** Страна отправления */
    $(document).on('keyup', '#transfer_country_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.transfer_to_city_item', function () {
        var country = $(this).data('id');

        $('.transferFormFromCountry').val(country);

        $('.required_city').prop('disabled', false);
        $('#required_city').css('display', 'none');
        $('#transfer_country_error').css('display', 'none');

        request();
    });

    /** Город отправления */
    $(document).on('click', '.transfer_from_city_input', function () {
        var city = $(this).data('id');

        $('.transferFormFromCity').val(city);

        $('#transfer_from_city_error').css('display', 'none');
        $('#required_from_city').css('display', 'none');

        let typeTransferInput = $('.items-dropdown_type-of-transfer').parent().find('._input-wrapper');
        let routeInput = $('.items-dropdown_routes').parent().find('._input-wrapper');

        typeTransferInput.val('');
        routeInput.val('');
        $('.transferRoute').val('');
        $('.transferRouteName').val('');
        $('.transferFormTransfer').val('');

        request();
    });

    /** Город прибытия */
    $(document).on('click', '.transfer_to_city_input', function () {
        var city = $(this).data('id');

        $('.transferToToCity').val(city);

        $('#transfer_from_city_error').css('display', 'none');
        $('#required_from_city').css('display', 'none');

        request();
    });

    /** Трансфер */
    $(document).on('click', '.transfer_type_input', function () {
        var type = $(this).data('id');

        $('.transferFormTransfer').val(type);
        $('#transfer_type_error').css('display', 'none');

        request();
    });

    /** Клик на один из маршрутов */
    $(document).on('click', '.transfer_route_input', function () {
        var route = $(this).data('id');
        var routeName = $(this).parent().find('input').val();

        $('.transferRoute').val(route);
        $('.transferRouteName').val(routeName);
        $('#transfer_route_error').css('display', 'none');

        let typeTransferInput = $('.items-dropdown_type-of-transfer').parent().find('._input-wrapper');

        typeTransferInput.val('');
        $('.transferFormTransfer').val('');

        request();
    });

    $(document).on('change', '.guideCheckbox', function (){
        if ($(this).is(':checked')) {
            $('.transferFormGuide').val(1);
        } else {
            $('.transferFormGuide').val(0);
        }
    });

    /** Кнопка форми */
    $(document).on('click', '#transfer_form_btn', function (e) {
        e.preventDefault();

        var statusFromCity = cityFromValidation();
        var statusRoute = routeValidation();
        var statusType = transportTypeValidation();

        if (statusFromCity && statusRoute && statusType) {
            $('#transfer').submit();
        }
    });

    $(document).on('click', '.transfer_tab', function () {
        $('.guide_div').css('display', 'flex');
        $('.transfer_div').css('display', 'none');
        $('.guide_buttons').css('display', 'flex');
    });

    /**
     * Валідація країн
     * @returns {boolean|*}
     */
    function cityFromValidation() {
        let city = $('.transferFormFromCity').val();
        if (city.length === 0) {
            $('#transfer_from_city_error').css('display', 'block');
            var status = false;
        } else {
            $('#transfer_from_city_error').css('display', 'none');
            var status = true;
        }

        return status;
    }

    /**
     * Валідпція міст
     * @returns {boolean|*}
     */
    function cityToValidation() {
        var cities = $('.transferToToCity').val();
        if (cities.length === 0) {
            $('#transfer_to_city_error').css('display', 'block');
            var status = false;
        } else {
            $('#transfer_to_city_error').css('display', 'none');
            var status = true;
        }

        return status;
    }

    /**
     * Валидация маршрута
     * @returns {boolean|*}
     */
    function routeValidation() {
        var route = $('.transferRoute').val();
        if (route.length === 0) {
            var status = false;
            $('#transfer_route_error').css('display', 'block');
        } else {
            var status = true;
            $('#transfer_route_error').css('display', 'none');
        }

        return status;
    }

    /**
     * Валідпція Транспорта
     * @returns {boolean|*}
     */
    function transportTypeValidation() {
        var type = $('.transferFormTransfer').val();
        if (type.length === 0) {
            var status = false;
            $('#transfer_type_error').css('display', 'block');
        } else {
            var status = true;
            $('#transfer_type_error').css('display', 'none');
        }

        return status;
    }
});