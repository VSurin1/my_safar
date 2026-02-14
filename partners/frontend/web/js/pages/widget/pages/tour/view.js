/**
 * Загрузить страницу заказа тура
 */
function handleCheckoutLinkClick(event) {
    event.preventDefault();

    let adultstCount = $("input[name='TourForm[number_of_adults]']").val();
    let childrenCount = $("input[name='TourForm[number_of_children]']").val();
    let babyCount = $("input[name='TourForm[number_of_baby]']").val();

    let touristCount = Number(adultstCount) + Number(childrenCount) + Number(babyCount);
    let typeRoom = $('input[type="hidden"][name="type_room"]').val();
    let typeRoomTitle = $('input[type="hidden"][name="type_room"]').data('title');

    $.ajax({
        url: widgetPartnerSite_5ef9b197c865f + '/widget/tour/checkout/?id=' + this.dataset.id,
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
 * Закрепляем обработчики событий
 **/
document.addEventListener('click', function(event) {
    if (event.target.matches('.widget-page-tour-index-content .btn-tour-checkout')) {
        handleCheckoutLinkClick.call(event.target, event);
    }
});


