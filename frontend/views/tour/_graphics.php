<?php

use frontend\models\form\TourForm;
use common\models\ExchangeRate;

/* @var $nearestDate array */
/* @var $guideByNearestDate array */
/* @var $graphicDate array */
/* @var $modelTourForm TourForm */

//$this->registerCssFile('@web/css/tour-upcoming-date/date-second.css');
$this->registerCssFile('@web/css/tour/graphic.css');
//$this->registerJsFile('@web/js/tour-upcoming-date/date-second.js');

$nearestDate = $nearestDate ?? [];
$guideByNearestDate = $guideByNearestDate ?? [];
$graphicDate = $graphicDate ?? [];
?>

<div class="priceBlock neighbor_date_tour">
    <div class="container">
        <div class="graphic__title">
            <?= Yii::t('app', 'Аналитика цен на предстоящие даты туров') ?>
        </div>
        <div class="price">
            <div class="price__title">
                <div class="ico">
                    <img src="/img/calendar.svg" alt="calendar">
                </div>
            </div>
            <div class="schedule">
                <div class="schedule__notification">
                    <div class="notification__price"></div>
                    <div class="notification__price"></div>
                    <div class="notification__price"></div>
                    <div class="notification__price"></div>
                    <div class="notification__price"></div>
                </div>
                <div class="schedule__block">
                    <span class="schedule__line_1"></span>
                    <span class="schedule__line_2"></span>
                    <span class="schedule__line_3"></span>
                    <span class="schedule__line_4"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .functionBox .priceBlock .price .price__title .ico {
        position: relative;
        top: 0;
    }
    .functionBox .priceBlock .price .price__title {
        width: auto;
    }
    .functionBox .priceBlock {
        height: auto;
    }
    .functionBox .priceBlock .container {
        overflow: inherit;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scheduleContainer = document.querySelector('.schedule .schedule__block');
        const notificationPrices = document.querySelectorAll('.schedule__notification .notification__price');

        const scheduleBox = document.createElement('div');
        scheduleBox.classList.add('schedule__box');

        let scheduleData = <?php echo json_encode($graphicDate); ?>;

        function createScheduleElement(date, price, tourName, number_of_nights, link) {
            const scheduleDay = document.createElement('a');
            scheduleDay.classList.add('schedule__day');

            const dayName = document.createElement('div');
            dayName.classList.add('day__name');
            dayName.textContent = date;
            scheduleDay.appendChild(dayName);

            const existingDay = scheduleBox.querySelector(`.schedule__day[data-date="${date}"]`);
            if (existingDay) {
                const existingLines = existingDay.querySelectorAll('.day__line').length;

                if (existingLines < 8) {
                    existingDay.appendChild(createScheduleEntry(date, price, tourName, number_of_nights, link));
                }
            } else {
                scheduleDay.setAttribute('data-date', date);
                scheduleDay.appendChild(createScheduleEntry(date, price, tourName, number_of_nights, link));
                scheduleBox.appendChild(scheduleDay);
            }
        }

        function createScheduleEntry(date, price, tourName, number_of_nights, link) {
            const dayLine = document.createElement('a');
            dayLine.classList.add('day__line');
            dayLine.href = link;

            let priceValue = parseFloat(price.replace(/[^\d.,]/g, '').replace(/,$/, '').replace(/,(\d{2})$/, '.$1').replace(/,/g, ''));
            let height;

            let rateKGS = document.querySelector('.current__currency-kgs').textContent;
            let rateRUB = document.querySelector('.current__currency-rub').textContent;
            let rateKZT = document.querySelector('.current__currency-kzt').textContent;
            let rateUZS = document.querySelector('.current__currency-uzs').textContent;

            if (localStorage['currentCurrency'] == 'usd') {
                priceValue = priceValue;
            } else if (localStorage['currentCurrency'] == 'kgs') {
                priceValue = Math.floor(priceValue / rateKGS);
            } else if (localStorage['currentCurrency'] == 'kzt') {
                priceValue = Math.floor(priceValue / rateKZT);
            } else if (localStorage['currentCurrency'] == 'uzs') {
                priceValue = Math.floor(priceValue / rateUZS);
            } else if (localStorage['currentCurrency'] == 'rub') {
                priceValue = Math.floor(priceValue / rateRUB);
            }

            if (priceValue <= 500) {
                height = 20;
            } else if (priceValue <= 1000) {
                height = 30;
            } else {
                height = 10 + Math.min(priceValue / 50, 90);
            }

            dayLine.style.height = `${height}px`;

            const lineBox = document.createElement('div');
            lineBox.classList.add('line__box');

            const lineName = document.createElement('div');
            lineName.classList.add('line__name');
            lineName.textContent = tourName;

            const lineBoxUnion = document.createElement('div');
            lineBoxUnion.classList.add('line__box_union');

            const linePrice = document.createElement('div');
            linePrice.classList.add('line__price');
            linePrice.textContent = price;

            const lineNight = document.createElement('div');
            lineNight.classList.add('line__night');
            lineNight.textContent = number_of_nights + ' ' + translations['дней'];

            lineBoxUnion.appendChild(linePrice);
            lineBoxUnion.appendChild(lineNight);

            lineBox.appendChild(lineName);
            lineBox.appendChild(lineBoxUnion);

            dayLine.appendChild(lineBox);

            return dayLine;
        }

        Object.values(scheduleData).forEach(entry => {
            createScheduleElement(entry.date, entry.price, entry.tourName, entry.number_of_nights, entry.link);
        });

        scheduleContainer.appendChild(scheduleBox);

        const prices = scheduleData.map(entry => parseFloat(entry.price.replace(/[^\d.,]/g, '').replace(/,$/, '').replace(/,(\d{2})$/, '.$1').replace(/,/g, '')));
        const sortedPrices = prices.sort((a, b) => a - b);
        const lowestPrice = sortedPrices[0];
        const highestPrice = sortedPrices[sortedPrices.length - 1];
        const averagePrice = prices.reduce((sum, price) => sum + price, 0) / prices.length;

        const intermediate1 = sortedPrices[Math.floor(sortedPrices.length / 3)];
        const intermediate2 = sortedPrices[Math.floor((2 * sortedPrices.length) / 3)];

        // notificationPrices[0].textContent = `$${highestPrice.toFixed(0)}`;
        // notificationPrices[3].textContent = `$${intermediate1.toFixed(0)}`;
        // notificationPrices[2].textContent = `$${averagePrice.toFixed(0)}`;
        // notificationPrices[1].textContent = `$${intermediate2.toFixed(0)}`;
        // notificationPrices[4].textContent = `$${lowestPrice.toFixed(0)}`;
    });

    <?php if ($loadJs) { ?>
        var scheduleContainer2 = document.querySelector('.schedule .schedule__block');
        var notificationPrices2 = document.querySelectorAll('.schedule__notification .notification__price');

        var scheduleBox2 = document.createElement('div');
        scheduleBox2.classList.add('schedule__box');

        var scheduleData2 = <?php echo json_encode($graphicDate); ?>;

        function createScheduleElement(date, price, tourName, number_of_nights, link) {
            const scheduleDay = document.createElement('a');
            scheduleDay.classList.add('schedule__day');

            const dayName = document.createElement('div');
            dayName.classList.add('day__name');
            dayName.textContent = date;
            scheduleDay.appendChild(dayName);

            const existingDay = scheduleBox2.querySelector(`.schedule__day[data-date="${date}"]`);
            if (existingDay) {
                const existingLines = existingDay.querySelectorAll('.day__line').length;

                if (existingLines < 8) {
                    existingDay.appendChild(createScheduleEntry(date, price, tourName, number_of_nights, link));
                }
            } else {
                scheduleDay.setAttribute('data-date', date);
                scheduleDay.appendChild(createScheduleEntry(date, price, tourName, number_of_nights, link));
                scheduleBox2.appendChild(scheduleDay);
            }
        }

        function createScheduleEntry(date, price, tourName, number_of_nights, link) {
            const dayLine = document.createElement('a');
            dayLine.classList.add('day__line');
            dayLine.href = link;

            let priceValue = parseFloat(price.replace(/[^\d.,]/g, '').replace(/,$/, '').replace(/,(\d{2})$/, '.$1').replace(/,/g, ''));
            let height;

            let rateKGS = document.querySelector('.current__currency-kgs').textContent;
            let rateRUB = document.querySelector('.current__currency-rub').textContent;
            let rateKZT = document.querySelector('.current__currency-kzt').textContent;
            let rateUZS = document.querySelector('.current__currency-uzs').textContent;

            if (localStorage['currentCurrency'] == 'usd') {
                priceValue = priceValue;
            } else if (localStorage['currentCurrency'] == 'kgs') {
                priceValue = Math.floor(priceValue / rateKGS);
            } else if (localStorage['currentCurrency'] == 'kzt') {
                priceValue = Math.floor(priceValue / rateKZT);
            } else if (localStorage['currentCurrency'] == 'uzs') {
                priceValue = Math.floor(priceValue / rateUZS);
            } else if (localStorage['currentCurrency'] == 'rub') {
                priceValue = Math.floor(priceValue / rateRUB);
            }

            if (priceValue <= 500) {
                height = 20;
            } else if (priceValue <= 1000) {
                height = 30;
            } else {
                height = 10 + Math.min(priceValue / 50, 90);
            }

            dayLine.style.height = `${height}px`;

            const lineBox = document.createElement('div');
            lineBox.classList.add('line__box');

            const lineName = document.createElement('div');
            lineName.classList.add('line__name');
            lineName.textContent = tourName;

            const lineBoxUnion = document.createElement('div');
            lineBoxUnion.classList.add('line__box_union');

            const linePrice = document.createElement('div');
            linePrice.classList.add('line__price');
            linePrice.textContent = price;

            const lineNight = document.createElement('div');
            lineNight.classList.add('line__night');
            lineNight.textContent = number_of_nights + ' дней';

            lineBoxUnion.appendChild(linePrice);
            lineBoxUnion.appendChild(lineNight);

            lineBox.appendChild(lineName);
            lineBox.appendChild(lineBoxUnion);

            dayLine.appendChild(lineBox);

            return dayLine;
        }

        Object.values(scheduleData2).forEach(entry => {
            createScheduleElement(entry.date, entry.price, entry.tourName, entry.number_of_nights, entry.link);
        });

        scheduleContainer2.appendChild(scheduleBox2);
    <?php } ?>
</script>