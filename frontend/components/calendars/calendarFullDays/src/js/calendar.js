/** Получение данных для календаря */
function getCalendarDate(name, prev, next) {
    var nameGet = 'name=' + name;

    var prevParam = '';
    if (prev) {
        prevParam = '&prev=' + prev
    }

    var nextParam = '';
    if (next) {
        nextParam = '&next=' + next
    }

    $.ajax({
            url: '/calendar/get-all-days/',
            data: nameGet + prevParam + nextParam,
            dataType: 'json'
        }
    ).done(function (data) {
        $('#calendar_days-' + name).html(data.html);
        $('#schedule-' + name).show();

        console.log('#schedule-' + name);

        if (data.prev == true) {
            $('.' + name + '-prev').css('display', 'block');
        } else {
            $('.' + name + '-prev').css('display', 'none');
        }
    });
}