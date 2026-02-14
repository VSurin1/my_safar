$(document).ready(function () {
    $(document).on('click', '.from_city_input', function () {
        var from_id = $(this).data('id');
        var from_title = $(this).data('title');

        $('.aviaFormFromCity').val(from_id);
        $('.from_city_title').text(from_title);

        $('.to_city_input').show();
        $('.to_city_input[data-id="' + from_id + '"]').hide();
        $('.to_city_title').html('');
        $('.aviaFormToCity').val('');
    });

    $(document).on('click', '.to_city_input', function () {
        var to_id = $(this).data('id');
        var to_title = $(this).data('title');

        $('.aviaFormToCity').val(to_id);
        $('.to_city_title').text(to_title);
    });

    $(document).on('click', '.avia_class_input', function () {
        let classValue = $(this).attr('data-value');
        let classNameValue = $(this).val();
        let inputTitle = $('.avia__search-form-class');

        inputTitle.text(classNameValue);

        $('.aviaFormClass').val(classValue);
    });

    $(document).on('click', '.items-dropdown__list-persons .items-dropdown__button', function () {
        $('body').find('.search-form__input_peoples').removeClass('_active');
        $('body').find('.search-form__button').removeClass('_active');
    });
});

$(document).ready(function() {
    /** Закрытие модального окна календаря */
    $(document).on('click', '.close', function (e) {
        $('#schedule').toggle();
    });

    /** Выбор даты из календаря */
    $(document).on('click', '#calendar_btn_to', function () {
        $('.nameOpenTypeCalendar').val('to');
        getCalendarDate('to');
    });

    $(document).on('click', '#calendar_btn_back', function () {
        $('.nameOpenTypeCalendar').val('back');
        getCalendarDate('back');
    });

    /** Получение данных для календаря */
    function getCalendarDate(typeCalendar = 'to', prev, next) {
        var prevParam = '';
        if (prev) {
            prevParam = '&prev=' + prev;
        }

        var nextParam = '';
        if (next) {
            nextParam = '&next=' + next;
        }

        var typeParam = '&SearchAviaForm[type_calendar]=' + typeCalendar;

        $.ajax({
            url: '/calendar-avia-tickets/get-days/',
            data: $('#avia').serialize() + typeParam + prevParam + nextParam,
            dataType: 'json'
        }).done(function (data) {
            if (typeCalendar == 'to') {
                $('#calendar_days_avia_arrival').html(data.html);
                $('#schedule3').show();
            } else {
                $('#calendar_days_avia_departure').html(data.html);
                $('#schedule2').show();
            }

            if (data.total == 0) {
                $('#calendar_error').css('display', 'block');
            } else {
                $('#calendar_error').css('display', 'none');
            }
        });
    }

    /** Кнопка "Назад */
    $(document).on('click', '.prev_avia_calendar', function () {
        var firstTh = $(this).closest('.main-calendar').find('.current_month_tbody tr:first');
        var prev = firstTh.parent().find('td:first');
        let calendarType = $(this).data('type');

        console.log('firstTh', prev.data('full_date'));

        getCalendarDate(calendarType, prev.data('full_date'), '');
    });

    /** Кнопка вперед */
    $(document).on('click', '.next_avia_calendar', function (e) {
        e.preventDefault();

        var lastTh = $(this).closest('.main-calendar').find('.next_month_tbody tr:last');
        var next = lastTh.parent().find('td:last');
        let calendarType = $(this).data('type');

        console.log('lastTd', next.data('full_date'));

        getCalendarDate(calendarType, '', next.data('full_date'));

        $('.prev_avia_calendar').css('display', 'block');
    });

    /** Выбор даты из календаря */
    $(document).on('click', '.avia-start_date', function () {
        var full_date = $(this).data('full_date');

        if (full_date) {
            if ($('.nameOpenTypeCalendar').val() == 'back') {
                if ($('#calendar_btn_back').val() == full_date) {
                    $('#calendar_btn_back').val('');
                    $('.aviaFormDateBack').val('');
                } else {
                    $('#calendar_btn_back').val(full_date);
                    $('.aviaFormDateBack').val(full_date);
                }

                $('#personalCalendarBack').removeClass('_active');
                $('#calendar_btn_back').removeClass('_active');
            } else {
                if ($('#calendar_btn_to').val() == full_date) {
                    $('#calendar_btn_to').val(full_date);
                    $('.aviaFormDateTo').val(full_date);
                } else {
                    $('#calendar_btn_to').val(full_date);
                    $('.aviaFormDateTo').val(full_date);
                }

                $('#personalCalendarTo').removeClass('_active');
                $('#calendar_btn_to').removeClass('_active');
            }
        }
    });

    $(document).on("click", function(event) {
        let isSpoilerClicked = $(event.target).closest("[data-avia-select]").length > 0;
        let isCalendar = $(event.target).closest('#schedule').length > 0;
        if (!isSpoilerClicked) {
            $("[data-avia-select]").each(function() {
                if (!isCalendar) {
                    $(document.documentElement).removeClass("_active");
                    $(this).removeClass("_active");
                }
            });
        }
    });
});

$("form#sidebar-avia .form-filter :input").change(function () {
    let nameInput = $(this).attr('name');

    let dataString = $("form#sidebar-avia, form#avia").serialize();
    let url = $('form#avia').attr('action') + '?' + dataString;
    let opacityItem = $('.body-substrate');

    searchAvia(url, nameInput);

    $('.functionBox .search .search__union .search__sitebar .sitebar__block:last-child').removeClass('visible');
    opacityItem.removeClass('active');
});

function searchAvia(url, nameInput) {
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
            $(this).css({ width: 0, opacity: 1 });
        });
    }

    $.ajax({
        url: url,
        method: 'GET',
        dataType: 'json',
        beforeSend: function() {
            startLoadingAnimation();
        }, success: function (data) {
            $('#search-avia-list').html(data.view);
            completeLoadingAnimation();
            $('.search__items').css('opacity', '1');
        }, error: function (xhr, status, error) {
            console.error("Error: " + status + ", " + error);
        }
    });

    $('.search__items').css('opacity', '0.3');
}