$(document).ready(function () {

    $(document).on('click', '.excursionBtn', function () {
        console.log('some');
    });

    $(document).on('click', '#closeExcursionPopup', function () {
        console.log('some');

        $('.excursion-popup').removeClass('active');
        return false;
    });

    /** Calendar */
    function getCalendarDate(prev, next) {

        var excursion_id = $('#excursion_id').val();

        $.ajax({
                url: '/excursion/get-calendar-days/',
                data: {
                    excursion_id: excursion_id,
                    prev: prev,
                    next: next
                },
                dataType: 'json'
            }
        ).done(function (data) {
            $('#calendar_days').html(data.html);
            $('#schedule').show();

            /* if (data.prev == true) {
                $('.prev').css('display', 'block');
            } else {
                $('.prev').css('display', 'none');
            } */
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
    $(document).on('click', '.next', function () {
        var lastTh = $('.next_month_tbody tr:last');
        var next = lastTh.parent().find('td:last');

        console.log('lastTd', next.data('full_date'));
        getCalendarDate('', next.data('full_date'));
        
    });

    getCalendarDate();


    $(document).on('click', '.excursion_date', function () {

        var excursion_id = $('#excursion_id').val();
        var date = $(this).data('full_date');

        $.ajax({
            url: '/excursion/get-excursion/',
            data: {
                excursion_id: excursion_id,
                date: date,
            },
            dataType: 'json',
            success: function (response) {
                $('#excursion_input_id').val(response.excursion.id);
                $('#excursion_input_date').val(response.date);

                $('#excursion_date').text(response.date);
                $('#excursion_image').attr('src', response.excursion_image);
                $('#excursion_name').text(response.excursion.title);
                $('#excursion_price').text(response.price);

                $('.excursion-popup').addClass('active');
                $('body').css('overflow', 'hidden');
                return false;
            }
        });


    });




});