// costum-select
$(document).ready(function () {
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

    $('.custom-select__radio').on('click', function () {
        let value = $(this).val()
        $(this).parents('.custom-select__item').addClass('current').siblings().removeClass('current')
        $(this).parents('.custom-select').find('.custom-select__val').text(value)
        $(this).parents('.custom-select').addClass('filed').removeClass('open')
        $(this).parents('.custom-select').addClass('filed').removeClass('error')
        $(this).parents('.custom-select__body').slideToggle()
        // $(this).parents()
    })

    $('.select_next_month_arrow').on('click', function() {
        let custom_select_month = $('.months .custom-select__val').text();

        var custom_select_index_moth = $('.custom-select__item').find('input[value="'+custom_select_month+'"]').attr('data-index');
        custom_select_index_moth++;
        if (custom_select_index_moth == 12) {
            custom_select_index_moth = 0;
        }

        $('.custom-select__item').find('input[data-index="'+custom_select_index_moth+'"]').click();
        $('.months .custom-select__body').hide();
    });
});

// calendar
$(document).ready(function () {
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
        let monthInner = document.querySelector('.months .custom-select__body');
        let monthNow = document.querySelector('.months .custom-select__val')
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
            `;
            monthInner.append(option)
        })
    }

    Calendar.prototype.renderSelectYear = function () {
        let yearInner = document.querySelector('.year .custom-select__body');
        let yearNow = document.querySelector('.year .custom-select__val')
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
            `;
            yearInner.append(option)
        })
    }

    Calendar.prototype.showcurr = function () {
        this.showMonth(this.nowYear, this.nowMonth);
    };

    // write days
    Calendar.prototype.showMonth = function (y, m) {
        let d = new Date()
        let firstDayOfMonth = new Date(y, m, 1).getDay()
        let lastDateOfMonth = new Date(y, m + 1, 0).getDate()
        let lastDayOfLastMonth = m == 0 ? new Date(y - 1, 11, 0).getDate() : new Date(y, m, 0).getDate();

        let html = '<table>';

        let i = 1;
        do {
            let dow = new Date(y, m, i).getDay();

            if (i == 1 && dow != 0) {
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
            if (chkY == this.currYear && chkM == this.currMonth && i == this.currDay) {
                html += '<div class="calendar__days-item today '+classDateActive+' ">' + i + '</div>';
            } else {
                html += '<div class="calendar__days-item normal '+classDateActive+' ">' + i + '</div>';
            }

            if (i == lastDateOfMonth && dow != 6) {
                let k = 1;
                for (dow; dow < 6; dow++) {
                    html += '<div class="not-current calendar__days-item">' + k + '</div>';
                    k++;
                }
            }

            let monthNow = document.querySelector('.months .custom-select__val')
            monthNow.innerText = this.months[m];

            let yearNow = document.querySelector('.year .custom-select__val')
            yearNow.innerText = Number(y);

            i++;
        } while (i <= lastDateOfMonth);
        document.querySelector('.calendar__days').innerHTML = html;
    }
    Calendar.prototype.getDateVal = function (d, m, y) {
        const input = document.querySelector('.calendar-date')

        d = d < 10 ? '0' + d : d;
        m = Number(m) + 1;
        m = m < 10 ? '0' + m : m;
        $('.calendar-date').val(`${d}.${m}.${y}`)
    }

    // Start calendar
    let calendar = new Calendar();

    calendar.renderSelectMonth()
    calendar.renderSelectYear()
    calendar.showcurr();

    $('.months .custom-select__radio').on('change', function () {
        let month = +$(this).attr('data-index')
        calendar.nowMonth = month
        calendar.showMonth(calendar.nowYear, calendar.nowMonth)
        $('.months').children('.custom-select__body').slideToggle()
        calendar.showcurr();
    })
    $('.year .custom-select__radio').on('change', function () {
        let year = +$(this).val()
        calendar.nowYear = year
        calendar.showMonth(calendar.nowYear, calendar.nowMonth)
        $('.year').children('.custom-select__body').slideToggle()
        calendar.showcurr();
    })

    document.querySelector('.calendar__days').addEventListener('click', function (e) {
        if (e.target.classList.contains('normal')) {
            let day = e.target.innerText
            let month = calendar.nowMonth
            let year = calendar.nowYear
            let id = $('.calendar').data('id');

            $.ajax({
                url: '/user/create-fast-order/',
                data: {id: id, month: month, year: year, day: day},
                dataType: 'json',
                method: 'post'
            }).done(function () {
                location.reload();
            }).fail(function() {
                $('.fast-order--calendar .calendar').hide();
                $('.fast-order--calendar .message').show();
                $('.user-fast-order .modal-content').addClass('active');
                $('.calendar').data('id', '');
                $('.fast-order--calendar .message-text').html('Ошибка создания заказа');
            });

            calendar.nowDay = day
            calendar.getDateVal(calendar.nowDay, calendar.nowMonth, calendar.nowYear);
            $('.input-date').addClass('filed')
            $('.input-date').removeClass('error')
        }

    })

    $('.calendar-date').on('click', function () {
        let nowMonth = this.nowMonth;
        let nowYear = this.nowYear;
        if (typeof list_date_tour_for_calendar !== 'undefined') {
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
    })

    // render calendar
    $('.fast_order__render-calendar').on('click', function() {
        let id = $(this).data('id');
        $.ajax({
            url: '/user/render-calendar/',
            data: {id: id},
            dataType: 'json'
        }).done(function (data) {
            let result = JSON.stringify(data);

            if (result == 'false') {
                $('.fast-order--calendar .calendar').hide();
                $('.fast-order--calendar .message').show();
                $('.user-fast-order .modal-content').addClass('active');
                $('.fast-order--calendar calendar').data('id', '');
                $('.fast-order--calendar .message-text').html('Туры не найдены');
            } else {
                $('.fast-order--calendar .calendar').show();
                $('.fast-order--calendar .message').hide();
                $('.user-fast-order .modal-content').removeClass('active');
                $('#list_date_tour_for_calendar_script').html('<script>var list_date_tour_for_calendar = '+result+';</script>');
                calendar.showcurr();

                $('.calendar').data('id', id);
            }
        });
    });
});
