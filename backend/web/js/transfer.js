function initTransfer(hotels, airports, stations) {
    let $transferForm = $('#transfer');
    let $dynamicFormWrapper = $(".dynamicform_wrapper");

    $transferForm.on('change', '.transfer-type', function () {
        let val = parseInt($(this).val());
        let $stationDropdown = $(this).parents('.item').find('.station');
        let data;
        switch (val) {
            case 0:
                data = airports;
                break;
            case 1:
                data = hotels;
                break;
            case 2:
                data = stations;
                break;
            default:
                data = [];
        }

        $stationDropdown.find('option:not(:first)').remove();
        for (let key in data) {
            $stationDropdown.append(new Option(data[key], key, false, false));
        }
        $stationDropdown.val(null).trigger('change');
    });

    $dynamicFormWrapper.on("afterInsert", function () {
        $dynamicFormWrapper.find('.item').last().find('.station option:not(:first)').remove();
    });
}