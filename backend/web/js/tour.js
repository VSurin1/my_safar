$(document).ready(function () {
    let $startDateInput = $('#tour-startdate');
    let $dateInputs = $('.dep-date');
    let $flightInputs = $('.flight-place');

    $startDateInput.on('change', function () {

        let val = $(this).val();
        let startDate = moment(val, "DD.MM.YYYY", true);

        if (startDate.isValid()) {
            // Update date field
            $dateInputs.each(function () {
                let localeDate = startDate.clone();
                let newVal = localeDate.add($(this).attr('data-r-date-in-day'), 'd').format('DD.MM.YYYY');
                if ($(this).prop("tagName") === 'INPUT') {
                    $(this).val(newVal);
                } else {
                    $(this).html(newVal);
                }
            });

            // Load flights 2 dropdown
            let param = $('meta[name=csrf-param]').attr("content");
            let token = $('meta[name=csrf-token]').attr("content");
            let data = {};
            data[param] = token;
            data['start-date'] = val;
            $.ajax({
                url: $(this).attr("data-url"),
                type: 'POST',
                data: data,
                dataType: 'json',
                beforeSend: function (jqXHR) {
                    $flightInputs.find('option[selected]').removeAttr('selected');
                    $flightInputs.val('').attr('disabled', 'disabled').html('');
                    $flightInputs.next().find('.select2-selection__rendered').addClass('kv-loading');
                    $flightInputs.html('<option id="">Загрузка ...</option>');
                },
                success: function (response, textStatus, jqXHR) {
                    $flightInputs.html('');
                    $flightInputs.each(function (index) {
                        let $_this = $(this);
                        $.each(response[index], function (index, value) {
                            $_this.append(new Option(value.name, value.id, false, false));
                        });
                        if (response[index].length > 0) {
                            $_this.attr('disabled', false);
                            $_this.prepend('<option id="" disabled="disabled" selected="selected">' + $_this.attr('data-placeholder') + '<option>');
                        } else {
                            $flightInputs.html('<option id="" disabled="disabled" selected="selected">Подходящий рейс не найден.<option>');
                            $_this.attr('disabled', true);
                        }
                        $_this.trigger('change');
                    });
                    $flightInputs.next().find('.select2-selection__rendered').removeClass('kv-loading');
                }
            });

        }

    });

});

