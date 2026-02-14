$(document).ready(function () {
    $('.items-search-form__numbers-spinner input').styler();

    $('#place-input').on('click', function (e) {
        e.stopPropagation();
    });

    var $placeDropdown = $('#place-dropdown');
    var $placeCountLabel = $('#place_count-label');
    var $childPlaceCountLabel = $('#child_place_count-label');

    $('#hotel').on('afterValidate', function (e, messages) {
        if (messages['hotelform-child_place_count'].length > 0 || messages['hotelform-place_count'].length > 0) {
            $placeDropdown.addClass('has-error');
        } else {
            $placeDropdown.removeClass('has-error');
        }
    });

    $('#hotelform-child_place_count').on('change', function () {
        var val = $(this).val();
        $childPlaceCountLabel.html(val);
    });

    $('#hotelform-place_count').on('change', function () {
        var val = $(this).val();
        $placeCountLabel.html(val);
    });
});