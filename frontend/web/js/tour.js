(function () {
    $('#place-input').on('click', function (e) {
        e.stopPropagation();
    });

    var $placeDropdown = $('#place-dropdown');
    var $placeCountLabel = $('#number_of_adults-label');
    var $childPlaceCountLabel = $('#number_of_children-label');
    var $babyPlaceCountLabel = $('#number_of_baby-label');
    var max_peoples = $('#tourform-number_of_adults').attr('max');

    $('#tour').on('afterValidate', function (e, messages) {
        if ( (messages['tourform-number_of_adults'] != undefined && messages['tourform-number_of_adults'].length > 0)
            || (messages['tourform-number_of_children'] != undefined) && messages['tourform-number_of_children'].length > 0) {
            $placeDropdown.addClass('has-error');
        } else {
            $placeDropdown.removeClass('has-error');
        }
    });
    $('#tourform-number_of_adults').on('change', function () {
        let adults = $('#tourform-number_of_adults').val();
        let children = $('#tourform-number_of_children').val();

        let peoples = Number(adults) + Number(children);
        let max_people = max_peoples;
        if (max_peoples != undefined && peoples > max_people) {
            let res = max_people - children;
            $('#tourform-number_of_adults').val(String(res));
        }

        var val = $(this).val();
        $placeCountLabel.html(val);
    });

    $('#tourform-number_of_children').on('change', function () {
        let adults = $('#tourform-number_of_adults').val();
        let children = $('#tourform-number_of_children').val();

        let peoples = Number(adults) + Number(children);
        let max_people = max_peoples;
        if (max_peoples != undefined && peoples > max_people) {
            let res = max_people - adults;
            $('#tourform-number_of_children').val(String(res));
        }

        var val = $(this).val();
        $childPlaceCountLabel.html(val);
    });

    $('#tourform-number_of_baby').on('change', function () {
        var val = $(this).val();
        $babyPlaceCountLabel.html(val);
    });

    $('#tourform-from_country').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/tour/get-cities/',
                data: {id: val},
                dataType: 'json',
            }
        )
        .done(function (data) {
            $('#tourform-from_city')
                .find('option')
                .remove()
                .end();

            $.each(data, function (val, txt) {
                $("#tourform-from_city").append($('<option>', {
                    value: val,
                    text: txt
                }));
            });

            $("#tourform-from_city").change();
            getCalendarDate();
        });
    });

    $('#tourform-country').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/tour/get-arrival-cities/',
                data: {id: val},
                dataType: 'json',
            }
        )
            .done(function (data) {
                $('#tourform-to_city')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-to_city").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-to_city").change();
                getCalendarDate();
            });
    });

    $('#tourform-to_city').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/tour/get-hotels/',
                data: {id: val},
                dataType: 'json',
            }
        )
            .done(function (data) {
                $('#tourform-hotel')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-hotel").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-hotel").change();
                getCalendarDate();
            });
    });

    $('#tourform-hotel').on('change', function () {
        var val = $(this).val();
        $.ajax({
                url: '/tour/get-transfer-type/',
                data: {id: val},
                dataType: 'json',
            }
        )
            .done(function (data) {
                $('#tourform-transfer_type')
                    .find('option')
                    .remove()
                    .end();

                $.each(data, function (val, txt) {
                    $("#tourform-transfer_type").append($('<option>', {
                        value: val,
                        text: txt
                    }));
                });

                $("#tourform-transfer_type").change();
                getCalendarDate();
            });
    });

    $('#tourform-transfer_type').on('change', function() {
        getCalendarDate();
    });

    $('#tourform-number_of_nights').on('change', function () {
        getCalendarDate();
    });

    $('#tourform-types_room').on('change', function () {
        getCalendarDate();
    });

    $('#tourform-from_city').on('change', function () {
        getCalendarDate();
    });

    function getCalendarDate() {
        $.ajax({
                url: '/tour/get-date-tours/',
                data: $('#tour').serialize(),
                dataType: 'json'
            }
        ) .done(function (data) {
            let result = JSON.stringify(data);
            $('#list_date_tour_for_calendar_script').html('<script>var list_date_tour_for_calendar = '+result+';</script>');
            if ($('.input-date__calendar').is(':visible')) {
                $('.input-date__calendar').trigger('click');
            }
        });
    }

});