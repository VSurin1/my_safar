$(document).ready(function () {
    $('#transferform-from_country').on('change', function () {
        var val = $(this).val();

        $.ajax({
            url: '/transfer/get-cities/',
            data: {id: val},
            dataType: 'json'
        }).done(function (data) {
            $('#transferform-from_city')
                .find('option')
                .remove()
                .end();

            $('#transferform-airport')
                .find('option')
                .remove()
                .end();

            $.each(data, function (val, txt) {
                $("#transferform-from_city").append($('<option>', {
                    value: val,
                    text: txt
                }));
            });

            $("#tourform-to_city").change();
        });
    });

    $('#transferform-from_city').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/transfer/get-airports/',
                data: {id: val},
                dataType: 'json'
            }
        ).done(function (data) {
            $('#transferform-airport')
                .find('option')
                .remove()
                .end();

            $.each(data, function (val, txt) {
                $("#transferform-airport").append($('<option>', {
                    value: val,
                    text: txt
                }));
            });

            $("#transferform-airport").change();
        });
    });
});