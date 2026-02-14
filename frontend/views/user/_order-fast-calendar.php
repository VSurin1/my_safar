<?php

/* @var int $key */
?>

<div class="input-date__calendar calendar" data-key="<?= $key ?>">
    <div class="calendar__header">
        <div class="calendar__label">Выберите пожалуйста дату</div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <div class="calendar__selects">
            <div class="custom-select custom-select__calendar months">
                <div class="custom-select__header">
                    <span class="custom-select__val">
                      Январь
                    </span>
                    <div class="select_arrow">
                        <svg class="">
                            <use xlink:href="/img/icons/icons.svg#arrow"></use>
                        </svg>
                    </div>
                </div>
                <div class="custom-select__body">
                </div>
                <div class="select_arrow select_next_month_arrow">
                    <svg class="">
                        <use xlink:href="/img/icons/icons.svg#arrow"></use>
                    </svg>
                </div>
            </div>
            <div class="year custom-select custom-select__calendar">
                <div class="custom-select__header">
                    <span class="custom-select__val">
                      <?= date('Y'); ?>
                    </span>
                    <div class="select_arrow">
                        <svg class="">
                            <use xlink:href="/img/icons/icons.svg#arrow"></use>
                        </svg>
                    </div>
                </div>
                <div class="custom-select__body">
                </div>
            </div>
        </div>
        <div class="calendar__weeks calendar-grid">
            <div class="calendar-grid__item">Пн</div>
            <div class="calendar-grid__item">Вт</div>
            <div class="calendar-grid__item">Ср</div>
            <div class="calendar-grid__item">Чт</div>
            <div class="calendar-grid__item">Пт</div>
            <div class="calendar-grid__item">Сб</div>
            <div class="calendar-grid__item">Вс</div>
        </div>
    </div>
    <div class="calendar__body">
        <div class="calendar-grid calendar__days"></div>
    </div>
</div>

<div id="list_date_tour_for_calendar_script"></div>

<script src="/js/adminlt-user-calendar.js"></script>
