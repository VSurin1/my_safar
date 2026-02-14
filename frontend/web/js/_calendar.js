// $(document).ready(function () {
//     setDaysList(parseFullDateFromInput());
//
//     /** Поле календаря */
//     $(document).on('click', '.calendar_date_option', function () {
//         var room_type = $('#tourform-types_room');
//
//         if (room_type.val() > 0) {
//             getCalendarDate();
//         } else {
//             room_type.after('<div class="error-text"><div class="invalid-feedback">Необходимо заполнить</div></div>');
//         }
//     });
//
//     /** Закрытие модального окна календаря */
//     $(document).on('click', '.nearest .close', function () {
//         console.log(' Закрытие модального окна nearest');
//         $('.nearest__back').css('display', 'none');
//         $('body').removeClass('body-no-scroll');
//     })
//
//     /** Закрытие модального окна календаря */
//     $(document).on('click', '.close', function () {
//         console.log(' Закрытие модального окна календаря');
//         $('#schedule').css('display', 'none');
//     })
//
//     /** Закрытие модального окна календаря */
//     $(document).on('click', '.close', function () {
//         console.log(' Закрытие модального окна календаря');
//         $('#schedule').css('display', 'none');
//     })
//
//
//
//     $(document).on('click', '.column-days__item', function () {
//         $("html").removeClass("select-open-days");
//         // setTimeout(function() {
//         //     checkExistsTours();
//         // }, 200);
//     })
//
//     $(document).on('click', '.select-open-from_city_select', function () {
//         $("html").removeClass("select-open-from_city_select");
//         setTimeout(function() {
//             checkExistsTours();
//         }, 200);
//     })
//
//     $(document).on('click', '.select-open-to_city_select', function () {
//         $("html").removeClass("select-open-to_city_select");
//         setTimeout(function() {
//             checkExistsTours();
//         }, 200);
//     })
//
//     $(document).on('click', '.row-placement__item', function () {
//         $("html").removeClass("select-open-placement");
//     })
//
//     /** Выбор даты из календаря */
//     $(document).on('click', '.start_date', function () {
//         var full_date = $(this).data('full_date');
//
//         if (full_date) {
//             console.log('full_date', full_date);
//             $('#calendar-date').val(full_date);
//             $('#schedule').toggle();
//
//             if (document.querySelector('.column-date__day')) {
//                 let date = full_date.split('.');
//                 $('.column-date__day').html(date[0]);
//                 $('.column-date__mount').html(date[1]);
//                 $('.column-date__year').html(date[2]);
//             }
//         }
//
//         setDaysList(full_date);
//     });
//
//     /** Получение данных для календаря */
//     function getCalendarDate(prev, next) {
//
//         var prevParam = '';
//         if (prev) {
//             prevParam = '&prev=' + prev
//         }
//
//         var nextParam = '';
//         if (next) {
//             nextParam = '&next=' + next
//         }
//
//         $.ajax({
//                 url: '/calendar/get-days/',
//                 data: $('#tour').serialize() + prevParam + nextParam,
//                 dataType: 'json'
//             }
//         ).done(function (data) {
//             $('#calendar_days').html(data.html);
//             $('#schedule').show();
//
//             if (data.prev == true) {
//                 $('.prev').css('display', 'block');
//             } else {
//                 $('.prev').css('display', 'none');
//             }
//         });
//     }
//
//     /** Кнопка "Назад */
//     $(document).on('click', '.prev', function () {
//         var firstTh = $('.current_month_tbody tr:first');
//         var prev = firstTh.parent().find('td:first');
//
//         console.log('firstTh', prev.data('full_date'));
//         getCalendarDate(prev.data('full_date'), '');
//     });
//
//     /** Кнопка вперед */
//     $(document).on('click', '.next', function () {
//         var lastTh = $('.next_month_tbody tr:last');
//         var next = lastTh.parent().find('td:last');
//
//         console.log('lastTd', next.data('full_date'));
//         getCalendarDate('', next.data('full_date'));
//     });
//
//
//     function setDaysList(date)
//     {
//         getAvailableDays(date).then(function(response) {
//             if(response.length == 0) {
//                 findAndReplaceFirstTour(date)
//             } else  {
//                 setAvailableDays(response)
//             }
//         })
//     }
//
//
//     function getAvailableDays(date)
//     {
//         return $.ajax({
//             url: '/calendar/get-available-days-list/',
//             data: {date},
//             dataType: 'json'
//         });
//     }
//
//     function setAvailableDays(days)
//     {
//         console.log(days);
//         const columnDaysItems = document.querySelector('.column-days__items');
//         const selectedDaysElement = document.querySelector('#selectedDays');
//
//         columnDaysItems.innerHTML = '';
//
//         days.forEach((day, index) => {
//             const liElement = document.createElement('li');
//             liElement.classList.add('column-days__item', 'checkbox', 'checkbox--right');
//             liElement.innerHTML = `
//       <input data-search-input class="inp-hidden" type="radio" name="TourForm[number_of_nights]" ${index === 0 ? ' checked' : ''} value="${day}" data-value="${day}" id="${day}-days">
//       <div class="checkbox__content">${day} дней</div>
//       <label for="${day}-days"></label>
//     `;
//             columnDaysItems.appendChild(liElement);
//             if(index === 0){
//                 selectedDaysElement.textContent = day;
//             }
//         });
//     }
//
//     function setChosenDate(response)
//     {
//         // Отримання елементів для підстановки дати
//         var selectDay = document.getElementById('selectedDay');
//         var selectMonth = document.getElementById('selectedMonth');
//         var selectYear = document.getElementById('selectedYear');
//
//         // Розбиття рядка start_date на складові
//         var parts = response.start_date.split('-');
//         var year = parts[0];
//         var month = parts[1];
//         var day = parts[2];
//
//         // Підстановка значень у відповідні елементи
//         selectDay.innerText = day;
//         selectMonth.innerText = month;
//         selectYear.innerText = year;
//
//
//
//         // Checking the from_city radio button
//         $('input[name="TourForm[from_city]"][value="' + response.from_city_id + '"]').prop('checked', true);
//
//         // Отримання елементів для підстановки міста
//         var fromCityRadios = document.getElementsByName('TourForm[from_city]');
//
//         // Зняття попереднього виділення
//         fromCityRadios.forEach(function(radio) {
//             radio.checked = false;
//         });
//
//         // Підстановка вибраного міста
//         var selectedCityRadio = document.getElementById('from_city_' + response.from_city_id);
//         if (selectedCityRadio) {
//             selectedCityRadio.checked = true;
//         }
//
//         // Checking the from_city radio button
//         var selectedCityRadio = $('input[name="TourForm[from_city]"][value="' + response.from_city_id + '"]');
//         selectedCityRadio.prop('checked', true);
//
// // Updating the selected city text
//         var selectedCityText = selectedCityRadio.siblings('.checkbox__content').text();
//         $('.form-tour__columns .column-from_city_select__selected .data-selected_text_span').text(selectedCityText);
//         // Updating the selected city text within the button
//
//
//         var selectedToCityRadio = $('input[name="TourForm[to_city]"][value="' + response.to_city_id + '"]');
//         selectedToCityRadio.prop('checked', true);
//
// // Updating the selected city text
//         var selectedToCityText = selectedToCityRadio.siblings('.checkbox__content').text();
//         $('.form-tour__columns .column-to_city_select__selected .data-selected_text_span').text(selectedToCityText);
//         // Updating the selected city text within the button
//     }
//
//
//
//     function parseFullDateFromInput()
//     {
//         const day = $('.column-date__day').html();
//         const month = $('.column-date__mount').html();
//         const year = $('.column-date__year').html();
//
//         return day + '.' + month + '.' + year;
//     }
//
//     function findAndReplaceFirstTour(date)
//     {
//         getNearestTour(date).then(function(response) {
//             getAvailableDays(response.start_date).then(function(response) {
//                 setAvailableDays(response)
//
//             })
//             setChosenDate(response)
//         })
//     }
//
//     function getNearestTour(date)
//     {
//         return  $.ajax({
//             url: '/calendar/get-nearest-tour/',
//             data: {date},
//             dataType: 'json'
//         });
//     }
//
//     function checkExistsTours()
//     {
//         $.ajax({
//             url: '/calendar/check-exists-tours/',
//             data: $('#tour').serialize(),
//             dataType: 'json'
//         }).then(function(response) {
//             if (response.tourCount < 1) {
//                 if(response.nights.length < 1) {
//                     disableDays()
//                 } else {
//                     console.log(response.nights);
//
//                 }
//             } else {
//                 setAvailableDays(response.nights);
//                 showDays()
//             }
//         });
//     }
//
//     function disableDays()
//     {
//         $(".notFoundDays").show();
//         $(".notFoundDate").show();
//
//         $(".column-days__cont").hide();
//         $('[data-selected].column-days__selected').prop('disabled', true);
//
//         $(".column-date__cont").hide();
//         $('[data-selected].column-date__return').prop('disabled', true);
//     }
//
//     function showDays()
//     {
//         $(".notFoundDays").hide();
//         $(".notFoundDate").hide();
//
//         $(".column-days__cont").show();
//         $('[data-selected].column-days__selected').prop('disabled', false);
//
//         $(".column-date__cont").show();
//         $('[data-selected].column-date__return').prop('disabled', false);
//     }
//
//
// });
