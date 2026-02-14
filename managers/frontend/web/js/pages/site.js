$(function() {
    "use strict";

    $('.btnModalViewSiteView').on('click', function() {
        const siteId = $(this).data('id');

        $.ajax({
            url: '/site/view/?id=' + siteId,
            success: function(response) {
                $('#modalViewSiteView .modal-content-order-info').html(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});