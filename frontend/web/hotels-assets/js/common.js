(function ($) {
    "use strict";

    $('.search-form__input_cities').on('click', function() {
        $(this).addClass('_active');
    });

    $('.search-form__input_peoples').on('click', function() {
        $(this).addClass('_active');
    });

    $('.quantity__button_minus').on('click', function() {
        const input = $(this).closest(".quantity").find('input');
        if (!input) {
            console.error("Missing input element");
            return;
        }
        let value = parseInt($(input).val());
        if (value < 1) {
            return;
        }
        value = value - 1;

        $(input).val(value);

        const quantityValue = $(input).data('quantity-value');

        $('[data-quantity-render="'+quantityValue+'"]').text(value);
    });

    $('.quantity__button_plus').on('click', function() {
        const input = $(this).closest(".quantity").find('input');
        if (!input) {
            console.error("Missing input element");
            return;
        }
        let value = parseInt($(input).val());

        value = value + 1;

        $(input).val(value);

        const quantityValue = $(input).data('quantity-value');

        $('[data-quantity-render="'+quantityValue+'"]').text(value);
    });
})(jQuery);