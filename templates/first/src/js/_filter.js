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

    function updateTours(tours) {
        if (tours) {
            $('form#tour .columns-tour .form-tour__items.items-dropdown_where .simplebar-content').html('');
            if (tours.length > 0) {
                $('form#tour .columns-tour .form-tour__items.items-dropdown_where .simplebar-content').append(`
                    <li class="items-dropdown__item form_tour_item" id="form_tour_id_all_tours" style="display: block;">
                        <label class="items-dropdown__label">
                            <input data-search-input="" class="inp-hidden" type="radio" name="tp-of-arrival" value="Все пакеты">
                            <span data-serch-line="" class="items-dropdown__content form_tour_input" data-id="all-tours">
                                    <span class="items-dropdown__title">Все пакеты</span>
                            </span>
                        </label>
                    </li>
                `);
            }
            tours.forEach(function (tour) {
                $('form#tour .columns-tour .form-tour__items.items-dropdown_where .simplebar-content').append(`
                    <li class="items-dropdown__item form_tour_item" id="form_tour_id_${tour.id}" style="display: block;">
                        <label class="items-dropdown__label">
                            <input data-search-input="" class="inp-hidden" type="radio" name="tp-of-arrival" value="${tour.title}">
                            <span data-serch-line="" class="items-dropdown__content form_tour_input" data-id="${tour.id}">
                                    <span class="items-dropdown__title">${tour.title}</span>
                            </span>
                        </label>
                    </li>
                `);
            });
        }
    }

    function updatePlacement(placementIds) {
        //$('.row-placement__items .items-dropdown__item').addClass('d-none');

        if (placementIds.length < 1) {
            $('.row-placement__items .form_main_count_tourist').prop('checked', false);
            $('.home-page-form-placement').removeClass('d-none');
            $('.row-placement__selected span:first').html('');
        }

        placementIds.forEach(item => {
            $('.row-placement__items .items-dropdown__item[data-id="' + item + '"]').removeClass('d-none');
        });
    }

    function updateDays(days) {
        $('.days_item').css('display', 'none');

        if (days) {
            $('.' + 'days_item').css('display', 'none');
            days.forEach(function (day) {
                $('#d_' + day.days).css('display', 'block').data('id', day.days);
            });
        }
    }

    function formData() {
        var is_flight = $('.tourFormIsFlight').val();
        var from_city_search = $('#from_city_search').val();
        var from_city_id = $('.tourFormFromCity').val();

        var form_tour_id_search = $('#form_tour_id_search').val();
        var form_tour_id = $('.tourFormTourId').val();

        var countNights = $('.tourNumberOfNights').val();
        var typePlacement = $('.tourFormTourType').val();

        var data = {
            is_flight: is_flight,
            from_city_search: from_city_search,
            from_city_id: from_city_id,
            form_tour_id_search: form_tour_id_search,
            form_tour_id: form_tour_id,
            countNights: countNights,
            typePlacement: typePlacement
        };

        return data;
    }

    function request(showPreloader = false, updateCitiesFlag = true, updateToursFlag = true, updateToursParams = false, showPreloaderPlacement = false) {
        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/tour-core-form/',
            dataType: "json",
            data: data,
            beforeSend: function() {
                if (showPreloader) {
                    togglePreloader(true);
                }
                if (showPreloaderPlacement) {
                    togglePreloaderPlacement(true);
                }
            },
            success: function (response) {
                var from_cities = response.from_cities;
                var tours = response.tours;
                var days = response.days;
                let placementIds = response.placementIds;
                let firstAvailableParamsWithTour = response.firstAvailableParamsWithTour;

                // if (updateCitiesFlag) {
                //     updateCities(from_cities, 'from_city_item', 'from_city_');
                // }
                // if (updateToursFlag) {
                //     updateTours(tours);
                // }

                // updateDays(days);
                // updatePlacement(placementIds);

                // if (updateToursParams) {
                //     if (days.length !== 0) {
                //         setValuesWithDays(days);
                //     }
                //     setValuesWithBlockPlacement(firstAvailableParamsWithTour);
                // }
            },
            complete: function() {
                if (showPreloader) {
                    togglePreloader(false);
                }
                if (showPreloaderPlacement) {
                    togglePreloaderPlacement(false);
                }
            }
        });

    }

    //Функция для переключения прелоадера при выборе города
    function togglePreloader(isLoading) {
        let tourPreloader = $('.svg-form-loading-preloader.svg-block-tour');
        let tourNameBlock = $('.column-location__input--where').first();

        if (isLoading) {
            tourPreloader.removeClass('_not-active');
            tourNameBlock.css('pointer-events', 'none');
        } else {
            tourPreloader.addClass('_not-active');
            tourNameBlock.css('pointer-events', 'auto');
        }
    }

    //Функция для переключения прелоадера для блока размещения
    function togglePreloaderPlacement(isLoading) {
        let placementPreloader = $('.svg-form-loading-preloader.svg-block-placement');
        let placementNameBlock = $('.row-placement__wrapper').first();
        let searchBtn = $('.columns-tour__button').find('#tour_from_btn');
        let tourID = $('.tourFormTourId').val();
        let calendarWaitingMessage = $('.calendar-wait-date__notation');
        let calendarBtn = $('.form-tour__columns').find('.column-date__selected');
        let daysBtn = $('.form-tour__columns').find('.column-days__wrappers');

        if (isLoading) {
            if (tourID !== 'all-tours') {
                calendarBtn.css('pointer-events', 'none');
                calendarWaitingMessage.css('display', 'flex');
            }
            placementPreloader.removeClass('_not-active');
            placementNameBlock.css('pointer-events', 'none');
            searchBtn.prop('disabled', true);
            daysBtn.css('pointer-events', 'none');
        } else {
            if (tourID !== 'all-tours') {
                calendarBtn.css('pointer-events', 'auto');
                calendarWaitingMessage.css('display', 'none');
            }
            placementPreloader.addClass('_not-active');
            placementNameBlock.css('pointer-events', 'auto');
            searchBtn.prop('disabled', false);
            daysBtn.css('pointer-events', 'auto');
        }
    }

    function checkAllTours() {
        var tourID = $('.tourFormTourId').val();

        if (tourID === 'all-tours') {
            $('.tourNumberOfNights').val('');
            $('.preTourFormStartDate').val('');
            $('#all-tours-days').show();
            $('#all-tours-calendar').show();
            $('#days_btn').prop('disabled', true).addClass('disabled');
            $('#some').prop('disabled', true).addClass('disabled');
            $('#days_error').hide();
        } else {
            $('#all-tours-days').hide();
            $('#all-tours-calendar').hide();
            $('#days_btn').prop('disabled', false).removeClass('disabled');
            $('#some').prop('disabled', false).removeClass('disabled');
        }
    }

    function setValuesWithBlockPlacement(firstAvailableParamsWithTour) {
        let tourAvailablePlacement = firstAvailableParamsWithTour.placement;
        let tourAvailableFood = firstAvailableParamsWithTour.food;
        let tourAvailableVisa = firstAvailableParamsWithTour.visa;

        $('input[name="tour_type"]').parent().find('.tour_type_item[data-id="' + tourAvailablePlacement + '"]').click();
        $('input[type="radio"][name="TourForm[visa]"][value="' + tourAvailableVisa + '"]').click();
        $('input[type="radio"][name="TourForm[food]"][value="' + tourAvailableFood + '"]').click();

        $('#tour .row-placement__selected span').each(function(index) {
            if (index === 0) {
                const replacementValue = $('input[type="radio"][name="tour_type"]:checked').val();
                $(this).text(replacementValue);
            } else if (index === 1) {
                const foodValue = $('input[type="radio"][name="TourForm[food]"]:checked').data('text');
                $(this).text(`${translations['Питание']}: ${foodValue}`);
            } else if (index === 2) {
                const visaValue = $('input[type="radio"][name="TourForm[visa]"]:checked').data('text');
                $(this).text(`${translations['Виза']}: ${visaValue}`);
            }
        });
    }

    function setValuesWithDays(days) {
        let numberOfDays = days[0].days;

        $('#d_' + numberOfDays).find('span').click();
        $('#days_num').text(numberOfDays);
    }

    function resettingValuesBlockReplacement() {
        $('input[type="radio"][name="TourForm[visa]"]').prop('checked', false);
        $('input[type="radio"][name="TourForm[food]"]').prop('checked', false);
        //$('input[type="radio"][name="tour_type"]').prop('checked', false);
        $('.tourFormTourType').val('0');
        $('#tour .row-placement__selected span').each(function(index) {
            if (index === 0) {
                $(this).text('');
            } else if (index === 1) {
                $(this).text(`${translations['Питание']}: -`);
            } else if (index === 2) {
                $(this).text(`${translations['Виза']}: -`);
            }
        });
    }

    //Смена размещения, визы или питания
    $('input[type="radio"][name="TourForm[visa]"], input[type="radio"][name="TourForm[food]"], input[type="radio"][name="tour_type"]').on('change', function() {
        $('.preTourFormStartDate').val('');
    });

    //Очищаем поля при переключении табов "С перелетом/Без перелета"
    $('.flight-tour__true, .flight-tour__false').on('click', function () {
        let tourSearchInput = $('.form-tour-dropdown__items').parent().find('._input-wrapper');

        tourSearchInput.val('');

        $('.tourNumberOfNights').val('');
        $('.preTourFormStartDate').val('');
        $('#all-tours-days').hide();
        $('#all-tours-calendar').hide();
        $('#days_btn').prop('disabled', false).removeClass('disabled');
        $('#some').prop('disabled', false).removeClass('disabled');

        resettingValuesBlockReplacement();
    });

    //Меняем текст в span при смене перелета
    $('.flight-tour__true, .flight-tour__false').on('click', function () {
       let spanFlight = $('p[data-flight-status-block]');
       let flightStatusText = $(this).find('input').data('flight-status-text');
       let dateSpan = $(document).find('.column-full-date');

       spanFlight.text(flightStatusText);
       dateSpan.text(translations['Дата вылета']);
    });

    /**
     * Зміна статуса С перелетом або Без перелета
     */
    $(document).on('change', 'input[name="is_flight"]', function () {
        var id = $(this).val();

        if (id == 0) {
            $('#from_id_text').val('');
            $('.tourFormFromCity').val(0);
            $('#from_city_search').val('');
            $('.tourFormTourId').val('');
        }

        $('.tourFormIsFlight').val(id);

        request();
    });

    /** Город вилєта */
    $(document).on('keyup', '#from_city_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.from_city_input', function () {
        var from_id = $(this).data('id');

        $('.tourFormFromCity').val(from_id);
        $('.tourFormTourId').val('');
        $('#tour_from_city_error').css('display', 'none');

        // let tourSearchInput = $('.form-tour-dropdown__items').parent().find('._input-wrapper');

        // tourSearchInput.val('');

        //checkAllTours();
        // resettingValuesBlockReplacement();

        request(false);
    });

    /** Тур */
    $(document).on('click', '.form_tour_input', function () {
        var tour_id = $(this).data('id');

        $('.tourFormTourId').val(tour_id);
        $('#form_tour_id_error').css('display', 'none');

        checkAllTours();
        resettingValuesBlockReplacement();

        request(false, false, false, true, true);
    });

    /** Кол-во ночей */
    $(document).on('click', '.form_tour_nights_input', function () {
        var countNights = $(this).data('id');

        $('.tourNumberOfNights').val(countNights);
        $('#form_tour_id_error').css('display', 'none');

        request(false, false, false, false, false);
    });

    $(document).on('keyup', '#form_tour_id_search', function (e) {
        e.preventDefault();

        request();
    });

    /** Дата */
    $(document).on('click', '.days_item', function () {
        var days = $(this).data('id');

        $('.tourNumberOfNights').val(days);

        request(false, false, false);
    });

    /** Розміщення */
    // $(document).on('click', '.tour_type_item', function () {
    //     let values = [];

    //     $('.tour_type_item:checked').each(function () {
    //         values.push($(this).data('id'));
    //     });

    //     console.log(values);

    //     $('.tourFormTourType').val(values.join(','));
    // });

    /** Розміщення */
    $(document).on('change', '.form_main_count_tourist', function () {
        const $current = $(this);
        const currentId = $current.closest('.items-dropdown__item').data('id');

        if (currentId === 0) {
            $('.form_main_count_tourist').not($current).prop('checked', false);
            $current.prop('checked', true);
        } else {
            $('.items-dropdown__item[data-id="0"]')
                .find('.form_main_count_tourist')
                .prop('checked', false);
        }

        let values = [];
        let valuesTitle = [];

        $('.form_main_count_tourist:checked').each(function () {
            values.push($(this).closest('.items-dropdown__item').data('id'));
            
            let title = $(this).closest('.items-dropdown__item').data('title');

            let number = title.match(/\d+/);
            if (number) {
                number = number[0];

                if (!valuesTitle.includes(number)) {
                    valuesTitle.push(number);
                }
            }
        });

        if (currentId === 0) {
            $(this).closest('._input-item').find('.row-placement__selected span').html('Все');
        } else {
            $(this).closest('._input-item').find('.row-placement__selected span').html(valuesTitle.join(', '));
        }
    
        $('.tourFormTourType').val(values.join(','));
    });

    /** Кнопка форми */
    $(document).on('click', '#tour_from_btn', function (e) {
        e.preventDefault();

        var fromCity = fromCityValidation();
        var tourID = $('.tourFormTourId').val();
        var date = true, days = true;

        if (tourID !== 'all-tours') {
            date = dateValidation();
          //  days = daysValidation();
        }

        var countPeoples = formTourCountsPeople();

        if (fromCity && days && date && countPeoples) {
            var date = $('.preTourFormStartDate').val();
            $('.tourFormStartDate').val(date);


            $('#tour').submit();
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

    /**
     * Проверка на нулевые значения количества людей
     * @returns {boolean|*}
     */
    function formTourCountsPeople() {
        let countAdults = $('input[name="TourForm[number_of_adults]"]').val();
        let countChildrens = $('input[name="TourForm[number_of_children]"]').val();
        let countBabies = $('input[name="TourForm[number_of_baby]"]').val();

        if (countAdults == 0 && countChildrens == 0 && countBabies == 0) {
            $('.row-tourists .error').css('display', 'block');
            var status = false;
        } else {
            $('.row-tourists .error').css('display', 'none');
            var status = true;
        }

        return status;
    }

    $('.filter_tour_tab, .filter_excursion_tab, .filter_hotel_tab').on('click', function () {
        $('.transfer_div').css('display', 'none');
        $('.guide_div').css('display', 'none');
    });

    function filterSearchSelectItems(inputSelector, itemSelector, titleSelector) {
        $(inputSelector).on('keyup', function() {
            let searchText = $(this).val().toLowerCase();

            $(itemSelector).each(function() {
                let cityName = $(this).find(titleSelector).text().toLowerCase();

                if (cityName.includes(searchText)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    }

    filterSearchSelectItems('#transfer_from_city_search', '.transfer_from_city_item', '.items-dropdown__title');
    filterSearchSelectItems('#transfer_route_search', '.transfer_route_item', '.items-dropdown__title');
});