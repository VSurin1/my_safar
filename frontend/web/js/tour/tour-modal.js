$(document).on('click', '.btn__open-more-tours-options', function(e) {
    e.preventDefault();
    let tourID = $(this).data('id');
    let opacityItem = $('.body-substrate');

    $.ajax({
        url: '/tour/tour-options-modal/',
        type: 'GET',
        data: { id: tourID },
        success: function(data) {
            opacityItem.addClass('active');
            $('#modal-options').html(data);
        },
    });
});

$(document).on('click', '#modal-options .btn-close', function () {
    let opacityItem = $('.body-substrate');
    opacityItem.removeClass('active');
    $('#modal-options').html('');
});