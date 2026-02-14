/**
 * Постраничная навигация
 * */
function handlePaginationLinkClick(event) {
    event.preventDefault();

    const link = this.href;
    const regex = /page=(\d+)/;
    const match = link.match(regex);
    const pageValue = match ? match[1] : null;


    let id = pageValue,
        url = widgetPartnerSite_5ef9b197c865f + '/widget/tour/index/?page=' + id;

    getElement(url, '.widget', function (element) {
        document.querySelector('.widget-page-tour-index-content').innerHTML = element.innerHTML;
    });
}

const btnExcursionPaginationLink = document.querySelectorAll('.widget-page-tour-index-content .pagination .page-link');
btnExcursionPaginationLink.forEach(element => {
    element.addEventListener('click', handlePaginationLinkClick);
});

function handleViewLinkClick(event) {
    event.preventDefault();

    let adultstCount = $("input[name='TourForm[number_of_adults]']").val();
    let childrenCount = $("input[name='TourForm[number_of_children]']").val();
    let babyCount = $("input[name='TourForm[number_of_baby]']").val();

    let touristCount = Number(adultstCount) + Number(childrenCount) + Number(babyCount);
    let typeRoom = $('input[type="radio"][name="type_room"].widget-page-tour-index-filter-type-room:checked').val();
    let typeRoomTitle = $('input[type="radio"][name="type_room"].widget-page-tour-index-filter-type-room:checked').data('title');

    $.ajax({
        url: widgetPartnerSite_5ef9b197c865f + '/widget/tour/view/?id=' + this.dataset.id,
        method: 'POST',
        data: {
            touristCount: touristCount,
            typeRoom: typeRoom,
            typeRoomTitle: typeRoomTitle
        },
        success: function(response) {
            document.querySelector('.widgets-form-content').innerHTML = response;

            loadScripts(response, '.widgets-form-content');
        },
        error: function(xhr, status, error) {
            console.log(error);
        }
    });
}

/**
 * Фильтр по дням
 */
$(document).on('input', '.widget-page-tour-index-filter-night', function() {
    $('.tourNumberOfNights').val($(this).val());
    $('.data-search-input').val()
    $('.widgets-form-btn-search-tour').click();
})

/**
 * Фильтр для "Тип размещения"
 */
$(document).on('input', '.widget-page-tour-index-filter-type-room', function() {
    $('.tourFormTourType').val($(this).val());
    $('[data-search-input][name="tour_type"]').val($(this).data('title'));
    $('.widgets-form-btn-search-tour').click();
})

/**
 * Закрепляем обработчики событий
 **/
document.addEventListener('click', function(event) {
    if (event.target.matches('.widget-page-tour-index-content .pagination .page-link')) {
        handlePaginationLinkClick.call(event.target, event);
    }

    if (event.target.matches('.widget-page-tour-index-content .btn-tour-show-detail')) {
        handleViewLinkClick.call(event.target, event);
    }
});


