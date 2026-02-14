$(document).ready(function () {
    $('.items-search-form__numbers-spinner input').styler();

    var $dynamicFormWrapper = $(".dynamicform_wrapper");

    $dynamicFormWrapper.on("afterInsert", function () {
        var $items = $(this).find('.items-search-form__select-line');
        setNextFrom($items.eq($items.length - 2));
    });

    $dynamicFormWrapper.on('change', '.to', function () {
        setNextFrom($(this).parents('.items-search-form__select-line'));
    });

    function setNextFrom($currentItem) {
        var val = $currentItem.find('.to').val();
        var $nextItem = $currentItem.next('.items-search-form__select-line');
        var $nextFrom = $nextItem.find('.from');
        var nexVal = $nextFrom.val();
        if (nexVal === undefined || nexVal === "") {
            $nextFrom.val(val).trigger('change');
        }
    }
});

function prettifyTravelTime(sec) {
    var time = secToTime(sec);
    return time[0] + ' ч. ' + time[1] + 'мин.';
}

function prettifyDepartureTime(sec) {
    var time = secToTime(sec);
    return time[0] + ':' + time[1];
}

function secToTime(sec) {
    var h = sec / 3600 ^ 0;
    var m = (sec - h * 3600) / 60 ^ 0;
    var s = sec - h * 3600 - m * 60;
    return [
        (h < 10 ? "0" + h : h),
        (m < 10 ? "0" + m : m),
    ];
}