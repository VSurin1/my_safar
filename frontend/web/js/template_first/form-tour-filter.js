
function initSliderAndLightbox() {
    $(".owl-carousel").owlCarousel({
        items: 1,
        autoWidth: true,
        margin: 5,
        loop: true,
        nav: true,
        navText: [
            "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"800px\" height=\"800px\" viewBox=\"0 0 24 24\" fill=\"none\">\n" +
            "<path d=\"M14.2893 5.70708C13.8988 5.31655 13.2657 5.31655 12.8751 5.70708L7.98768 10.5993C7.20729 11.3805 7.2076 12.6463 7.98837 13.427L12.8787 18.3174C13.2693 18.7079 13.9024 18.7079 14.293 18.3174C14.6835 17.9269 14.6835 17.2937 14.293 16.9032L10.1073 12.7175C9.71678 12.327 9.71678 11.6939 10.1073 11.3033L14.2893 7.12129C14.6799 6.73077 14.6799 6.0976 14.2893 5.70708Z\" fill=\"#0F0F0F\"/>\n" +
            "</svg>",
            "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"800px\" height=\"800px\" viewBox=\"0 0 24 24\" fill=\"none\">\n" +
            "<path d=\"M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z\" fill=\"#0F0F0F\"/>\n" +
            "</svg>"
        ],
        dots: true,
    });

    $('.slider-search-tour-item').on('click', function () {
        let tourItem = $(this).data('tour-item');

        GLightbox({
            selector: '.slider-search-tour-item[data-tour-item="' + tourItem + '"] .tour-logo',
            autoplayVideos: false,
            skin: 'tour-slider',
            loop: true,
        });
    });
}

$(document).ready(function () {
    initSliderAndLightbox();
});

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

    function updateTours(tours, form_tour_id) {
        $('#all-tours-calendar').hide();
        if (form_tour_id === 'all-tours') {
            $('#all-tours-calendar').show();
        }
        if (tours) {
            $('form#tour .search-form__input_cities-where .items-dropdown_cities-where .simplebar-content').html('');
            tours.forEach(function (tour, index) {
                const isChecked = tour.id == form_tour_id ? 'checked' : '';
                $('form#tour .search-form__input_cities-where .items-dropdown_cities-where .simplebar-content').append(`
                    <li class="items-dropdown__city to_city_item form_tour_item" id="form_tour_id_${tour.id}">
                        <div class="items-dropdown__checkbox checkbox checkbox_search">
                            <input id="c_2${index}" class="checkbox__input checkbox__input_search"
                                   type="radio" ${isChecked} value="${tour.id}" name="TourForm[form_tour_id]">
                            <label for="c_2${index}" class="checkbox__label checkbox__label_search">
                                <span class="checkbox__text checkbox__text_search form_tour_id_input"
                                      data-id="${tour.id}" data-title="${tour.title}">
                                    ${tour.title}
                                </span>
                            </label>
                        </div>
                    </li>
                `);
            });
        }
    }

    function formData() {
        var is_flight = $('.tourViewFormIsFlight').val();
        var from_city_search = $('#tour_from_city_search').val();
        var from_city_id = $('.tourViewFormFromCity').val();

        var form_tour_id_search = $('#form_tour_id_search').val();
        var form_tour_id = $('.tourViewFormTourId').val();

        var data = {
            is_flight: is_flight,
            from_city_search: from_city_search,
            from_city_id: from_city_id,
            form_tour_id_search: form_tour_id_search,
            form_tour_id: form_tour_id,
        };

        return data;
    }

    function request() {

        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/tour-view-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var from_cities = response.from_cities;
                var tours = response.tours;

                //updateCities(from_cities, 'from_city_item', 'from_city_');
                //updateTours(tours, data.form_tour_id);
            }
        });

    }

    /** Город вилєта */
    $(document).on('keyup', '#tour_from_city_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.from_city_input', function () {
        var from_id = $(this).data('id');
        var from_title = $(this).data('title');

        $('.tourViewFormFromCity').val(from_id);
        $('#tour_from_city_error').css('display', 'none');
        $('.from_city_title').text(from_title);
        $('.tourViewFormTourId').val('');

        request();
    });

    /** Тур */
    $(document).on('keyup', '#form_tour_id_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.form_tour_nights_input', function () {
        var countNights = $(this).data('id');
        var countTitle = $(this).data('title');

        $('.tourFormNumberOfNights').val(countNights);
        $('.form_tour_title').text(countTitle);
        $('form#tour .search-form__input_cities-where').removeClass('_active');

        request();
    });

    function calculatorInstallmentTour() {
        if (document.querySelector('.containerInstallmentTour')) {
            var currency = localStorage.getItem('currentCurrency');
            const priceTour = document.querySelectorAll('.search__price-sale');
            const installmentThreeMonths = document.querySelectorAll('.installmentThreeMonths');
            const installmentSixMonths = document.querySelectorAll('.installmentSixMonths');
            const installmentNineMonths = document.querySelectorAll('.installmentNineMonths');
            const installmentMain = document.querySelectorAll('.installmentMain');
            let currentCurrencyKGS = document.querySelector('.current__currency-kgs').textContent;
            let currentCurrencyRUB = document.querySelector('.current__currency-rub').textContent;
            let currentCurrencyKZT = document.querySelector('.current__currency-kzt').textContent;
            let currentCurrencyUZS = document.querySelector('.current__currency-uzs').textContent;

            var installmentAddPrice = parseInt(settingsInstallment['installment_fix_price']);

            var firstFinancingPeriod = parseInt(settingsInstallment['first_financing_period']);
            var secondFinancingPeriod = parseInt(settingsInstallment['second_financing_period']);
            var thirdFinancingPeriod = parseInt(settingsInstallment['third_financing_period']);

            var firstFinancingPeriodForPercentage = parseInt(settingsInstallment['first_percentage']) / 100;
            var secondFinancingPeriodForPercentage = parseInt(settingsInstallment['second_percentage']) / 100;
            var thirdFinancingPeriodForPercentage = parseInt(settingsInstallment['third_percentage']) / 100;

            if (currency == 'kgs') {
                priceTour.forEach((priceElement, index) => {
                    const priceTourValue = priceElement.textContent;
                    var numericString = priceTourValue.replace(/[^0-9.,]/g, '');

                    var numericValue = parseFloat(numericString);
                    var numericValue = numericValue + (installmentAddPrice * currentCurrencyKGS);

                    function calculate() {
                        if (installmentThreeMonths[index]) {
                            let f1 = numericValue + (numericValue * firstFinancingPeriodForPercentage);
                            installmentThreeMonths[index].innerHTML = Math.round(f1 / firstFinancingPeriod);
                        }

                        if (installmentSixMonths[index]) {
                            let f1 = numericValue + (numericValue * secondFinancingPeriodForPercentage);
                            installmentSixMonths[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                            installmentMain[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                        }

                        if (installmentNineMonths[index]) {
                            let f1 = numericValue + (numericValue * thirdFinancingPeriodForPercentage);
                            installmentNineMonths[index].innerHTML = Math.round(f1 / thirdFinancingPeriod);
                        }
                    }

                    calculate();
                });
            } else if (currency == 'kzt') {
                priceTour.forEach((priceElement, index) => {
                    const priceTourValue = priceElement.textContent;
                    var numericString = priceTourValue.replace(/[^0-9.,]/g, '');

                    var numericValue = parseFloat(numericString);

                    const somToCurrencyRate = (numericValue / currentCurrencyKZT) * currentCurrencyKGS;
                    const inputValueInCurrency = somToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

                    function calculate() {
                        if (installmentThreeMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                            installmentThreeMonths[index].innerHTML = Math.round(f1 / firstFinancingPeriod);
                        }

                        if (installmentSixMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                            installmentSixMonths[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                            installmentMain[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                        }

                        if (installmentNineMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                            installmentNineMonths[index].innerHTML = Math.round(f1 / thirdFinancingPeriod);
                        }
                    }

                    calculate();
                });
            } else if (currency == 'uzs') {
                priceTour.forEach((priceElement, index) => {
                    const priceTourValue = priceElement.textContent;
                    var numericString = priceTourValue.replace(/[^0-9.,]/g, '');

                    var numericValue = parseFloat(numericString);

                    const sumToCurrencyRate = (numericValue / currentCurrencyUZS) * currentCurrencyKGS;
                    const inputValueInCurrency = sumToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

                    function calculate() {
                        if (installmentThreeMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                            installmentThreeMonths[index].innerHTML = Math.round(f1 / firstFinancingPeriod);
                        }

                        if (installmentSixMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                            installmentSixMonths[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                            installmentMain[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                        }

                        if (installmentNineMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                            installmentNineMonths[index].innerHTML = Math.round(f1 / thirdFinancingPeriod);
                        }
                    }

                    calculate();
                });
            } else if (currency == 'rub') {
                priceTour.forEach((priceElement, index) => {
                    const priceTourValue = priceElement.textContent;
                    var numericString = priceTourValue.replace(/[^0-9.,]/g, '');

                    var numericValue = parseFloat(numericString);

                    const rubToCurrencyRate = (numericValue / currentCurrencyRUB) * currentCurrencyKGS;
                    const inputValueInCurrency = rubToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

                    function calculate() {
                        if (installmentThreeMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                            installmentThreeMonths[index].innerHTML = Math.round(f1 / firstFinancingPeriod);
                        }

                        if (installmentSixMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                            installmentSixMonths[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                            installmentMain[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                        }

                        if (installmentNineMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                            installmentNineMonths[index].innerHTML = Math.round(f1 / thirdFinancingPeriod);
                        }
                    }

                    calculate();
                });
            } else {
                priceTour.forEach((priceElement, index) => {
                    const priceTourValue = priceElement.textContent;
                    var numericString = priceTourValue.replace(/[^0-9.,]/g, '');

                    numericString = numericString.replace(',', '.');
                    var numericValue = parseFloat(numericString);

                    const dollarToCurrencyRate = currentCurrencyKGS;
                    const inputValueInCurrency = (numericValue * dollarToCurrencyRate) + (installmentAddPrice * currentCurrencyKGS);

                    function calculate() {
                        if (installmentThreeMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                            installmentThreeMonths[index].innerHTML = Math.round(f1 / firstFinancingPeriod);
                        }

                        if (installmentSixMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                            installmentSixMonths[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                            installmentMain[index].innerHTML = Math.round(f1 / secondFinancingPeriod);
                        }

                        if (installmentNineMonths[index]) {
                            let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                            installmentNineMonths[index].innerHTML = Math.round(f1 / thirdFinancingPeriod);
                        }
                    }

                    calculate();
                });
            }
        }
    }

    function setTouristInUrl() {
        let adultsInputValue = $("input[name='TourForm[number_of_adults]'][data-quantity-value='adults']").val();
        let childrenInputValue = $("input[name='TourForm[number_of_children]'][data-quantity-value='childrens']").val();
        let babyInputValue = $("input[name='TourForm[number_of_baby]'][data-quantity-value='rooms']").val();

        let currentURL = new URL(window.location.href);
        currentURL.searchParams.set('TourForm[number_of_adults]', adultsInputValue);
        currentURL.searchParams.set('TourForm[number_of_children]', childrenInputValue);
        currentURL.searchParams.set('TourForm[number_of_baby]', babyInputValue);
        window.history.pushState({ path: currentURL.href }, '', currentURL.href);
    }

    function completeLoadingAnimation2() {
        $('#loadingBar').stop().animate({ width: '100%', opacity: 0 }, 'linear', function () {
            $('.skeleton-loader').hide();
            $('#loadingBar').hide();
            $('.search-tour-h1--looking').hide();
            $('.search-tour-h1--result').show();
            $('.body-substrate').removeClass('active');
            $('#openPopupCallButton.tour-call__btn').css('display', 'flex');
            $(this).css({ width: 0, opacity: 1 });
        });
    }

    function startLoadingAnimation2() {
        $('#loadingBar').css({ width: 0 });

        $('#loadingBar').animate({ width: '100%' }, {
            duration: 1000,
            complete: function () {
                $(this).css({ width: 0 });
                startLoadingAnimation2();
            }
        });
    }


    /** Кнопка форми */
    $(document).on('click', '#tour_from_btn', function (e) {
        e.preventDefault();

        $('#openPopupCallButton.tour-call__btn').css('display', 'none');

        $('#search-tour-list').html($('.search-tour-list--skeleton-views').html());

        $('.search-filter').hide();

        var fromCity = fromCityValidation();

        if (fromCity) {
            var date = $('.preTourFormStartDate').val();
            $('.tourFormStartDate').val(date);

            let dataString = $("form#tour, form#sidebar-tour").serialize();
            let url = $('form#tour').attr('action') + '?' + dataString + '&is_sort_price=true';

            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#search-tour-list').html(data.view);
                    $('.wrapper-graphics').html(data.graphics);
                    $('.wrapper-sidebar').html(data.placement);
                    $('.neighbor_date_tour .date-second__wrapper').html(data.neighborDate);
                    calculatorInstallmentTour();
                    setTouristInUrl();
                    initSliderAndLightbox();

                    var newUrl = window.location.protocol + "//" + window.location.host + url;
                    history.pushState({ path: newUrl }, '', newUrl);

                    completeLoadingAnimation2();

                    $('.skeleton-loader').hide();
                    $('#loadingBar').hide();
                    $('.search-tour-h1--looking').hide();
                    $('.search-tour-h1--result').show();

                    $('.search-filter').attr('style', function (i, s) { return (s || '') + 'display: flex !important;'; });
                    $('.search-filter .selected-filter-label[data-type="visa"]').text($('#tourform-visa input:checked').closest('.radio').find('.badge').text());
                    $('.search-filter .selected-filter-label[data-type="food"]').text($('#tourform-food input:checked').closest('.radio').find('.badge').text());
                    if (typeof updateSearchFilterPlacementLabel === 'function') {
                        updateSearchFilterPlacementLabel();
                    } else {
                        $('.search-filter .selected-filter-label[data-type="placement"]').text($('#tourform-types_room__desc input:checked').closest('.radio').find('.badge').text());
                    }

                    $('.search-filter').show();
                },
                error: function (xhr, status, error) {
                    console.error("Error: " + status + ", " + error);
                }
            });

            startLoadingAnimation2();
            $('.skeleton-loader').show();
            $('#loadingBar').show();
            $('.search-tour-h1--looking').show();
            $('.search-tour-h1--result').hide();
            $('.neighbor_date_tour .pre_loader_search_tour').css('display', 'block');
            $('.body-substrate').removeClass('active');
        }
    });

    /**
     * Валідація From City
     * @returns {boolean|*}
     */
    function fromCityValidation() {
        var from = $('.tourViewFormFromCity').val();
        if (from) {
            $('#tour_from_city_error').css('display', 'none');
            var status = true;
        } else {
            $('#tour_from_city_error').css('display', 'block');
            var status = false;
        }

        return status;
    }

    /** Календар */
    $(document).on('click', '#calendar_btn', function () {
        console.log('some1');
        getCalendarDate();
    });

    /** Закрытие модального окна календаря */
    $(document).on('click', '.close', function (e) {
        $('#schedule').toggle();
    });

    /** Выбор даты из календаря */
    // $(document).on('click', '.start_date', function () {
    //     var full_date = $(this).data('full_date');
    //     var days = $(this).data('days');

    //     if (full_date && days) {
    //         $('#calendar-date').val(full_date);
    //         $('#calendar_btn').val(full_date);
    //         $('.preTourFormStartDate').val(full_date);
    //         $('.tourFormNumberOfNights').val(days);
    //         $('#schedule').toggle();
    //     }
    // });

    let startDate = null;
    let endDate = null;

    $(document).on('click', '.available', function () {
        let full_date = $(this).data('full_date');
        console.log(full_date);

        if (endDate !== null) {
            resetRange();
        }

        if (startDate === null) {
            startDate = full_date;
            $(this).addClass('range-start');
            return;
        }

        endDate = full_date;

        if (parseDate(endDate) < parseDate(startDate)) {
            [startDate, endDate] = [endDate, startDate];
        }

        $(this).addClass('range-end');
        highlightRange(startDate, endDate);

        $('.preTourFormStartDate').val(startDate);
        $('.preTourFormEndDate').val(endDate);

        $('#calendar_btn').val( `${formatDayMonth(startDate)} - ${formatDayMonth(endDate)}`);
    });

    function highlightRange(start, end) {
        let s = parseDate(start);
        let e = parseDate(end);

        if (!s || !e) return;

        $('.available').each(function () {
            let d = parseDate($(this).data('full_date'));
            if (!d) return;
            if (d > s && d < e) {
                $(this).addClass('in-range');
            }
        });
    }

    function parseDate(str) {
        if (!str) return null;

        let [d, m, y] = str.split('.');
        return new Date(y, m - 1, d);
    }

    function formatDayMonth(dateStr) {
        if (!dateStr) return '';
        let [d, m] = dateStr.split('.');
        return `${d}.${m}`;
    }

    function resetRange() {
        startDate = null;
        endDate = null;

        $('.available').removeClass('range-start range-end in-range');
        $('.preTourFormStartDate').val('');
        $('.preTourFormEndDate').val('');
    }

    function restoreRangeFromInputs() {
        let start = $('.preTourFormStartDate').val();
        let end = $('.preTourFormEndDate').val();

        console.log(start);

        if (!start || !end) return;

        startDate = start;
        endDate   = end;

        highlightRange(startDate, endDate);

        $('.available').each(function () {
            let date = $(this).data('full_date');

            if (date === start) {
                $(this).addClass('range-start');
            }

            if (date === end) {
                $(this).addClass('range-end');
            }
        });
    }

    /** Получение данных для календаря */
    function getCalendarDate(prev, next) {

        var prevParam = '';
        if (prev) {
            prevParam = '&prev=' + prev;
        }

        var nextParam = '';
        if (next) {
            nextParam = '&next=' + next;
        }

        $.ajax({
            url: '/calendar/get-days/',
            data: $('#tour').serialize() + prevParam + nextParam,
            dataType: 'json'
        }
        ).done(function (data) {
            $('#calendar_days').html(data.html);
            $('#schedule').show();

            if (data.total == 0) {
                $('#calendar_error').css('display', 'block');
            } else {
                $('#calendar_error').css('display', 'none');
            }

            restoreRangeFromInputs();
        });
    }

    /** Кнопка "Назад */
    $(document).on('click', '.prev', function () {
        var firstTh = $('.current_month_tbody tr:first');
        var prev = firstTh.parent().find('td:first');

        console.log('firstTh', prev.data('full_date'));
        getCalendarDate(prev.data('full_date'), '');
    });

    /** Кнопка вперед */
    $(document).on('click', '.next', function (e) {
        e.preventDefault();

        var lastTh = $('.next_month_tbody tr:last');
        var next = lastTh.parent().find('td:last');

        console.log('lastTd', next.data('full_date'));
        getCalendarDate('', next.data('full_date'));

        $('.prev').css('display', 'block');
    });

    $(document).on('click', '.items-dropdown__list-persons .items-dropdown__button', function () {
        $('body').find('.search-form__input_peoples').removeClass('_active');
        $('body').find('.search-form__button').removeClass('_active');
    });

    $(document).on('click', '.days_filter', function () {
        $('#all_number_of_nights').prop('checked', false);
    });

    $(document).on('change', '.js-types-room', function () {
        const $current = $(this);
        const currentValue = Number($current.val());

        if (currentValue === 0 && $current.prop('checked')) {
            $('.js-types-room')
                .not($current)
                .prop('checked', false);
            return;
        }

        if (currentValue !== 0 && $current.prop('checked')) {
            $('.js-types-room')
                .filter(function () {
                    return Number(this.value) === 0;
                })
                .prop('checked', false);
        }
    });
});
