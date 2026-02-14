$(document).on('click', '.btn-open-documents', function() {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');
    let backdrop = $('<div class="modal-backdrop"></div>');

    $('body').append(backdrop);

    backdrop.addClass('fade').addClass('show');

    $.ajax({
        url: `/userDocs/user-docs/get-documents/?orderId=${order_id}&orderType=${order_type}`,
        dataType: 'json',
        success: function(data) {
            $('#model-documents').html(data.view);
        },
    });
});

$(document).on('click', '#model-documents .btn-close-modal-documents', function () {
    $('body').find('.modal-backdrop').remove();
    $('#model-documents').html('');
});

$(document).on('click', '.btn-open-form-documents', function () {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');

    $.ajax({
        url: `/userDocs/user-docs/get-form-documents/?orderId=${order_id}&orderType=${order_type}`,
        dataType: 'json',
        success: function(data) {
            $('#model-form-documents').html(data.view);
        },
    });
});

$(document).on('click', '#model-form-documents .btn-close-modal-documents-form', function () {
    $('#model-form-documents').html('');
});

$(document).ready(function(){
    $(document).on('submit', '#user-docs__form', function(e){
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: '/userDocs/user-docs/create/',
            method: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    $('#model-documents').html(response.view);  // Replace 'your-container-id' with the actual ID of the container to update
                } else {
                    // Handle errors if needed
                }
            },
        });

        return false;
    });
});