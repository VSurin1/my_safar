let excursion_id = document.querySelector('#excursion_id').value;

try {
    function updateCalendarDays(excursion_id, prev, next) {
        var prevParam = '';
        if (prev) {
            prevParam = '&prev=' + prev
        }

        var nextParam = '';
        if (next) {
            nextParam = '&next=' + next
        }

        const url = `${widgetPartnerSite_5ef9b197c865f}/widget/excursion/get-calendar-days/?excursion_id=${excursion_id}${prevParam}${nextParam}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                // Update the DOM with the received data
                document.getElementById('calendar_days').innerHTML = data.html;

                if (data.prev) {
                    document.querySelector('.prev').style.display = 'block';
                } else {
                    document.querySelector('.prev').style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
    updateCalendarDays(excursion_id);
} catch (e) {

}

/** Кнопка вперед */
function handleCalendarNextClick() {
    let lastTr = document.querySelector('.next_month_tbody tr:last-child');
    let next = lastTr.querySelector('td:last-child');
    updateCalendarDays(excursion_id, '', next.dataset.full_date);
}

/** Кнопка назад */
function handleCalendarPrevClick() {
    let firstTr = document.querySelector('.next_month_tbody tr:first-child');
    let prev = firstTr.querySelector('td:first-child');
    updateCalendarDays(excursion_id, prev.dataset.full_date, '');
}


/** Выбор даты */
function handleCalendarDataClick() {
    let id = document.querySelector('#excursion_id').value,
        date = this.dataset.full_date;

    let url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/checkout/?id=' + id + '&date=' + date;

    getElement(url, '.widget', function (element) {
        document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
    });
}

/**
 * Закрепляем обработчики событий
 **/
document.addEventListener('click', function(event) {
    if (event.target.matches('.widget-view-page .next')) {
        handleCalendarNextClick.call(event.target, event);
    }

    if (event.target.matches('.widget-view-page .prev')) {
        handleCalendarPrevClick.call(event.target, event);
    }

    if (event.target.matches('.widget-view-page .cell-day')) {
        handleCalendarDataClick.call(event.target, event);
    }
});