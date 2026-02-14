$(document).ready(function () {
    $('#visaorderform-country_id').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/visa/get-views-visa/',
                data: {id: val},
                dataType: 'json'
            }
        ).done(function (data) {
            $('#visaorderform-visa_view_id')
                .find('option')
                .remove()
                .end();

            $.each(data, function (val, txt) {
                $("#visaorderform-visa_view_id").append($('<option>', {
                    value: val,
                    text: txt
                }));
            });
        });
    });
});