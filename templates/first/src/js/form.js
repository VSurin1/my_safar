$(document).ready(function() {
    var observer = new MutationObserver(function(mutations) {
        console.log('mutations', mutations);

        mutations.forEach(function(mutation) {
            var $target = $(mutation.target);

            if ($target.hasClass('_active')) {
                $target.css('opacity', 1);

                $target.closest('form').find("._input-item").not($target).css('opacity', 0.3);
            } else {
                $target.closest('form').find("._input-item").css('opacity', 1);
            }
        });
    });

    var observerOptions = {
        attributes: true,
        attributeFilter: ['class']
    };

    $("form").each(function() {
        $(this).find("[data-select]._input-item, [data-avia-select]._input-item, #calendarVisa._input-item, #calendarContainer._input-item, #calendarTransfer._input-item").each(function() {
            observer.observe(this, observerOptions);
        });
    });
});
