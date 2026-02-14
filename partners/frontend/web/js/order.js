$(function() {
    "use strict";

    $('.btnModalViewOrderView').on('click', function() {
        const id = $(this).data('id');

        $.ajax({
            url: '/order/view/?id=' + id,
            success: function(response) {
                $('#modalViewOrderView .modal-content-order-info').html(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});