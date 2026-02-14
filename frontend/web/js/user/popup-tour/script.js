$(document).ready(function () {
    $('#basic-1').on('click', '.btn__more-order', function (e) {
        e.preventDefault();

        let orderId = $(this).closest('tr').data('id');

        $.ajax({
            type: "POST",
            data: {
                orderId: orderId
            },
            url: '/user/modal-order/',
            success: function (response) {
                $('.bd-example-modal-lg .modal-content').html(response);
            }
        });
    });
});

$(document).ready(function () {
    $(document).on('click', '.add-documents__button', function (e) {
        e.preventDefault();

        $('.modal-header--order, .modal-body--order').css('opacity', '0.2');

        let touristId = $(this).parent().find('table').data('id');

        $.ajax({
            url: `/user/modal-add-documents/?touristId=${touristId}`,
            dataType: 'json',
            success: function (data) {
                $('#add-documents__form').html(data.view);
            }
        });
    });

    $(document).on('click', '#add-documents__form .btn-close-modal-add-documents-form', function () {
        $('#add-documents__form').html('');
        $('.modal-header--order, .modal-body--order').css('opacity', '1');
    });

    $(document).on('submit', '#form__add-documents-tourist', function(e){
        e.preventDefault();

        let touristId = $(this).data('tourist-id');
        let formData = new FormData(this);

        $.ajax({
            url: `/user/update-tourist-docs/?touristId=${touristId}`,
            type: 'post',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {

            },
        });

        return false;
    });
});

// Edit tourist
$(document).ready(function () {
    $(document).on('click', '.edit-tourist__button', function (e) {
        e.preventDefault();

        let touristId = $(this).parent().find('table').data('id');

        $('.modal-header--order, .modal-body--order').css('opacity', '0.2');

        $.ajax({
            url: `/user/modal-edit-tourist/?touristId=${touristId}`,
            dataType: 'json',
            success: function (data) {
                $('#edit-tourist__form').html(data.view);
            }
        });
    });

    $(document).on('click', '#edit-tourist__form .btn-close-modal-edit-tourist-form', function () {
        $('#edit-tourist__form').html('');
        $('.modal-header--order, .modal-body--order').css('opacity', '1');
    });

    $(document).on('submit', '#form__edit-tourist', function(e){
        e.preventDefault();

        let touristId = $(this).data('tourist-id');
        let formData = new FormData(this);

        $.ajax({
            url: `/user/update-tourist/?touristId=${touristId}`,
            type: 'post',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
            },
        });

        return false;
    });
});