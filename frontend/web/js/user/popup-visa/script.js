$(document).ready(function () {
    $('#basic-1').on('click', '.btn__more-order-visa', function () {
        let orderId = $(this).closest('tr').data('id');

        $.ajax({
            type: "POST",
            data: {
                orderId: orderId
            },
            url: '/user/modal-order-visa/',
            success: function (response) {
                $('.bd-example-modal-lg .modal-content').html(response);
            }
        });
    });
});

$(document).ready(function () {
    $('#other-table').on('click', '.btn__more-order-visa', function () {
        let orderId = $(this).closest('tr').data('id');

        $.ajax({
            type: "POST",
            data: {
                orderId: orderId
            },
            url: '/user/modal-order-visa/',
            success: function (response) {
                $('.bd-example-modal-lg .modal-content').html(response);
            }
        });
    });
});