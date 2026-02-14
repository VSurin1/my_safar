$(document).ready(function () {
    // Ajax запросы на выборку города прибытия, дат в календаре
    function request() {
        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/avia-tickets-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                console.log('AVIA_FILTER', response);
            }
        });
    }

    function formData() {
        var is_flight = 1111;

        var data = {
            is_flight: is_flight,
        };

        return data;
    }

    /** Город вилєта */
    $(document).on('keyup', '#avia_ticket_departure_search', function (e) {
        e.preventDefault();

        request();
    });

    /** Город вилєта */
    $(document).on('click', '.avia_from_city_input', function () {
        request();
    });
});

$(document).ready(function () {
    let classValue = $('.avia_class_input:checked').attr('data-value');

    $('.aviaFormClass').val(classValue);
});

$(document).ready(function () {
    $(document).on('click', '.avia_from_city_input', function () {
        let from_id = $(this).data('id');

        $('.aviaFormFromCity').val(from_id);
        $('#avia_from_city_error').css('display', 'none');

        $('.avia_to_city_input').show();
        $('.avia_to_city_input[data-id="' + from_id + '"]').hide();
        $('#avia_ticket_arrival_id').val('');
    });

    $(document).on('click', '.avia_to_city_input', function () {
        let to_id = $(this).data('id');

        $('.aviaFormToCity').val(to_id);
        $('#avia_from_city_error').css('display', 'none');

        if ($('#avia_ticket_departure_id').val() == '') {
            $('.avia_from_city_input').show();
            $('.avia_from_city_input[data-id="' + to_id + '"]').hide();
            $('#avia_ticket_departure_id').val('');
        }
    });

    $(document).on('click', '.avia_class_input', function () {
        let classValue = $(this).attr('data-value');

        $('.aviaFormClass').val(classValue);
    });

    //Отправка формы авиабилетов
    $(document).on('click', '#avia_from_btn', function (e) {
        e.preventDefault();

        let fromCity = aviaFormCityFromValidation();
        let toCity = aviaFormCityToValidation();

        if (fromCity && toCity) {
            $('#avia').submit();
        }
    });

    /**
     * Валідація AviaCityFrom
     * @returns {boolean|*}
     */
    function aviaFormCityFromValidation() {
        let from = $('#avia_ticket_departure_id').val();
        if (from) {
            $('#avia_departure_error').css('display', 'none');
            var status = true;
        } else {
            $('#avia_departure_error').css('display', 'block');
            var status = false;
        }

        return status;
    }

    /**
     * Валідація AviaCityTo
     * @returns {boolean|*}
     */
    function aviaFormCityToValidation() {
        let to = $('#avia_ticket_arrival_id').val();
        if (to) {
            $('#avia_arrival_error').css('display', 'none');
            var status = true;
        } else {
            $('#avia_arrival_error').css('display', 'block');
            var status = false;
        }

        return status;
    }
});

$(document).ready(function() {
    /** Закрытие модального окна календаря */
    $(document).on('click', '.close', function (e) {
        $('#schedule').toggle();
    });

    function clearDateBack() {
        $('#calendar_btn_avia_back .column-date__day').html('-');
        $('#calendar-avia-back').val('');
        $('#calendar_btn_avia_back').val('');
    }

    function clearDateTo() {
        $('#calendar_btn_avia_to .column-date__day').html('-');
        $('#calendar-avia-to').val('');
        $('#calendar_btn_avia_to').val('');
    }

    /** Выбор даты из календаря */
    $(document).on('click', '.avia-start_date', function () {
        var full_date = $(this).data('full_date');

        if (full_date) {
            let date = full_date.split('.');

            if ($('.nameOpenTypeCalendar').val() == 'back') {
                $('#calendar_btn_avia_back .column-date__day').html(date[0]);
                $('#calendar_btn_avia_back .column-date__mount').html(date[1]);
                $('#calendar_btn_avia_back .column-date__year').html(date[2]);

                if ($('#calendar-avia-back').val() == full_date) {
                    clearDateBack();
                } else {
                    $('#calendar-avia-back').val(full_date);
                    $('#calendar_btn_avia_back').val(full_date);
                }
            } else {
                $('#calendar_btn_avia_to .column-date__day').html(date[0]);
                $('#calendar_btn_avia_to .column-date__mount').html(date[1]);
                $('#calendar_btn_avia_to .column-date__year').html(date[2]);

                $('#calendar-avia-to').val(full_date);
                $('#calendar_btn_avia_to').val(full_date);

                clearDateBack();
            }

            $('#schedule').toggle();
        }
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
            if (typeCalendar == 'back') {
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

    $("[data-avia-select]").each(function() {
        var spoiler = $(this);
        var button = spoiler.find("[data-avia-selected]");
        var span = button.find("span");
        var list = spoiler.find("ul");
        var searchInput = spoiler.find('[data-avia-search-input][data-avia-select="text"]');

        if (list.length > 0) {
            let inputs = list.find("input:checked");
            let values = inputs.map(function() {
                return $(this).val();
            }).get();

            if (span.length > 0 && values.length > 0) {
                span.text(values[0]);
            }

            if (searchInput.length > 0 && values.length > 0) {
                searchInput.val(values[0]);
            }
        }

        button.on("click", function(event) {
            event.stopPropagation();
            const isOpen = document.documentElement.classList.contains("_active");
            $("[data-avia-select]").not(spoiler).removeClass("_active");

            handleSpoilerOpen(spoiler);

            if (isOpen) {
                $(document.documentElement).removeClass("_active");
                spoiler.removeClass("_active");
            } else {
                $(document.documentElement).addClass("_active");
                spoiler.addClass("_active");

                $('.nameOpenTypeCalendar').val(button.data('type'));
                getCalendarDate(button.data('type'));
            }
        });

        let closeElement = spoiler.find("[data-spoiler-close]");
        if (closeElement.length > 0) {
            closeElement.on("click", function(event) {
                event.stopPropagation();
                $(document.documentElement).removeClass("_active");
                spoiler.removeClass("_active");
            });
        }

        function handleSpoilerOpen(spoiler) {
            let list = spoiler.find("ul");
            if (list.length > 0) {
                let inputs = list.find("input");
                inputs.on("click", function() {
                    let selectedInputs = inputs.filter(function() {
                        return this.checked && !this.hasAttribute('data-avia-search-input-second-attribute') && !this.hasAttribute('data-avia-search-input-third-attribute') && !this.hasAttribute('data-avia-search-input-four-attribute');
                    });
                    let values = selectedInputs.map(function() {
                        return $(this).val();
                    }).get();

                    let selectedElement = spoiler.find("[data-avia-selected]");
                    if (selectedElement.prop("tagName") === "BUTTON") {
                        let span = selectedElement.find("span");
                        if (span.length > 0) {
                            span.text(values.length > 0 ? values.join(", ") : "");
                        }
                    } else if (selectedElement.prop("tagName") === "INPUT" && selectedElement.prop("type") === "text") {
                        clearDateTo();
                        clearDateBack();
                        selectedElement.val(values.length > 0 ? values[0] : "");
                    }

                    if (spoiler.closest("[data-avia-spoiler-close]").length > 0) {
                        $(document.documentElement).removeClass("_active");
                        spoiler.removeClass("_active");
                    }
                });
            }
        }
    });

    $(document).on("click", function(event) {
        let isSpoilerClicked = $(event.target).closest("[data-avia-select]").length > 0;

        if (!isSpoilerClicked) {
            $("[data-avia-select]").each(function() {
                $(document.documentElement).removeClass("_active");
                $(this).removeClass("_active");
            });
        }
    });
});

