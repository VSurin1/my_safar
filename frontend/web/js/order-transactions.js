$(document).on('click', '.btn-open-order-transactions', function() {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');
    let backdrop = $('<div class="modal-backdrop"></div>');

    $('body').append(backdrop);

    backdrop.addClass('fade').addClass('show');

    $.ajax({
        url: `/order-transactions/get-transactions/?orderId=${order_id}&orderType=${order_type}`,
        dataType: 'json',
        success: function(data) {
            $('#model-order-transactions').html(data.view);
        },
    });
});



$('body').on('click', '#model-order-transactions .btn-close', function () {
    $('body').find('.modal-backdrop').remove();
    $('#model-order-transactions').html('');
});

