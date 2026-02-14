// Select
try {
    $(document).ready(function () {
        $('.js-example-basic-single').select2();
    });
} catch (e) {

}
try {
    $(document).ready(function () {
        $('.js-example-basic-single2').select2();
    });
} catch (e) {

}
// Preloader
try {
    $(document).ready(function () {
        $('.pre_loader').remove();
    });
} catch (e) {

}
// Currencies
try {
    const btnCurrencies = document.querySelectorAll('.header__currencies span'),
        blockCurr = document.querySelectorAll('.header__currencies_items');

    btnCurrencies.forEach((btnCurrencies) => {
        btnCurrencies.addEventListener('click', (e) => {
            e.preventDefault();

            blockCurr.forEach((blockCurr) => {
                blockCurr.style.display = 'block';
            })
        });
    })
} catch (e) {

}

// Languages
try {
    const btnLanguages = document.querySelectorAll('.header__languages span'),
        blockLang = document.querySelectorAll('.header__languages_box');

    btnLanguages.forEach((btnLanguages) => {
        btnLanguages.addEventListener('click', (e) => {
            e.preventDefault();
            blockLang.forEach((blockLang) => {
                blockLang.style.display = 'block';
            })
        });
    })
} catch (e) {

}

// Profile
try {
    const btnProfile = document.querySelector('.header__profile span'),
        blockProf = document.querySelector('.profile__items');

    btnProfile.addEventListener('click', (e) => {
        e.preventDefault();
        blockProf.style.display = 'block';
    });
} catch (e) {

}

// Nearest
try {
    const btnNearest = document.querySelector('.header__nearest'),
        blockNear = document.querySelector('.nearest__back');

    btnNearest.addEventListener('click', (e) => {
        e.preventDefault();
        blockNear.style.display = 'flex';
        $('body').addClass('body-no-scroll');
    });
} catch (e) {

}

// Tourists
try {
    if (document.querySelector('.form__input_block-tourists')) {
        const btnTourists = document.querySelector('.tourists__block'),
            blockTour = document.querySelector('.form__input_block-tourists');
        btnTourists.addEventListener('click', (e) => {
            e.preventDefault();
            blockTour.style.display = 'flex';
        });
    }

    $('.tourists__block').on('click', function () {
        $('.form__input_block-tourists').css('display', 'flex');
    });

    $('.form__input_block-tourists .close').on('click', function () {
        $('.form__input_block-tourists').css('display', 'none');
    });
} catch (e) {

}


// Menu
try {
    const btnMenu = document.querySelector('.header__menu_mobile .fa-bars'),
        blockMenu = document.querySelector('.header__menu_box');
    btnMenu.addEventListener('click', (e) => {
        e.preventDefault();
        blockMenu.style.display = 'block';
    });
} catch (e) {

}

// Close menu
try {
    const closeMenu = document.querySelector('.close-mobile'),
        closeBlock = document.querySelector('.header__menu_box');
    closeMenu.addEventListener('click', (e) => {
        e.preventDefault();
        closeBlock.style.display = 'none';
    });
} catch (e) {

}

// Close
try {
    const close = document.querySelectorAll('.close'),
        blockLanguages = document.querySelectorAll('.header__languages_box'),
        blockCurrencies = document.querySelectorAll('.header__currencies_items'),
        blockProfile = document.querySelector('.profile__items'),
        blockNearest = document.querySelector('.nearest__back'),
        blockTourists = document.querySelector('.form__input_block-tourists'),
        blockRegisterPartner = document.querySelector('.modal-partner-register'),
        blockRegisterPartnerSuccess = document.querySelector('.modal-partner-register-success');

    close.forEach((close) => {
        close.addEventListener('click', (e) => {
            e.preventDefault();
            blockLanguages.forEach((blockLanguages) => {
                blockLanguages.style.display = 'none';
            })
            blockCurrencies.forEach((blockCurrencies) => {
                blockCurrencies.style.display = 'none';
            })
            if (blockProfile) {
                blockProfile.style.display = 'none';
            }

            blockNearest.style.display = 'none';
            if (blockTourists) {
                blockTourists.style.display = 'none';
            }
            if (blockRegisterPartner) {
                blockRegisterPartner.style.display = 'none';
            }

            if (blockRegisterPartnerSuccess) {
                blockRegisterPartnerSuccess.style.display = 'none';
            }

        });
    });
} catch (e) {

}

// Hotels
try {
    if (document.querySelector('.hotels__results')) {
        $('#search-tour-list').on('click', '.hotels__button', function () {
            let key = $(this).data('key');
            $(".hotels__results").css('display', 'none');
            $(".hotels__results[data-key='" + key + "']").css('display', 'flex');

            let heightSearchBlock = $('.search__union').height();

            $('.search__union').css('height', heightSearchBlock + 'px');
            $(".hotels__results[data-key='" + key + "']").data('heightHotel', heightSearchBlock);
        });

        $('#search-tour-list').on('click', '.hotels__results .results__close', function () {
            $(".hotels__results").css('display', 'none');

            $('.search__union').css('height', 'auto');

            $(this).closest('.hotels__results').removeData('heightHotel');
        });
    }
} catch (e) {

}


// Curency
try {
    $(document).ready(function () {
        $('.currencies_item').on('click', function () {
            $('.header__currencies_items.select-currency').hide();
            $('html').removeClass('select-open-currency');

            let currency = $(this).data('currency');

            $.ajax({
                type: "POST",
                data: {
                    currency: currency
                },
                url: '/site/set-currency/',
                success: function () {
                    window.location.reload();
                }
            });
        });
    });
} catch (e) {

}

// Google Translate
(function () {
    $('.select-lang').on('click', function () {
        new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
    });
    $('.select-lang_mob').on('click', function () {
        new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element_mob');
    });
})();

// Calendar
try {
    (function () {
        if ($(window).width() > '769') {
            $('.form__input_block-mob').remove();
        } else {
            $('.form__input_block-desc').remove();
        }

        const Calendar = function () {
            this.months = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
            this.DaysOfWeek = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
            let date = new Date();
            this.nowYear = date.getFullYear()
            this.nowMonth = date.getMonth();
            this.nowDay = date.getDate()
            this.countYear = 10;
        }

        Calendar.prototype.renderSelectMonth = function () {
            let monthInner = document.querySelector('#months .custom-select__body');
            let monthNow = document.querySelector('#months .custom-select__val')
            monthNow.innerText = this.months[this.nowMonth];
            this.months.forEach((el, index) => {
                let option = document.createElement('div')
                option.className = 'custom-select__item'
                option.value = el
                option.innerHTML = `
          <span class="custom-select__choose">
            ${el}
          </span>
          <input class="custom-select__radio" data-index="${index}" value="${el}" name="month" type="radio">
          `
                monthInner.append(option)
            })
        }


        Calendar.prototype.renderSelectYear = function () {
            let yearInner = document.querySelector('#year .custom-select__body');
            let yearNow = document.querySelector('#year .custom-select__val')
            yearNow.innerText = this.nowYear
            let arrYears = [];
            for (let i = this.nowYear; i <= this.nowYear + this.countYear; i++) {
                arrYears.push(i);
            }
            arrYears.forEach((el, index) => {
                let option = document.createElement('div')
                option.className = 'custom-select__item'
                option.value = el
                option.innerHTML = `
          <span class="custom-select__choose">
            ${el}
          </span>
          <input class="custom-select__radio" value="${el}" name="month" type="radio">
          `
                yearInner.append(option)
            })
        }

        Calendar.prototype.showcurr = function () {
            this.showMonth(this.nowYear, this.nowMonth);
        };

        // write days
        Calendar.prototype.showMonth = function (y, m) {
            if (typeof list_date_tour_for_calendar !== 'undefined') {
                console.log(list_date_tour_for_calendar);
            }
            let d = new Date()
            let firstDayOfMonth = new Date(y, m, 1).getDay()
            let lastDateOfMonth = new Date(y, m + 1, 0).getDate()
            let lastDayOfLastMonth = m == 0 ? new Date(y - 1, 11, 0).getDate() : new Date(y, m, 0).getDate();

            let html = '<table>';

            let i = 1;
            do {

                let dow = new Date(y, m, i).getDay();

                if (dow == 0) {

                }

                else if (i == 1) {

                    let k = lastDayOfLastMonth - firstDayOfMonth + 1;
                    for (let j = 0; j < firstDayOfMonth; j++) {
                        html += '<div class="calendar__days-item not-current">' + k + '</div>';
                        k++;
                    }
                }

                let classDateActive = 'not-current';
                if (typeof list_date_tour_for_calendar !== 'undefined') {
                    var tourMonth = m + 1;
                    var tourDate = i + '.' + tourMonth + '.' + y;
                    var hasDay = list_date_tour_for_calendar.filter(item => {
                        return item === tourDate;
                    });

                    if (hasDay.length > 0) {
                        classDateActive = 'active';
                    }
                }

                let chk = new Date();
                let chkY = chk.getFullYear();
                let chkM = chk.getMonth();

                if ($('#calendar-date').data('show-day')) {
                    if (chkY == this.currYear && chkM == this.currMonth && i == this.currDay) {
                        html += '<div class="calendar__days-item today">' + i + '</div>';
                    } else {
                        html += '<div class="calendar__days-item normal">' + i + '</div>';
                    }
                } else {
                    if (chkY == this.currYear && chkM == this.currMonth && i == this.currDay) {
                        html += '<div class="calendar__days-item today ' + classDateActive + ' ">' + i + '</div>';
                    } else {
                        html += '<div class="calendar__days-item normal ' + classDateActive + ' ">' + i + '</div>';
                    }
                }


                if (dow == 6) {
                }

                else if (i == lastDateOfMonth) {
                    let k = 1;
                    for (dow; dow < 6; dow++) {
                        html += '<div class="not-current calendar__days-item">' + k + '</div>';
                        k++;
                    }
                }

                let monthNow = document.querySelector('#months .custom-select__val')
                monthNow.innerText = this.months[m];

                let yearNow = document.querySelector('#year .custom-select__val')
                yearNow.innerText = Number(y);

                i++;
            } while (i <= lastDateOfMonth);
            document.querySelector('.calendar__days').innerHTML = html;
        }
        Calendar.prototype.getDateVal = function (d, m, y) {
            const input = document.querySelector('#calendar-date')

            d = d < 10 ? '0' + d : d;
            m = Number(m) + 1;
            m = m < 10 ? '0' + m : m;
            $('#calendar-date').val(`${d}.${m}.${y}`)
            // $('#calendar-date').val(`${d}.${m}.${y}`)

        }


        // Start calendar
        let calendar = new Calendar();

        calendar.renderSelectMonth()
        calendar.renderSelectYear()
        calendar.showcurr();

        $('#months .custom-select__radio').on('change', function () {
            let month = +$(this).attr('data-index')
            calendar.nowMonth = month
            calendar.showMonth(calendar.nowYear, calendar.nowMonth)
            $('#months').children('.custom-select__body').slideToggle()
            calendar.showcurr();
        })
        $('#year .custom-select__radio').on('change', function () {
            let year = +$(this).val()
            calendar.nowYear = year
            calendar.showMonth(calendar.nowYear, calendar.nowMonth)
            $('#year').children('.custom-select__body').slideToggle()
            calendar.showcurr();
        })

        document.querySelector('.calendar__days').addEventListener('click', function (e) {
            if (e.target.classList.contains('normal')) {
                let day = e.target.innerText

                calendar.nowDay = day
                calendar.getDateVal(calendar.nowDay, calendar.nowMonth, calendar.nowYear);
                $('.input-date__calendar').slideUp()
                $('.input-date').addClass('filed')
                $('.input-date').removeClass('error')
            }

        })
        $('#calendar-date').on('click', function () {
            $('.input-date__calendar').slideToggle()

            setTimeout(() => {
                calendar.showcurr();
            }, 400)

            let nowMonth = this.nowMonth;
            let nowYear = this.nowYear;
            if (typeof list_date_tour_for_calendar !== 'undefined' && list_date_tour_for_calendar.length > 0) {
                let date = list_date_tour_for_calendar[list_date_tour_for_calendar.length - 1].split('.');
                nowMonth = date[1] - 1;
                nowYear = date[2];
            }

            if (typeof nowMonth !== "undefined") {
                calendar.nowMonth = nowMonth
            }

            if (typeof nowYear !== "undefined") {
                calendar.nowYear = nowYear
            }

            calendar.showcurr();
        })

        $(document).mouseup(function (e) {
            var div = $('.form__input_block.input-date'); // тут указываем ID элемента
            if (!div.is(e.target) // если клик был не по нашему блоку
                && div.has(e.target).length === 0) { // и не по его дочерним элементам
                $('.input-date__calendar').slideUp(); // скрываем его
            }
        });

        $('.calendar-date').on('click', function () {
            calendar.showcurr();
        });

        $('.custom-select__header').on('click', function () {
            $(this).parents('.custom-select').toggleClass('open')
            $(this).next().slideToggle()
        })

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.custom-select')) {
                $('.custom-select__body').slideUp();
                $('.custom-select').removeClass('open')
            }
        })

        $(document).mouseup(function (e) { // событие клика по веб-документу
            var div = $(".form__input_block-tourists"); // тут указываем ID элемента
            if (!div.is(e.target) // если клик был не по нашему блоку
                && div.has(e.target).length === 0) { // и не по его дочерним элементам
                div.hide(); // скрываем его
            }
        });

        $('.custom-select__radio').on('click', function () {
            let value = $(this).val()
            $(this).parents('.custom-select__item').addClass('current').siblings().removeClass('current')
            $(this).parents('.custom-select').find('.custom-select__val').text(value)
            $(this).parents('.custom-select').addClass('filed').removeClass('open')
            $(this).parents('.custom-select').addClass('filed').removeClass('error')
            $(this).parents('.custom-select__body').slideToggle()
            // $(this).parents()
        })

        $('.select_next_month_arrow').on('click', function () {
            let custom_select_month = $('#months .custom-select__val').text();

            var custom_select_index_moth = $('#months .custom-select__item').find('input[value="' + custom_select_month + '"]').attr('data-index');
            custom_select_index_moth++;
            if (custom_select_index_moth == 12) {
                custom_select_index_moth = 0;
            }

            $('#months .custom-select__item').find('input[data-index="' + custom_select_index_moth + '"]').click();
            $('#months .custom-select__body').hide();
        });

        $('#calendar-date').on('input', function (e) {
            e.target.value = '';
        });
    })();
} catch (e) {

}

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

calculatorInstallmentTour();

(function () {
    $('#place-input').on('click', function (e) {
        e.stopPropagation();
    });

    var $placeDropdown = $('#place-dropdown');
    var $placeCountLabel = $('#number_of_adults-label');
    var $childPlaceCountLabel = $('#number_of_children-label');
    var $babyPlaceCountLabel = $('#number_of_baby-label');
    var max_peoples = $('#tourform-number_of_adults').attr('max');

    // $('#tour').on('afterValidate', function (e, messages) {
    //     if ((messages['tourform-number_of_adults'] != undefined && messages['tourform-number_of_adults'].length > 0)
    //         || (messages['tourform-number_of_children'] != undefined) && messages['tourform-number_of_children'].length > 0) {
    //         $placeDropdown.addClass('has-error');
    //     } else {
    //         $placeDropdown.removeClass('has-error');
    //     }
    // });
    $('#tourform-number_of_adults').on('change', function () {
        let adults = $('#tourform-number_of_adults').val();
        let children = $('#tourform-number_of_children').val();

        let peoples = Number(adults) + Number(children);
        let max_people = max_peoples;
        if (max_peoples != undefined && peoples > max_people) {
            let res = max_people - children;
            $('#tourform-number_of_adults').val(String(res));
        }

        var val = $(this).val();
        $placeCountLabel.html(val);
    });

    $('#tourform-number_of_children').on('change', function () {
        let adults = $('#tourform-number_of_adults').val();
        let children = $('#tourform-number_of_children').val();

        let peoples = Number(adults) + Number(children);
        let max_people = max_peoples;
        if (max_peoples != undefined && peoples > max_people) {
            let res = max_people - adults;
            $('#tourform-number_of_children').val(String(res));
        }

        var val = $(this).val();
        $childPlaceCountLabel.html(val);
    });

    $('#tourform-number_of_baby').on('change', function () {
        var val = $(this).val();
        $babyPlaceCountLabel.html(val);
    });

    $('#tourform-from_country').on('change', function () {
        var val = $(this).val();
        $.ajax({
            url: '/tour/get-cities/',
            data: { id: val },
            dataType: 'json',
        }
        )
            .done(function (data) {
                $('#tourform-from_city')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-from_city").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-from_city").change();
                getCalendarDate();
            });
    });

    $('#tourform-country').on('change', function () {
        var val = $(this).val();
        $.ajax({
            url: '/tour/get-arrival-cities/',
            data: { id: val },
            dataType: 'json',
        }
        )
            .done(function (data) {
                $('#tourform-to_city')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-to_city").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-to_city").change();
                getCalendarDate();
            });
    });

    $('#tourform-to_city').on('change', function () {
        var val = $(this).val();
        $.ajax({
            url: '/tour/get-hotels/',
            data: { id: val },
            dataType: 'json',
        }
        )
            .done(function (data) {
                $('#tourform-hotel')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-hotel").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-hotel").change();
                getCalendarDate();
            });
    });

    $('#tourform-hotel').on('change', function () {
        var val = $(this).val();
        $.ajax({
            url: '/tour/get-transfer-type/',
            data: { id: val },
            dataType: 'json',
        }
        )
            .done(function (data) {
                $('#tourform-transfer_type')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-transfer_type").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-transfer_type").change();
                getCalendarDate();
            });
    });

    $('#tourform-transfer_type').on('change', function () {
        getCalendarDate();
    });

    $('#tourform-number_of_nights, #tourform-number_of_nights--desc').on('change', function () {
        getCalendarDate();
    });

    $('#tourform-number_of_nights--wrapper input').on('change', function () {
        $('.tourFormNumberOfNights').val($(this).val());
    });

    $('#tourform-types_room, #tourform-types_room__desc input').on('change', function () {
        $('.tourFormTypeRoom').val($(this).val());

        getCalendarDate();
    });

    $('#tourform-from_city').on('change', function () {
        getCalendarDate();
    });

    $('#mob-tourform-from_city').on('change', function () {
        getMobCalendarDate();
    });

    function getCalendarDate() {
        $.ajax({
            url: '/tour/get-date-tours/',
            data: $('#tour').serialize(),
            dataType: 'json'
        }
        ).done(function (data) {
            if (window.location.pathname !== '/tour/index/') {
                $('#calendar-date').val('');
            }

            let result = JSON.stringify(data);

            console.log(result);

            if (!$('div').hasClass('form__input_block-mob')) {
                $('#list_date_tour_for_calendar_script').html('<script>var list_date_tour_for_calendar = ' + result + ';</script>');
            }
            if ($('.input-date__calendar').is(':visible')) {
                $('.input-date__calendar').trigger('click');
                $('.calendar-date').click();
            }
        });
    }

    function addEventClickToNeighborDate() {
        if (window.location.pathname === '/tour/index/') {
            getCalendarDate();

            // Используем делегирование событий на родительском элементе
            $(document).on('click', '.neighbor_date_tour .price__block', function () {
                setAttrUrlChange("TourForm%5Bstart_date%5D", $(this).data('start_date'))
            });
        }
    }

    // Вызываем функцию при загрузке страницы
    addEventClickToNeighborDate();

    function getMobCalendarDate() {
        if (window.innerWidth > 520) {
            return true;
        }

        $.ajax({
            url: '/tour/get-date-tours/',
            data: $('#sidebar-mobile-tour').serialize(),
            dataType: 'json'
        }
        ).done(function (data) {
            alert(1);
            let result = JSON.stringify(data);
            $('#list_date_tour_for_calendar_script').html('<script>var list_date_tour_for_calendar = ' + result + ';</script>');
            if ($('.input-date__calendar').is(':visible')) {
                $('.input-date__calendar').trigger('click');
                $('.calendar-date').click();
            }
        });
    }

function setAttrUrlChange(prmName, val) {
        var res = '';
        var d = location.href.split("#")[0].split("?");
        var base = d[0];
        var query = d[1];
        if (query) {
            var params = query.split("&");
            for (var i = 0; i < params.length; i++) {
                var keyval = params[i].split("=");
                if (keyval[0] != prmName) {
                    res += params[i] + '&';
                }
            }
        }
        res += prmName + '=' + val;
        let url = base + '?' + res;
        searchTOur(url);

        $('#calendar_btn, .tourFormStartDate, .preTourFormStartDate').val(val);
        $('#calendar_btn').val(val);

        return false;
    }
})();

(function () {
    function calcPerson(obj) {
        let value = '';

        if (obj.typeStr == '+') {
            value = Number($(obj.id).val()) + 1;
        } else if (obj.typeStr == '-') {
            value = Number($(obj.id).val()) - 1;
        } else if (obj.typeStr == 'setValue') {
            value = Number(obj.val);
        }

        if (value <= Number(obj.minValue)) {
            value = obj.minValue;
        } else {
            if (value < 1) {
                value = 1;
            } else if (value > 99) {
                value = 99;
            }
        }

        $(obj.id).val(value);
        $(obj.classCount).html(value);

        $(obj.idFieldCount).html(value);
        $(obj.idFieldCountMob).html(value);

        if ($('#children_field_count').html() > 0 || $('#baby_field_count').html() > 0) {
            $('#field-person-tourist-label').hide();
        } else {
            $('#field-person-tourist-label').show();
            $('#children_field_count_label').addClass('not-active');
            $('#baby_field_count_label').addClass('not-active');
        }

        if ($('#children_field_count').html() > 0) {
            $('#children_field_count_label').removeClass('not-active');
        } else {
            $('#children_field_count_label').addClass('not-active');
        }

        if ($('#baby_field_count').html() > 0) {
            $('#baby_field_count_label').removeClass('not-active');
        } else {
            $('#baby_field_count_label').addClass('not-active');
        }
    }

    $('.tourists__plus-adults').on('click', function () {
        calcPerson({
            typeStr: '+',
            id: '#tourform-number_of_adults',
            classCount: '.adults__count',
            idFieldCount: '#adults_field_count',
            idFieldCountMob: '#adults_field_count_mob'
        });
    });

    $('.tourists__minus-adults').on('click', function () {
        calcPerson({
            typeStr: '-',
            id: '#tourform-number_of_adults',
            classCount: '.adults__count',
            idFieldCount: '#adults_field_count',
            idFieldCountMob: '#adults_field_count_mob'
        });
    });

    $("#number_of_adults-container .adults__count").keypress(function (e) {
        if (isNaN(String.fromCharCode(e.which))) e.preventDefault();
    });

    $("#number_of_adults-container .adults__count").on('input', function () {
        calcPerson({
            typeStr: 'setValue',
            val: $(this).html(),
            id: '#tourform-number_of_adults',
            classCount: '.adults__count',
            idFieldCount: '#adults_field_count',
            idFieldCountMob: '#adults_field_count_mob'
        });
    });

    $('.tourists__plus-children').on('click', function () {
        calcPerson({
            typeStr: '+',
            id: '#tourform-number_of_children',
            classCount: '.children__count',
            idFieldCount: '#children_field_count',
            idFieldCountMob: '#children_field_count_mob',
            minValue: 0
        });
    });

    $('.tourists__minus-children').on('click', function () {
        calcPerson({
            typeStr: '-',
            id: '#tourform-number_of_children',
            classCount: '.children__count',
            idFieldCount: '#children_field_count',
            idFieldCountMob: '#children_field_count_mob',
            minValue: 0
        });
    });

    $("#number_of_children-container .children__count").keypress(function (e) {
        if (isNaN(String.fromCharCode(e.which))) e.preventDefault();
    });

    $("#number_of_children-container .children__count").on('input', function () {
        calcPerson({
            typeStr: 'setValue',
            val: $(this).html(),
            id: '#tourform-number_of_children',
            classCount: '.children__count',
            idFieldCount: '#children_field_count',
            idFieldCountMob: '#children_field_count_mob',
            minValue: 0
        });
    });

    $('.tourists__plus-baby').on('click', function () {
        calcPerson({
            typeStr: '+',
            id: '#tourform-number_of_baby',
            classCount: '.baby__count',
            idFieldCount: '#baby_field_count',
            idFieldCountMob: '#baby_field_count_mob',
            minValue: 0
        });
    });

    $('.tourists__minus-baby').on('click', function () {
        calcPerson({
            typeStr: '-',
            id: '#tourform-number_of_baby',
            classCount: '.baby__count',
            idFieldCount: '#baby_field_count',
            idFieldCountMob: '#baby_field_count_mob',
            minValue: 0
        });
    });


    $("#tourform-number_of_baby .baby__count").keypress(function (e) {
        if (isNaN(String.fromCharCode(e.which))) e.preventDefault();
    });

    $("#tourform-number_of_baby .baby__count").on('input', function () {
        calcPerson({
            typeStr: 'setValue',
            val: $(this).html(),
            id: '#tourform-number_of_baby',
            classCount: '.baby__count',
            idFieldCount: '#baby_field_count',
            idFieldCountMob: '#baby_field_count_mob',
            minValue: 0
        });
    });
})();

(function () {
    try {
        $('.partners__box').slick({
            slidesToShow: 7,
            slidesToScroll: 7,
            autoplay: true,
            autoplaySpeed: 7000,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5,
                        slidesToScroll: 5,
                    }
                },
                {
                    breakpoint: 760,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    }
                }
            ]
        });
    } catch (e) {

    }
})();

// Messsanger
$('.modal-open-btn').on('click', function () {
    let key = $(this).attr('data-key');
    if ($('.modal-window__' + key).hasClass('active')) {
        $('.modal-window__' + key).removeClass('active');
        $('.' + key + '__btn-close').removeClass('active');
        $('.' + key + '__btn-open').addClass('active');
    } else {
        initUserChatMessage();
        $('.modal-window__' + key).addClass('active');
        $('.' + key + '__btn-close').addClass('active');
        $('.' + key + '__btn-open').removeClass('active');
    }
});

$(document).mouseup(function (e) {
    let divChat = $('.popup-window__messenger');
    if (divChat.has(e.target).length === 0
        && !$(e.target).hasClass('modal-open-btn')
        && !$(e.target).hasClass('messenger__btn-open')
        && !$(e.target).hasClass('messenger__btn-close')
        && $('.modal-window__messenger').hasClass('active')
    ) {
        $('.modal-open-btn').click();
    }

    let divReview = $('.modal-window__popup');
    if (divReview.has(e.target).length === 0 && $('.modal-window__reviews').hasClass('active')) {
        $('.modal-window__close').click();
    }

    let popupSuccess = $('#alert-wrapper .successPopup');
    if (popupSuccess.has(e.target).length === 0 && $('.popupBack').hasClass('active')) {
        $('#alert-wrapper .popup__close').click();
    }

    let headerCurrencies = $('.header__currencies_items');
    if (headerCurrencies.has(e.target).length === 0 && $('.header__currencies_items:visible').length) {
        $('.header__currencies_items .close').click();
    }

    let headerProfile = $('.header__profile');
    if (headerProfile.has(e.target).length === 0 && $('.profile__items:visible').length) {
        $('.profile__items .close').click();
    }

    let nearestBack = $('.nearest__back');
    if (nearestBack.has(e.target).length === 0 && $('.nearest__back:visible').length) {
        $('.nearest__back .close').click();
    }

    let modalPartnerRegister = $('.modal-partner-register');
    if (modalPartnerRegister.has(e.target).length === 0 && $('.modal-partner-register:visible').length) {
        $('.modal-partner-register .close').click();
    }

    let modalPartnerRegisterSuccess = $('.modal-partner-register-success');
    if (modalPartnerRegisterSuccess.has(e.target).length === 0 && $('.modal-partner-register-success:visible').length) {
        $('.modal-partner-register-success .close').click();
    }

    // let popupFormRegistry = $('.popup-form-registry');
    // if ( popupFormRegistry.has(e.target).length === 0 && $('.popup-form-registry').hasClass('active')) {
    //    $('.popup-form-registry .popup__close').click();
    // }
    //
    // let popupFormLogin = $('.popup-form-login');
    // if ( popupFormLogin.has(e.target).length === 0 && $('.popup-form-login').hasClass('active')) {
    //    $('.popup-form-login .popup__close').click();
    // }
    //
    // let popupFormRecoverPassword = $('.popup-form-recover-password');
    // if ( popupFormRecoverPassword.has(e.target).length === 0 && $('.popup-form-recover-password').hasClass('active')) {
    //    $('.popup-form-recover-password .popup__close').click();
    // }
});

$('.modal-window__messenger-btn').on('click', function () {
    $(this).find('.sk-chase').show();
    let department_id = $(this).data('department_id');
    uploadChat(department_id, true);
});

function uploadChat(department_id, setStatusActive = false) {
    $.ajax({
        url: '/messenger/index/',
        data: {
            department_id: department_id,
            setStatusActive: setStatusActive
        },
        method: 'post'
    }).done(function (response) {
        $('.modal-window__messenger-btn-send').attr('data-department_id', department_id);

        $('.modal-window__messenger-message-wrapper').html('');

        let is_guest = $('.modal-window__messenger-message-wrapper').data('is_guest');

        $(response.chatMessages).each(function (index, value) {
            let has_manager = '';

            if (is_guest) {
                if (value.is_guest == 1) {
                    has_manager = 'has_manager';
                }
            } else {
                if (value.creator_id === response.manager_id) {
                    has_manager = 'has_manager';
                }
            }

            $('.modal-window__messenger-message-wrapper').append(`
              <div class="modal-window__messenger-message ${has_manager}">${value.message}</div>
            `);
        });

        if (response.status == 2) {
            $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons').addClass('active');
            $('.modal-window__messenger-btn-send').attr('data-department_id', '');
        } else {
            $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons, .modal-window__messenger-btn').removeClass('active');
        }

        $('.modal-window__messenger-btn').find('.sk-chase').hide();

        scrollDownChat();
    });
}

function updateSearchFilterPlacementLabel() {
    try {
        let currentUrl = new URL(window.location.href);
        let rawValues = currentUrl.searchParams.getAll('TourForm[types_room]');
        if (!rawValues || !rawValues.length) {
            rawValues = [currentUrl.searchParams.get('TourForm[types_room]') || ''];
        }

        let parts = [];
        rawValues.forEach(function (v) {
            if (!v) return;
            v.split(',').forEach(function (p) {
                p = String(p).trim();
                if (p) parts.push(p);
            });
        });

        let unique = [];
        parts.forEach(function (p) {
            if (unique.indexOf(p) === -1) unique.push(p);
        });

        if (unique.indexOf('0') !== -1) {
            $('.search-filter .selected-filter-label[data-type="placement"]').text('Все размещения');
            return;
        }

        if (unique.length) {
            $('.search-filter .selected-filter-label[data-type="placement"]').text(unique.join(', '));
            return;
        }
    } catch (e) {}

    $('.search-filter .selected-filter-label[data-type="placement"]').text($('#tourform-types_room__desc input:checked').closest('.radio').find('.badge').text());
}

function initUserChatMessage() {
    let department_id = $('.modal-window__messenger-btn-send').attr('data-department_id');

    $.ajax({
        url: '/messenger/init-user-message/',
        data: {
            department_id: department_id,
            setStatusActive: true
        },
        method: 'post'
    });
}

function scrollDownChat() {
    let div = $(".modal-window__messenger-message-wrapper");
    div.scrollTop(div.prop('scrollHeight'));
}

function loadCountNewAdminChatMessage() {
    $.ajax({
        url: '/messenger/get-new-admin-message/',
        method: 'post'
    }).done(function (resp) {
        if (Number(resp.count) > 0) {
            $('.chat-count-new-message').html(`<span>${resp.count}</span>`);
        } else {
            $('.chat-count-new-message').html('');
        }
    });
}

setInterval(function () {
    loadCountNewAdminChatMessage();

    let department_id = $('.modal-window__messenger-btn-send').attr('data-department_id');

    if ($.trim(department_id) === '') {
        return false;
    }

    uploadChat(department_id);
}, 5000);

$('.modal-window__messenger-field').on('click', function () {
    setPlaceholder('modal-window__messenger-field', 'click');
});

$('.modal-window__messenger-field').keypress(function (event) {
    var keycode = (event.keyCode ? event.keyCode : event.which);
    if (keycode == '13' && !event.shiftKey) {
        $('.modal-window__messenger-btn-send').click();
    }
    event.stopPropagation();
});

$('.modal-window__messenger-field').on('blur', function () {
    setPlaceholder('modal-window__messenger-field', 'clear');
});

function setPlaceholder(className, eventName) {
    let message = $('.' + className).text();
    let placeholder = $('.' + className).data('placeholder');

    if (message === placeholder && eventName === 'click') {
        $('.' + className).text('');
    }

    if (message === '' && eventName === 'clear') {
        $('.' + className).text(placeholder);
    }
}

$('.modal-window__messenger-btn-send').on('click', function () {
    let department_id = $('.modal-window__messenger-btn-send').attr('data-department_id');
    let message = $('.modal-window__messenger-field').text();

    $.ajax({
        url: '/messenger/send-message/',
        data: {
            department_id: department_id,
            message: message
        },
        method: 'post'
    }).done(function () {
        $('.modal-window__messenger-field').text('');
        setPlaceholder('modal-window__messenger-field', 'clear');

        $('.modal-window__messenger-message-wrapper').append(`
            <div class="modal-window__messenger-message">${message}</div>
        `);

        scrollDownChat();
    });
});

$('.modal-window__messenger-header-show-menu').on('click', function () {
    $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons').addClass('active');
    $('.modal-window__messenger-btn-send').attr('data-department_id', '');
});

$('.reviews-btn').on('click', function () {
    let key = $(this).attr('data-key');
    $('.modal-window__' + key).addClass('active');
});

$('.modal-window__close').on('click', function () {
    let key = $(this).attr('data-key');
    $('.modal-window__' + key).removeClass('active');
});

$('#form-create-chat-guest').on('submit', function (e) {
    e.preventDefault();

    let $yiiform = $(this);

    $.ajax({
        type: 'post',
        url: $yiiform.attr('action'),
        data: $yiiform.serializeArray()
    }).done(function (data) {
        if (data.success) {
            $('.modal-window__auth-form').removeClass('active');
            $('.modal-window__messenger-buttons').addClass('active');
        }
    });

    return false;
});

$('.popup__close').on('click', function () {
    $(this).closest('.popupBack').removeClass('active');
    $('body').css('overflow', 'auto');
});


$('.popupPage .popup__close').on('click', function () {
    $(this).closest('.popupPage').removeClass('active');
    $('body').css('overflow', 'auto');
});

$('.btn-open-popup-login').on('click', function () {
    console.log('click');
    closePopups(this);
    $('.popup-form-login').addClass('active');
    return false;
})

$('.profile-menu__btn.btn-open-popup-login').on('click', function () {
    closePopups(this);
    $('.popup-form-login').addClass('active');
    $('.modal-window__close').click();
    return false;
})

$('.btn-open-popup-registry').on('click', function () {
    closePopups(this);
    $('.popup-form-registry').addClass('active');
    return false;
})

$('.btn-open-popup-recover-password').on('click', function () {
    closePopups(this);
    $('.popup-form-recover-password').addClass('active');
    return false;
})

$('.btn-offerta').on('click', function () {
    $('.popup-page-offerta').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-rules-using-site').on('click', function () {
    $('.popup-page-rules-using-site').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-privacy-polucy').on('click', function () {
    $('.popup-page-privacy-polucy').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-airline-fare').on('click', function () {
    $('.popup-page-airline-fare').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-ticket-registration').on('click', function () {
    $('.popup-page-ticket-registration').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-partnership-agreement').on('click', function () {
    $('.popup-page-partnership-agreement').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.btn-card-payment-procedure').on('click', function () {
    $('.popup-page-card-payment-procedure').addClass('active');
    $('body').css('overflow', 'hidden');
    return false;
})

$('.menu-btn-about-us-popup').on('click', function () {
    $('.about-us-popup').addClass('active');
    return false;
})

$('.menu-btn-contacts-popup').on('click', function (e) {
    e.preventDefault();
    $('.contacts-popup').addClass('active');
    return false;
})

$('.footer__qr-button').on('click', function (e) {
    e.preventDefault();
    $('.qr-popup').addClass('active');
    return false;
})

$('.button-qr').on('click', function (e) {
    e.preventDefault();
    $('.qr-popup').addClass('active');
    return false;
})

$('.menu-btn-info-visa-popup').on('click', function () {
    $('.info-visa-popup').addClass('active');
    return false;
})

function closePopups(obj) {
    $(obj).closest('.popupBack').removeClass('active');
    $('.header__box .close').click();
}

// Tabs (registration)
if (document.querySelector('.chose__navigate')) {
    const btn = document.querySelector('.popup__form_chose .form_toggle .form_toggle-item #fid-1'),
        btn2 = document.querySelector('.popup__form_chose .form_toggle .form_toggle-item #fid-2'),
        block = document.querySelector('.chose__block_user'),
        block2 = document.querySelector('.chose__block_agent');

    btn.addEventListener('click', (e) => {
        block.style.display = 'block';
        block2.style.display = 'none';
        document.querySelector('body').style.overflow = 'hidden';
    });

    btn2.addEventListener('click', (e) => {
        block.style.display = 'none';
        block2.style.display = 'block';
        document.querySelector('body').style.overflow = 'hidden';
    });
}

function sortTours() {
    function getTourPrice($tourEl) {
        var priceElement = $tourEl.find('.search__price-sale');
        if (!priceElement.length) {
            priceElement = $tourEl.find('.rebrand-search__price .price');
        }
        if (!priceElement.length) {
            priceElement = $tourEl.find('.price');
        }
        if (!priceElement.length) {
            priceElement = $tourEl.find('.price-sale');
        }

        var priceText = priceElement.first().text() || '';
        var digits = priceText.replace(/[\D]+/g, '');
        if (!digits) {
            return Number.MAX_SAFE_INTEGER;
        }

        var price = Number(digits);
        return Number.isFinite(price) ? price : Number.MAX_SAFE_INTEGER;
    }

    var allPriceItems = 1;
    var orderMoreToursButton = $('.search__item-more-tours-button');
    let paginationBlock = $('.tour-search-pagination');
    $('.search__item__another_day').each(function () {
        var price = getTourPrice($(this));

        $(this).css('order', price);
        allPriceItems += price;
    });
    $('.search__item__today').each(function () {
        var price = getTourPrice($(this));

        $(this).css('order', price);
        allPriceItems += price;
    });
    if (paginationBlock.length) {
        paginationBlock.css('order', allPriceItems);
    }
    if (orderMoreToursButton.length) {
        orderMoreToursButton.css('order', allPriceItems);
    }
}


function resetToursOrder() {
    let tours = document.querySelectorAll('.search__item');
    let paginationBlock = document.querySelector('.tour-search-pagination');

    tours.forEach((tour) => {
        tour.style.order = 0;
    });

    if (paginationBlock) {
        paginationBlock.style.order = 1;
    }
}

function setTourSortParams(sortValue) {
    let url = new URL(window.location.href);
    url.searchParams.set('search_tour_sort', sortValue);

    if (sortValue === 'low_price') {
        url.searchParams.set('is_sort_price', 'true');
    } else {
        url.searchParams.delete('is_sort_price');
    }

    history.replaceState({ path: url.toString() }, '', url.toString());
}

function applyTourSortFromUrl() {
    let url = new URL(window.location.href);
    let sortValue = url.searchParams.get('search_tour_sort');
    let isSortPrice = url.searchParams.get('is_sort_price');

    if (!sortValue && isSortPrice) {
        sortValue = 'low_price';
    }

    if (sortValue === 'low_price') {
        $('form#sidebar-tour .search_tour_sort.low_price :input').prop('checked', true);
        sortTours();
    } else {
        $('form#sidebar-tour .search_tour_sort.popular :input').prop('checked', true);
        resetToursOrder();
    }
}

applyTourSortFromUrl();

function searchTOur(url, nameInput) {
    $('#openPopupCallButton').hide();

    $('#search-tour-list').html($('.search-tour-list--skeleton-views').html())
    function startLoadingAnimation() {
        $('#loadingBar').css({ width: 0 });

        $('#loadingBar').animate({ width: '100%' }, {
            duration: 1000,
            complete: function () {
                $(this).css({ width: 0 });
                startLoadingAnimation();
            }
        });
    }

    function completeLoadingAnimation() {
        $('#loadingBar').stop().animate({ width: '100%', opacity: 0 }, 'linear', function () {
            $('.skeleton-loader').hide();
            $('#loadingBar').hide();
            $('.search-tour-h1--looking').hide();
            $('.search-tour-h1--result').show();
            $(this).css({ width: 0, opacity: 1 });
            $('#openPopupCallButton').show();
        });
    }

    $.ajax({
        url: url,
        method: 'GET',
        dataType: 'json',
        beforeSend: function () {
            startLoadingAnimation();
            $('.skeleton-loader').show();
            $('#loadingBar').show();
            $('.search-tour-h1--looking').show();
            $('.search-tour-h1--result').hide();
            $('.body-substrate').removeClass('active');
        },
        success: function (data) {
            $('#search-tour-list').html(data.view);
            $('.wrapper-graphics').html(data.graphics);
            $('.wrapper-sidebar').html(data.placement);
            $('.neighbor_date_tour .date-second__wrapper').html(data.neighborDate);
            completeLoadingAnimation();
            $('.skeleton-loader').hide();
            $('#loadingBar').hide();
            $('.search-tour-h1--looking').hide();
            $('.search-tour-h1--result').show();
            $('.body-substrate').removeClass('active');
            calculatorInstallmentTour();

            if (nameInput != 'TourForm[guide][]') {
                setFilterGuides();
            }

            initSliderAndLightbox();
            $('.search-filter').attr('style', function (i, s) { return (s || '') + 'display: flex !important;'; });
            $('.search-filter .selected-filter-label[data-type="visa"]').text($('#tourform-visa input:checked').closest('.radio').find('.badge').text());
            $('.search-filter .selected-filter-label[data-type="food"]').text($('#tourform-food input:checked').closest('.radio').find('.badge').text());

            var newUrl = window.location.protocol + "//" + window.location.host + url;
            history.pushState({ path: newUrl }, '', newUrl);
            updateSearchFilterPlacementLabel();

            applyTourSortFromUrl();
        },
        error: function (xhr, status, error) {
            console.error("Error: " + status + ", " + error);
        }
    });

    //$('.pre_loader_search_tour').css('display', 'flex');
    $('.neighbor_date_tour .pre_loader_search_tour').css('display', 'block');
}

function setFilterGuides() {
    $('[class^="radio filter_guide_item_"]').hide();
    $('[class^="radio filter_guide_item_"] input[type="checkbox"]').prop('checked', false);
    $('.search__item [data-guide_id]').each(function () {
        var guideId = $(this).data('guide_id');
        $('.filter_guide_item_' + guideId).show();
    });
}
setFilterGuides();

$(document).on('click', 'form#sidebar-tour #btn-filter-sidebar-search-tours', function (e) {
    e.preventDefault();

    let opacityItem = $('.body-substrate');

    $('.tourFormVia').val($('#tourform-visa input:checked').val());
    $('.tourFormFood').val($('#tourform-food input:checked').val());
    $('.tourFormTypeRoom').val($('#tourform-types_room__desc input:checked').val());
    console.log('Устанавливаем фильтр поиска для календаря');

    $('#tour_from_btn').click();

    $('.block__filter-body.block__filter-container').hide();
    $('.body-substrate').removeClass('active');
    $('.functionBox .search .search__union .search__sitebar .sitebar__block:last-child').removeClass('visible');
    opacityItem.removeClass('active');

    // Show search-filter block and update labels
    $('.search-filter').attr('style', function (i, s) { return (s || '') + 'display: flex !important;'; });
    $('.search-filter .selected-filter-label[data-type="visa"]').text($('#tourform-visa input:checked').closest('.radio').find('.badge').text());
    $('.search-filter .selected-filter-label[data-type="food"]').text($('#tourform-food input:checked').closest('.radio').find('.badge').text());
    updateSearchFilterPlacementLabel();
});

$(document).on('click', '.sitebar__block-filter-btn, .change-parameters', function (e) {
    $('.search-filter').attr('style', function (i, s) { return (s || '').replace(/display\s*:\s*[^;]+;?/g, '') + 'display: none !important;'; });
    if ($(this).hasClass('change-parameters')) {
        $('.sitebar__block-filter-btn').first().click();
    }
});

$('#search-tour-list').on('click', '.search__item-more-tours-button button', function () {
    let url = $(this).attr('data-href');
    searchTOur(url);
});

$(document).on('change', 'form#sidebar-tour .search_tour_sort.low_price :input', function () {
    let opacityItem = $('.body-substrate');

    setTourSortParams('low_price');
    sortTours();

    $('.functionBox .search .search__union .search__sitebar .sitebar__block:last-child').removeClass('visible');
    opacityItem.removeClass('active');
    $('.search-filter').attr('style', function (i, s) { return (s || '') + 'display: flex !important;'; });
});
$(document).on('change', 'form#sidebar-tour .search_tour_sort.popular :input', function () {
    let opacityItem = $('.body-substrate');
    setTourSortParams('popular');
    resetToursOrder();

    $('.functionBox .search .search__union .search__sitebar .sitebar__block:last-child').removeClass('visible');
    opacityItem.removeClass('active');
    $('.search-filter').attr('style', function (i, s) { return (s || '') + 'display: flex !important;'; });
});

$("form#tour .form__button").click(function () {
    var dataString = $("form#sidebar-tour, form#tour").serialize();
    window.location = $('form#tour').attr('action') + '?' + dataString;
});

//hover with installment button
$('#search-tour-list').on('mouseenter', '.installment-body .installment-plan', function () {
    var searchFullinfo = $(this).parent().find('.search__fullinfo');
    searchFullinfo.addClass('active');

    $(this).parent().mouseleave(function (e) {
        var rect = searchFullinfo[0].getBoundingClientRect();
        if (
            e.clientX < rect.left ||
            e.clientX > rect.right ||
            e.clientY < rect.top ||
            e.clientY > rect.bottom
        ) {
            searchFullinfo.removeClass('active');
        }
    });
});

$('.installment-body .search__fullinfo').mouseleave(function (e) {
    if (!$(this).is(e.relatedTarget) && !$(this).find(e.relatedTarget).length) {
        $(this).removeClass('active');
    }
});


// Filters
if (document.querySelector('.functionBox__search')) {
    const btn = document.querySelector('.functionBox .functionBox__search .search__block'),
        block = document.querySelector('.functionBox .functionBox__search .search__box'),
        close = document.querySelector('.functionBox .functionBox__search .search__box .search__close');

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        block.style.display = 'block';
        document.querySelector('html').style.overflow = 'hidden';
        document.querySelector('body').style.overflow = 'hidden';
    });

    close.addEventListener('click', (e) => {
        e.preventDefault();
        block.style.display = 'none';
        document.querySelector('html').style.overflow = 'auto';
        document.querySelector('body').style.overflow = 'auto';
    });
}


// Tabs
if (document.querySelector('.working-overview-swiper')) {

    const btnLeft = document.querySelector('.swiper .swiper-button-prev'),
        btnRight = document.querySelector('.swiper .swiper-button-next'),
        allCarts = document.querySelectorAll('.swiper .swiper-wrapper .swiper-slide'),
        allItem = document.querySelectorAll('.working-overview-swiper .working-overview-swiper__tabs-scroll button');

    let count = 0;

    if (count === 0) {
        allCarts[0].style.display = 'block';
    }

    btnLeft.classList.add('swiper-button-disabled');
    allItem[0].classList.add('active');

    btnLeft.addEventListener('click', (e) => {
        e.preventDefault();

        count--;
        console.log(count);

        for (let index = 0; index < allCarts.length; index++) {
            const cart = allCarts[index];

            cart.style.display = 'none';

            allItem.forEach((item) => {
                item.classList.remove('active');
            });

            if (count === 0) {
                allCarts[0].style.display = 'block';
                btnLeft.classList.add('swiper-button-disabled');
                btnRight.classList.remove('swiper-button-disabled');
            }

            allCarts[count].style.display = 'block';
            allItem[count].classList.add('active');

            if (count === 3) {
                btnRight.classList.remove('swiper-button-disabled');
            }

            if (count === 4) {
                allCarts[4].style.display = 'block';
                btnRight.classList.remove('swiper-button-disabled');
            }
        }
    });

    btnRight.addEventListener('click', (e) => {
        e.preventDefault();

        count++;
        console.log(count);
        for (let index = 0; index < allCarts.length; index++) {
            const cart = allCarts[index];

            cart.style.display = 'none';

            allItem.forEach((item) => {
                item.classList.remove('active');
            });

            allCarts[count].style.display = 'block';
            allItem[count].classList.add('active');

            if (count === 1) {
                btnLeft.classList.remove('swiper-button-disabled');
            }

            if (count === 4) {
                allCarts[4].style.display = 'block';
                btnRight.classList.add('swiper-button-disabled');
            }
        }
    });

    for (let index = 0; index < allItem.length; index++) {
        const item = allItem[index];

        item.addEventListener('click', (e) => {
            e.preventDefault();

            allItem.forEach((item) => {
                item.classList.remove('active');
            });

            allCarts.forEach((cart, i) => {
                cart.style.display = 'none';

                if (index === i) {
                    item.classList.add('active');
                    cart.style.display = 'block';


                    if (index + 1 === 1) {
                        allItem[0].classList.add('active');
                        count = 0;
                        btnLeft.classList.add('swiper-button-disabled');
                        btnRight.classList.remove('swiper-button-disabled');
                    }

                    if (index + 1 === 2) {
                        allItem[1].classList.add('active');
                        count = 1;
                        btnLeft.classList.remove('swiper-button-disabled');
                        btnRight.classList.remove('swiper-button-disabled');
                    }

                    if (index + 1 === 3) {
                        allItem[2].classList.add('active');
                        count = 2;
                        btnRight.classList.remove('swiper-button-disabled');
                        btnLeft.classList.remove('swiper-button-disabled');
                    }

                    if (index + 1 === 4) {
                        allItem[3].classList.add('active');
                        count = 3;
                        btnRight.classList.remove('swiper-button-disabled');
                        btnLeft.classList.remove('swiper-button-disabled');
                    }

                    if (index + 1 === 5) {
                        allItem[4].classList.add('active');
                        count = 4;
                        btnRight.classList.add('swiper-button-disabled');
                        btnLeft.classList.remove('swiper-button-disabled');
                    }
                }
            });
        });
    }
}

$('#faq').on('click', '.faq-section .card', function () {
    $('.faq-section .card-body').hide();
    $(this).find('.card-body').show(500);
});

// gallery
$('.photo__navigate img').on('click', function () {
    $('.photo__mainPhoto img').attr('src', $(this).attr('src'));
});

// File input
$('.visa-form .basket-input-file').on('change', function (e) {
    if ($(this).closest('.form-group').hasClass('has-error')) {
        $(this).closest('.form-group').find('.error__file-input').hide();
        $(this).closest('.form-group').find('.success__file-input').text(translations['Файл загружен']).show();
    } else {
        $(this).closest('.form-group').find('.error__file-input').show();
        $(this).closest('.form-group').find('.success__file-input').text('').hide();
    }
});

// File input
// $('.basket-input-file').on('input', function (e) {
//     let filename = e.target.files[0].name;
//     $(this).siblings('.add-text').html(filename);
// });

$('.main__basket-body .basket-form .tour-form input[type="file"]').on('input', function () {
    uploadTouristFile(this);
});

function uploadTouristFile(input) {
    let $input = $(input);
    let $formGroup = $input.closest('.form-group');

    $input.css('pointer-events', 'none');
    $formGroup.find('.error__file-input').hide();
    $formGroup.find('.success__file-input').show();
    $formGroup.find('.success__file-input').html(
        'Идет обработка ' +
        '<img src="https://info.umrahconnect.online/img/icons/spinner.gif" alt="загрузка" style="height: 20px; margin-top: -4px">'
    );

    $('.btn[type=submit]').prop('disabled', true);

    let file = input.files[0];
    if (!file) {
        $formGroup.removeClass('has-success').addClass('has-error');
        $formGroup.find('.error__file-input .invalid-feedback').text(translations['Файл не загружен']);
        $formGroup.find('.error__file-input').show();
        $formGroup.find('.success__file-input').text('').hide();
        $('.btn[type=submit]').prop('disabled', true);
        console.log('BUTTON_DISABLED', '1');
        return;
    }

    let formData = new FormData();
    formData.append('file', file);

    (function ($) {
        $.ajax({
            url: '/basket/upload-tourist-file/',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                let $input2 = $(input);
                let $formGroup2 = $input2.closest('.form-group');
                $input2.css('pointer-events', 'auto');

                if (response['success'] == true) {
                    $formGroup2.removeClass('has-error').addClass('has-success');
                    $formGroup2.find('.error__file-input .invalid-feedback').text('');
                    $formGroup2.find('.error__file-input').hide();
                    $formGroup2.find('.success__file-input').text('Файл загружен').show();

                    $('.btn[type=submit]').prop('disabled', false);
                } else {
                    $formGroup2.removeClass('has-success').addClass('has-error');
                    $formGroup2.find('.success__file-input .invalid-feedback').text('');
                    $formGroup2.find('.success__file-input').hide();
                    $formGroup2.find('.error__file-input .invalid-feedback').text('Прикрепите документ');
                    $formGroup2.find('.error__file-input').show();
                    $('.btn[type=submit]').prop('disabled', true);

                    $formGroup2.find('input').val('');
                    console.log('BUTTON_DISABLED', '1');

                    recommendation();
                }
            },
            error: function (xhr) {
                let $input3 = $(input);
                let $formGroup3 = $input3.closest('.form-group');
                $input3.css('pointer-events', 'auto');

                $formGroup3.removeClass('has-success').addClass('has-error');
                $formGroup3.find('.error__file-input .invalid-feedback').text('Прикрепите документ');
                $formGroup3.find('.error__file-input').show();
                $formGroup3.find('.success__file-input').text('').hide();
                $('.btn[type=submit]').prop('disabled', true);
                $formGroup3.find('input').val('');
                console.log('BUTTON_DISABLED', '1');

                recommendation();
            }
        });
    })(jQuery);
}

$('.main__basket-body .basket-form').on('submit', function () {
    let hasError = false;

    $('.btn[type=submit]').prop('disabled', true);

    $('.main__basket-body .basket-form input[type="file"]').each(function (index, value) {
        var nameAttribute = $(this).attr('name');

        if (nameAttribute && (nameAttribute.endsWith('[tour_program]') || nameAttribute.endsWith('[scan_photo]'))) {
            return;
        }

        if ($(this).closest('.basket__form-right').find('.form-check-input').is(':checked')) {
            $(this).closest('.form-group').removeClass('has-error').addClass('has-success');
        } else {
            console.log($(this).val(), 'ssss');
            if ($(this).val() == '') {
                hasError = true;
                $(this).closest('.form-group').addClass('has-error').addClass('required');
                $(this).closest('.form-group').find('.error__file-input .invalid-feedback').text(translations['Файл не загружен']);
                $(this).closest('.form-group').find('.error__file-input').show();
                $(this).closest('.form-group').find('.success__file-input').text('').hide();
            } else {
                $(this).closest('.form-group').removeClass('has-error').addClass('has-success');
                $(this).closest('.form-group').find('.error__file-input .invalid-feedback').text('');
                $(this).closest('.form-group').find('.error__file-input').hide();
                $(this).closest('.form-group').find('.success__file-input').text(translations['Файл загружен']).show();
            }
        }
    });

    $('.main__basket-body .basket-form input.basket__passport-validity-period').each(function (index, value) {
        let selectedDate = $(this).val();
        let selectedDateParts = selectedDate.split('.');
        let selectedFormattedDate = new Date(selectedDateParts[2], selectedDateParts[1] - 1, selectedDateParts[0]);
        let reformattedDateTourParts = $('.order__date-tour')
            .text()
            .split('-')[1]
            .trim()
            .split(' ')[0]
            .split('.');
        let sixMonthsFromNow = new Date(reformattedDateTourParts[2], reformattedDateTourParts[1] - 1, reformattedDateTourParts[0]);
        sixMonthsFromNow.setMonth(sixMonthsFromNow.getMonth() + 6);

        if (selectedFormattedDate <= sixMonthsFromNow) {
            hasError = true;
            $(this).closest('.form-group').removeClass('has-success').addClass('required').addClass('has-error');
            $(this).closest('.form-group').find('.invalid-feedback').text(translations['Срок окончания паспорта должен быть не меньше 6 месяцев']);
        } else {
            $(this).closest('.form-group').removeClass('has-error').addClass('has-success');
            $(this).closest('.form-group').find('.invalid-feedback').text('');
        }
    });

    $('.main__basket-body .basket-form .form__block-person-select .form-group select').each(function (index, value) {
        let selectedPerson = $(this).val();

        if (selectedPerson == 'CHD') {
            let birthdayCHD = $(this).closest('.basket__form-left').find('.form__block-birthday-input input').val();
            let parts = birthdayCHD.split('.');
            let day = parseInt(parts[0]);
            let month = parseInt(parts[1]) - 1;
            let year = parseInt(parts[2]);

            let birthdayDate = new Date(year, month, day);
            let today = new Date();

            let ageDiff = today.getFullYear() - birthdayDate.getFullYear();
            let birthdayThisYear = new Date(today.getFullYear(), birthdayDate.getMonth(), birthdayDate.getDate());
            if (birthdayThisYear > today) {
                ageDiff--;
            }

            if (ageDiff >= 2 && ageDiff <= 12) {
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-error').addClass('has-success');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('');
            } else {
                hasError = true;
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-success').addClass('required').addClass('has-error');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('Введите правильную дату рождения');
            }
        } else if (selectedPerson == 'INF') {
            let birthdayINF = $(this).closest('.basket__form-left').find('.form__block-birthday-input input').val();
            let parts = birthdayINF.split('.');
            let day = parseInt(parts[0]);
            let month = parseInt(parts[1]) - 1;
            let year = parseInt(parts[2]);

            let birthdayDate = new Date(year, month, day);
            let today = new Date();

            let ageDiff = today.getFullYear() - birthdayDate.getFullYear();
            let birthdayThisYear = new Date(today.getFullYear(), birthdayDate.getMonth(), birthdayDate.getDate());
            if (birthdayThisYear > today) {
                ageDiff--;
            }

            if (ageDiff >= 0 && ageDiff <= 1) {
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-error').addClass('has-success');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('');
            } else {
                hasError = true;
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-success').addClass('required').addClass('has-error');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('Введите правильную дату рождения');
            }
        } else {
            let birthdayADL = $(this).closest('.basket__form-left').find('.form__block-birthday-input input').val();
            let parts = birthdayADL.split('.');
            let day = parseInt(parts[0]);
            let month = parseInt(parts[1]) - 1;
            let year = parseInt(parts[2]);

            let birthdayDate = new Date(year, month, day);
            let today = new Date();

            let ageDiff = today.getFullYear() - birthdayDate.getFullYear();
            let birthdayThisYear = new Date(today.getFullYear(), birthdayDate.getMonth(), birthdayDate.getDate());
            if (birthdayThisYear > today) {
                ageDiff--;
            }

            if (ageDiff >= 12) {
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-error').addClass('has-success');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('');
            } else {
                hasError = true;
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group').removeClass('has-success').addClass('required').addClass('has-error');
                $(this).closest('.basket__form-left').find('.form__block-birthday-input .form-group .invalid-feedback').text('Введите правильную дату рождения');
            }
        }
    });

    let blockCheckboxs = $('.main__basket-body .basket-form .form__block-gender-checkboxs');
    $('.main__basket-body .basket-form .form__block-gender-checkboxs').each(function (index, value, event) {
        let uncheckedItems = 0;

        $(this).find('.gender__custom-checkbox').each(function (index) {
            if (!$(this).prop('checked')) {
                uncheckedItems++;
            }
        });

        if (uncheckedItems > 1) {
            hasError = true;
            $(this).find('.gender-checkbox__error').text(translations['Это обязательно к заполнению']);
        } else {
            $(this).find('.gender-checkbox__error').text('');
        }
    });

    if (
        $('input[name="Order[prepayment_percentage]"]').length > 0
        && $('input[name="Order[prepayment_percentage]"]:checked').val() === undefined
    ) {
        $('.price__error').removeClass('d-none')
        hasError = true;
    } else {
        $('.price__error').addClass('d-none')
    }

    if (hasError || $('.form-group.has-error').length > 0) {
        let tourForm = $('.basket-form .main__basket-form-body').offset().top;
        $('html').animate({ scrollTop: tourForm }, 'slow');
    }

    return !hasError;
});

$('.basket-form input').on('change', function () {
    $('.btn[type=submit]').prop('disabled', false);
    console.log('BUTTON_DISABLED_INPUT', 'change');
});

$('.basket-form select').on('change', function () {
    $('.btn[type=submit]').prop('disabled', false);
    console.log('BUTTON_DISABLED_INPUT_2', 'change');
});

$('.basket-form .date-input, .tabs-price .price__block').on('click', function () {
    $('.btn[type=submit]').prop('disabled', false);
    console.log('BUTTON_DISABLED_INPUT_3', 'change');
});

//Чекбокс "Использовать почту на всех контактов"
$(document).ready(function () {
    $('#mail-all_contacts-0').change(function () {
        $('.btn[type=submit]').prop('disabled', false);

        let numberOfBlocks = $('.other__tourist').length;
        $('#ordertourist-0-tourist_count').val($(this).is(':checked') ? numberOfBlocks : 0);

        let valueEmail = $(this).closest('.basket__form-left').find('.form__block-email-input input').val();
        let valuePhone = $(this).closest('.basket__form-left').find('.form__block-phone-input input').val();

        if ($(this).is(':checked')) {
            $('.main__basket-form-tourists').each(function (index) {
                $(this).find('.other__tourist .form__block-email-input input').val(valueEmail);
                $(this).find('.other__tourist .form__block-phone-input input').val(valuePhone);
            });
        } else {
            $('.main__basket-form-tourists').each(function (index) {
                $(this).find('.other__tourist .form__block-email-input input').val('');
                $(this).find('.other__tourist .form__block-phone-input input').val('');
            });
        }
    });
});

//Чекбокс "Паспорт еще не выдан"
$(document).ready(function () {
    $('.form-check-input').change(function () {
        if ($(this).is(':checked')) {
            let blockRightSide = $(this).closest('.basket__form-right');
            let allBlocksRightSide = blockRightSide.find('.basket__form-tourist');
            allBlocksRightSide.each(function (index, i) {
                if (index !== 0) {
                    //Ставим opacity на блок с нужными инпутами
                    $(this).addClass('opacity');

                    //Скрываем оригинальный селект с типом документа и показываем фейковый
                    $(this).find('.form__block-type-document-select .form-group').hide();
                    $(this).find('.form__block-type-document-select .hidden__type-document').show();

                    //Наполняем оригинальный селект с типом документа инфой
                    let selectType = $(this).find('.form__block-type-document-select .form-group select');
                    let selectedTypeOptionValue = selectType.val();
                    if (selectedTypeOptionValue == '') {
                        let selectedTypeIndex = selectType.find('option[value="' + selectedTypeOptionValue + '"]').index();
                        let nextTypeIndex = selectedTypeIndex + 1;
                        selectType.prop('selectedIndex', nextTypeIndex).trigger('change');
                    } else {
                        let selectedTypeIndex = selectType.find('option[value="' + selectedTypeOptionValue + '"]').index();
                        let nextTypeIndex = selectedTypeIndex;
                        selectType.prop('selectedIndex', nextTypeIndex).trigger('change');
                    }

                    //Скрываем оригинальные инпуты на фейковые и проставляем оригинальным инфу
                    $(this).find('.form__block-series-input .form-group').hide();
                    $(this).find('.form__block-series-input .hidden__series-passport').show();
                    $(this).find('.form__block-series-input .form-group input').val('Test');
                    $(this).find('.form__block-number-document-input .form-group').hide();
                    $(this).find('.form__block-number-document-input .hidden__number-passport').show();
                    $(this).find('.form__block-number-document-input .form-group input').val('Test');
                    $(this).find('.form__block-valid-passport-input .form-group').hide();
                    $(this).find('.form__block-valid-passport-input .hidden__valid-passport').show();
                    $(this).find('.form__block-valid-passport-input .form-group input').val('22.01.2999');
                    $(this).find('.form__block-issued-passport-input .form-group').hide();
                    $(this).find('.form__block-issued-passport-input .hidden__issued-passport').show();
                    $(this).find('.form__block-issued-passport-input .form-group input').val('22.01.2111');
                    $(this).find('.form__block-scan-passport-input .basket-input-file').attr('data-gtm-form-interact-field-id', 1);
                }
            });
        } else {
            let blockRightSide = $(this).closest('.basket__form-right');
            let allBlocksRightSide = blockRightSide.find('.basket__form-tourist');
            allBlocksRightSide.each(function (index, i) {
                if (index !== 0) {
                    //Убираем opacity на блок с нужными инпутами
                    $(this).removeClass('opacity');

                    //Показываем оригинальный селект и скрываем фейк
                    $(this).find('.form__block-type-document-select .form-group').show();
                    $(this).find('.form__block-type-document-select .hidden__type-document').hide();

                    //Возвращаем дефолтное значение у селекта
                    let selectType = $(this).find('.form__block-type-document-select .form-group select');
                    let selectedTypeOptionValue = selectType.val();
                    let selectedTypeIndex = selectType.find('option[value="' + selectedTypeOptionValue + '"]').index();
                    let nextTypeIndex = selectedTypeIndex - 1;
                    selectType.prop('selectedIndex', nextTypeIndex).trigger('change');

                    //Показываем оригинальные инпуты, скрываем фейковые и проставляем пустое value оригинальным
                    $(this).find('.form__block-series-input .form-group').show();
                    $(this).find('.form__block-series-input .hidden__series-passport').hide();
                    $(this).find('.form__block-series-input .form-group input').val('');
                    $(this).find('.form__block-number-document-input .form-group').show();
                    $(this).find('.form__block-number-document-input .hidden__number-passport').hide();
                    $(this).find('.form__block-number-document-input .form-group input').val('');
                    $(this).find('.form__block-valid-passport-input .form-group').show();
                    $(this).find('.form__block-valid-passport-input .hidden__valid-passport').hide();
                    $(this).find('.form__block-valid-passport-input .form-group input').val('');
                    $(this).find('.form__block-issued-passport-input .form-group').show();
                    $(this).find('.form__block-issued-passport-input .hidden__issued-passport').hide();
                    $(this).find('.form__block-issued-passport-input .form-group input').val('');
                    $(this).find('.form__block-scan-passport-input .basket-input-file').removeAttr('data-gtm-form-interact-field-id');
        }
    });
}
    });
});

//Чекбокс обратного вылета
$(document).ready(function () {
    let blockReturnFlight = $('body').find('.transfer__form-return-flight-body');
    let allInputsReturnFlight = blockReturnFlight.find('.return-flight__inputs');
    allInputsReturnFlight.each(function (index, i) {
        $(this).find('.return-fligth__input-date-departure input').val('01.01.2024');
        $(this).find('.return-fligth__input-time-departure input').val('00:00');
        $(this).find('.return-fligth__number-flight-departure input').val('Test');
        $(this).find('.return-fligth__number-terminal-departure input').val('Test');
    });

    $('#transferorder-return_flight').change(function () {
        if ($(this).is(':checked')) {
            let blockReturnFlight = $(this).closest('.transfer__form-return-flight-body');
            let allInputsReturnFlight = blockReturnFlight.find('.return-flight__inputs');
            allInputsReturnFlight.show();
            allInputsReturnFlight.each(function (index, i) {
                $(this).find('.return-fligth__input-date-departure .form-group input').val('');
                $(this).find('.return-fligth__input-time-departure input').val('00:00');
                $(this).find('.return-fligth__number-flight-departure input').val('');
                $(this).find('.return-fligth__number-terminal-departure input').val('');
            });
        } else {
            let blockReturnFlight = $(this).closest('.transfer__form-return-flight-body');
            let allInputsReturnFlight = blockReturnFlight.find('.return-flight__inputs');
            allInputsReturnFlight.hide();
            allInputsReturnFlight.each(function (index, i) {
                $(this).find('.return-fligth__input-date-departure input').val('01.01.2024');
                $(this).find('.return-fligth__input-time-departure input').val('01:01');
                $(this).find('.return-fligth__number-flight-departure input').val('Test');
                $(this).find('.return-fligth__number-terminal-departure input').val('Test');
            });
        }
    });
});


if ($('div').hasClass('page-search-tours')) {
    if ($('div').hasClass('form__input_block-mob')) {
        $('body').on('click', '.calendar__days-item', function () {
            $('.mob-btn-search-tour').click();
        });
    } else {
        $('body').on('click', '.calendar__days-item', function () {
            $('.btn-search-tour').click();
        });
    }
}

function tabs() {
    if (document.querySelector('.page__tabs')) {
        const allBtn = document.querySelectorAll('.tabs__item'),
            allBlocks = document.querySelectorAll('.tabs__body');

        function removeClass() {
            allBtn.forEach((btn) => {
                btn.classList.remove('tabs__item_active');
            });
        }

        function hideBlock() {
            allBlocks.forEach((block) => {
                block.style.display = 'none';
            });
        }

        allBtn.forEach((btn, i) => {

            let count = i;

            btn.addEventListener('click', () => {

                removeClass();
                hideBlock();

                allBlocks.forEach((block, i) => {
                    if (count === i) {
                        allBtn[i].classList.add('tabs__item_active');
                        allBlocks[i].style.display = 'block';
                    }
                });
            });
        });
    }
}
tabs();

(function () {
    $('.insidePageTour .slider').on('click', function () {
        $('.popup-form-tour_core_gallery').addClass('active');
        $('.insidePageTour .popupBack .login-registration button').click();
    });

    try {
        $('.insidePageTour .tour_gallery').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 7000,
            arrow: true,
            dots: false
        });
    } catch (e) {

    }
})();

$('.btn-order-tour-show-modal').on('click', function () {
    $('.btn-order-tour').addClass('active');
    $('.btn-order-tour-show-modal').removeClass('active');
    $('.order-confirmation-modal-window .popupBack').addClass('active');
    $('.order-confirmation-modal-window .popupBack').attr('data-is_show', 'true');
});

$('.order-confirmation-modal-window .btn-continue').on('click', function () {
    $(this).closest('.popupBack').removeClass('active');
    $('body').css('overflow', 'auto');
});

$(document).ready(function () {
    $('.icon-steps_select_hint > div').on('click', function () {
        $('.icon-steps_select_hint > div').removeClass('active');
        $(this).addClass('active');
    });

    $('.icon-steps').on('click', function () {
        $('.icon-steps_select_hint').addClass('active');
        $('.icon-steps_select_hint > div').removeClass('active');

        setTimeout(function () {
            $('.icon-steps_select_hint').removeClass('active');
        }, 5000);
    });
});

// Tour
$('#ordercustomer-email').on('input', function () {
    let userEmail = $(this).val();

    $.ajax({
        type: "POST",
        data: { email: userEmail },
        url: '/user/has-email/',
        success: function (resp) {
            if (resp.result === true) {
                $('.btn-order-tour-show-modal-login').show();
                $('.btn-order-tour-show-modal').removeClass('active');
                $('.btn-order-tour').removeClass('active');
                $('.info-ourclient').show();
            } else {

                if ($('.order-confirmation-modal-window .popupBack').attr('data-is_show')) {
                    $('.btn-order-tour').addClass('active');
                } else {
                    $('.btn-order-tour-show-modal').addClass('active');
                }

                $('.btn-order-tour-show-modal-login').hide();
                $('.info-ourclient').hide();
            }

            return false;
        }
    });
});

//guide data with ajax
$(document).ready(function ($) {
    $('#search-tour-list').on('click', '.guide_popup-button', function () {

        var guideID = $(this).data('guide_id');

        $.ajax({
            type: 'GET',
            url: '/tour/update-data-leader-group/',
            data: { id: guideID },
            success: function (response) {
                $('#data-guide').find('.popup-guide__body').html(response);
            }
        });
    });
});

//tour description data with ajax
$(document).ready(function ($) {
    $('#search-tour-list').on('click', '.block-description-button', function () {

        var tourCoreID = $(this).data('tour_core_id');

        $.ajax({
            type: 'GET',
            url: '/tour/update-data-tour-description/',
            data: { id: tourCoreID },
            success: function (response) {
                $('#data-description').find('.popup-guide__body').html(response);
            }
        });
    });
});

$(document).ready(function sortGuides() {
    var guideItemsWithSidebar = $('#tourform-guide .radio .badge');
    var guideItemsWithCard = $('.search__block .guide_popup-title');

    var guideTitles = [];

    $(guideItemsWithCard).each(function () {
        var cardGuideTitle = $(this).text().trim();
        guideTitles.push(cardGuideTitle);
    });

    $(guideItemsWithSidebar).each(function () {
        var button = $(this).parent();
        var buttonGuideTitle = $(this).text().trim();
        if (guideTitles.indexOf(buttonGuideTitle) === -1) {
            $(button).hide();
        }
    });
});

//main page logic faq
$(document).ready(function ($) {
    $('#btn-more__answers').on('click', function (e) {
        e.preventDefault();
        let offset = $('#faq .card').length;
        let limit = 5;

        $.ajax({
            type: 'GET',
            url: '/site/add-faq-items/',
            data: {
                offset: offset,
                limit: limit
            },
            success: function (data) {
                $('#accordion').append(data);
            },
            error: function (xhr, status, error) {
                console.error('Error:', status, error);
            }
        });
    });
});

$(document).ready(function () {
    $('.basket-form').on('beforeSubmit', function (event) {
        let isValid = true;

        if ($('#block-accept__personal-data').length > 0 && !$('#block-accept__personal-data').is(':checked')) {
            $('.error__personal-data').text(translations['Это поле обязательное']);
            isValid = false;
        } else {
            $('.error__personal-data').text('');
        }

        if (!$('#block-accept__conditions').is(':checked')) {
            $('.error__conditions').text(translations['Это поле обязательное']);
            isValid = false;
        } else {
            $('.error__conditions').text('');
        }

        if (!isValid) {
            $('.btn[type=submit]').prop('disabled', false);
        }

        return isValid;
    });
});

if (document.querySelector('.form__input_block-tourists')) {
    const btn = document.querySelector('.tourists__btn'),
        block1 = document.querySelector('#number_of_children-container'),
        block2 = document.querySelector('#number_of_baby-container');

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        block1.style.display = 'flex';
        block2.style.display = 'flex';
        btn.style.display = 'none';
        $('.form__input_block-tourists').addClass('show_block_tourist_button');
    });
}

if (document.querySelector('.page-search-tours')) {
    $('.lider__close').on('click', function () {
        $('.lider-wrapper').removeClass('active');
    });

    $('.search__description').on('click', function () {
        const tour_id = $(this).data('tour_id');
        $('.lider-wrapper__' + tour_id).addClass('active');
    });

    $('.lider-wrapper').on('click', function () {
        $('.lider-wrapper').removeClass('active');
    });
}

// Partner Register
$('.btn-modal-register').on('click', function () {
    $('body').css('overflow', 'hidden');
    $('.modal-partner-register, .modal-partner-register-success').css('z-index', '555555555');
    $('.modal-partner-register').css('display', 'flex');
});

$('.modal-partner-register .close').on('click', function () {
    $('body').css('overflow', 'auto');
    $('.modal-partner-register').css('z-index', '');
    $('.modal-partner-register').css('display', 'none');
});

$('.modal-partner-register-success .close').on('click', function () {
    $('body').css('overflow', 'auto');
    $('.modal-partner-register-success').css('z-index', '');
    $('.modal-partner-register-success').css('display', 'none');
});

$('.modal-partner-register .help-block').on('click', function () {
    $(this).html('');
    $(this).closest('.has-error').removeClass('has-error');
    $(this).closest('.form-group').find('input').focus();
});

$('.modal-partner-register .help-block').on('click', function () {
    $(this).closest('.form-group').removeClass('has-error');
    $(this).closest('.form-group').find('.help-block').html('');
});

jQuery(document).ready(function ($) {
    $(".btn-partner-register-form").on('click', function () {
        $("#step2btn").prop("disabled", true);
        $("#step3btn").prop("disabled", true);

        var data = $('.partner-register-form').serializeArray();
        var url = $('.partner-register-form').attr('action');
        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: data
        }).done(function (response) {
            if (response.data.success == true) {
                $('.modal-partner-register .close').click();
                $('.modal-partner-register-success').css('display', 'flex');
                $('body').css('overflow', 'hidden');
            }

            $("#step2btn").prop("disabled", false);
            $("#step3btn").prop("disabled", false);
        }).fail(function () {
            $("#step2btn").prop("disabled", false);
            $("#step3btn").prop("disabled", false);
            $('.modal-partner-register-message-error').html(translations['Что-то пошло не так, обратитесь в поддержку']);
        });
    });

    $('#btn-partner-register-finish').on('click', function (event) {
        event.preventDefault(); // stopping submitting
        location.reload();
    });

    $('.nearest_button_city').on('click', function () {
        $('.popup-date__body-slider').addClass('hidden');
        $('.popup-date__body-slider[data-city_id="' + $(this).data('city_id') + '"]').removeClass('hidden');
    });
});


// Обновляем страницу если пользователь авторезовался
jQuery(document).ready(function ($) {
    if ($('.header__container').find('.header__user-no-authorized').is('div') === true) {
        setInterval(function () {
            $.ajax({
                url: "/site/check-is-auth/",
                success: function (response) {
                    if (response.result) {
                        location.reload();
                    }
                }
            });
        }, 5000);
    }
});

let hasShowAgentSalePrice = 0;
$('.show-agent-sale-price').on('click', function () {
    let translateShowPriceAgent = translations['Цена для агента'];
    let translateHidePriceAgent = translations['Скрыть цену для агента'];
    $(this).closest('.avia__price-block').find('.show-agent-sale-price__content').toggle();

    if (hasShowAgentSalePrice) {
        $(this).html(translateShowPriceAgent);
        hasShowAgentSalePrice = 0;
    } else {
        $(this).html(translateHidePriceAgent);
        hasShowAgentSalePrice = 1;
    }
});

$('.show-subagent-sale-price').on('click', function () {
    $(this).closest('.avia__price-block').find('.show-agent-sale-price__content').toggle();

    if (hasShowAgentSalePrice) {
        $(this).html(translations['Показать цену для субагента']);
        hasShowAgentSalePrice = 0;
    } else {
        $(this).html(translations['Скрыть цену для субагента']);
        hasShowAgentSalePrice = 1;
    }
});

$(document).ready(function () {
    if ($('form div').hasClass('field-ordertourist-0-nationality')) {
        $('body').addClass('basket__form');
    }
});

$(document).on('click', '.gender__custom-checkbox', function () {
    if ($(this).closest('.form__block-gender-checkboxs').find('.gender-checkbox__error').textContent != '') {
        $(this).closest('.form__block-gender-checkboxs').find('.gender-checkbox__error').text('');
    }
});

if (document.querySelector('.page-search-tours')) {
    $(document).ready(function () {
        $('.page-search-tours').on('click', '.page-link', function (e) {
            e.preventDefault();

            let loading = false;

            loading = true;

            $('#search-tour-list').hide();
            $('.search-tour-list--skeleton-views').show();
            $('.search-tour-h1--result').hide();
            $('.search-tour-h1--looking').show();
            $('.skeleton-loader').show();
            $('html, body').animate({ scrollTop: 0 });

            $('.search__items').append(`
                <span class="search_tour_image_loading" style="display: block; margin: 0 auto;">
                    <svg width="65" height="20" viewBox="0 0 80 10" xmlns="http://www.w3.org/2000/svg" fill="#b5b5b5">
                        <circle cx="10" cy="10" r="3" fill-opacity="0.3">
                            <animate attributeName="r" from="5" to="5" begin="0s" dur="0.8s" values="3;4;5" calcMode="linear" repeatCount="indefinite"></animate>
                            <animate attributeName="fill-opacity" from="0.5" to="0.5" begin="0s" dur="0.8s" values=".5;1;.5" calcMode="linear" repeatCount="indefinite"></animate>
                        </circle>
                        <circle cx="30" cy="10" r="3"> 
                            <animate attributeName="r" from="5" to="5" begin="0s" dur="0.8s" values="3;4;5" calcMode="linear" repeatCount="indefinite"></animate>
                            <animate attributeName="fill-opacity" from="1" to="1" begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear" repeatCount="indefinite"></animate>
                        </circle>
                        <circle cx="50" cy="10" r="3"> 
                            <animate attributeName="r" from="5" to="5" begin="0s" dur="0.8s" values="3;4;5" calcMode="linear" repeatCount="indefinite"></animate>
                            <animate attributeName="fill-opacity" from="1" to="1" begin="0s" dur="0.8s" values="1;.5;1" calcMode="linear" repeatCount="indefinite"></animate>
                        </circle>
                    </svg>
                </span>
            `);

            $.ajax({
                url: $(this).attr('href'),
                method: 'GET',
                success: function (data) {
                    if (data.view == '') {
                        $('.search_tour_image_loading').remove();
                        clearInterval(intervalId);
                    }

                    $('.search_tour_image_loading').remove();
                    $('.search__items').html(
                        data.view
                    );

                    calculatorInstallmentTour();
                    initSliderAndLightbox();

                    loading = false;

                    $('#search-tour-list').show();
                    $('.search-tour-list--skeleton-views').hide();
                    $('.search-tour-h1--result').show();
                    $('.search-tour-h1--looking').hide();
                    $('.skeleton-loader').hide();
                }, error: function (xhr, status, error) {
                    $('.search_tour_image_loading').remove();
                }
            });
        });
    });
}
