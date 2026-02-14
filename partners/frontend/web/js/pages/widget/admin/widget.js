$(function() {
    "use strict";

    $('.btnModalViewWidgetView').on('click', function() {
        const tourCoreId = $(this).data('id');

        $.ajax({
            url: '/widget/admin/view/?id=' + tourCoreId,
            success: function(response) {
                $('#modalViewWidgetView .modal-content-order-info').html(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });

    $(document).on('click', '.btn-widget-copy-code', function() {
        let code = $(".widget-text-code").text();
        window.navigator.clipboard.writeText(code);
    });
});