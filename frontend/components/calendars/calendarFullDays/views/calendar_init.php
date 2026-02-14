<?php

use frontend\components\calendars\calendarFullDays\assets\CalendarAsset;

/* @var $name string */

CalendarAsset::register($this);
?>

<div id="schedule-<?= $name ?>" data-calendar_name="<?= $name ?>" data-v-683b5632="" class="main-calendar main-full-days-calendar main-calendar-<?= $name ?>" style="display: none">
    <div
        data-v-5f12943e=""
        data-v-605ab672=""
        data-v-683b5632=""
        class="schedule-calendar-datepicker schedule-calendar adjust"
    >
        <div
            data-v-1af036b1=""
            data-v-5f12943e=""
            class="custom-date-picker breakpoint-default scroll-size-2"
        >
            <div id="calendar_days-<?= $name ?>"></div>

            <div data-v-1af036b1="" class="<?= $name ?>-prev calendar-prev" style="display: none;">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                    <svg data-v-3f2998e8="" width="512px" height="512px" role="img"
                         id="Layer_1" style="enable-background:new 0 0 512 512;" version="1.1"
                         viewBox="0 0 512 512" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink"><polygon
                            points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/></svg>

                    <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
                    </svg></i>
            </div>
            <div data-v-1af036b1="" class="<?= $name ?>-close calendar-close">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon"
                >
                    <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path d="M38 12.83l-2.83-2.83-11.17 11.17-11.17-11.17-2.83 2.83 11.17 11.17-11.17 11.17 2.83 2.83 11.17-11.17 11.17 11.17 2.83-2.83-11.17-11.17z"/>
                        <path d="M0 0h48v48h-48z" fill="none"/>
                    </svg>
                    <use
                        data-v-3f2998e8=""
                        xlink:href="#calendararrow"
                    ></use>
                    </svg
                    ></i>
            </div>
            <div data-v-1af036b1="" class="<?= $name ?>-next calendar-next">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon"
                >
                    <svg data-v-3f2998e8="" width="512px" height="512px" role="img"
                         id="Layer_1" style="enable-background:new 0 0 512 512;" version="1.1"
                         viewBox="0 0 512 512" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink"><polygon
                            points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/></svg>
                </i>
            </div>
        </div>
        <div data-v-5f12943e="" class="legend">
            <div data-v-5f12943e="" class="legend-item busy">
                День занят
            </div>
            <div data-v-5f12943e="" class="legend-item available">
                День свободен
            </div>
            <div data-v-5f12943e=""
                 class="legend-item discounted"
                 style="display: none">
                со скидкой
            </div>
        </div>
    </div>
</div>

<?php
$script = <<< JS
    /** Поле календаря */
    $(document).on('click', '.form-field__date-{$name}', function () {
        $('html').addClass('select-open-date');
        getCalendarDate('{$name}');
    });

    /** Закрытие модального окна календаря */
    $(document).on('click', '.{$name}-close', function () {
        $('#schedule-{$name}').css('display', 'none');
    })

    /** Выбор даты из календаря */
    $(document).on('click', '.{$name}-start_date', function () {
        var full_date = $(this).data('full_date');

        if (full_date) {
            console.log('full_date', full_date);
            $('.form-field__date-{$name}').val(full_date);
            $('#schedule-{$name}').toggle();
        }

        $('html').removeClass();
        $('html').addClass('webp');
    });

    /** Кнопка "Назад */
    $(document).on('click', '.{$name}-prev', function () {
        var firstTh = $('.current_month_tbody tr:first');
        var prev = firstTh.parent().find('td:first');

        console.log('firstTh', prev.data('full_date'));
        getCalendarDate('{$name}', prev.data('full_date'), '');
    });

    /** Кнопка вперед */
    $(document).on('click', '.{$name}-next', function () {
        var lastTh = $('.next_month_tbody tr:last');
        var next = lastTh.parent().find('td:last');

        console.log('lastTd', next.data('full_date'));
        getCalendarDate('{$name}', '', next.data('full_date'));
    });
JS;
$this->registerJs($script);
