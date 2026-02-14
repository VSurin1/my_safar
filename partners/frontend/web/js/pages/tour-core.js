$(function() {
    "use strict";

    $('.btnModalViewTourCoreView').on('click', function() {
        const tourCoreId = $(this).data('id');

        $.ajax({
            url: '/tour-core/view/?id=' + tourCoreId,
            success: function(response) {
                $('#modalViewTourCoreView .modal-content-order-info').html(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});