$(document).ready(function () {

    const myCheckbox = document.querySelector(".main-checkbox");
    const myButton = document.querySelector(".main-btn");
    const myText = document.querySelector(".main-p");

    if (myButton) {
        myButton.addEventListener("click", function (event) {
            if (event.target !== myCheckbox) {
                myCheckbox.checked = !myCheckbox.checked;
            }
        });
    }

    $(document).on('click', '.flight_switch', function () {
        var flight_switch = $(this);
        var isChecked = $(flight_switch).val();

        $.ajax({
                url: '/page/flight-switch/',
                data: {
                    flight_switch: isChecked
                },
                dataType: 'json'
            }
        ).done(function (data) {
            console.log(isChecked);
            if (isChecked == 'false') {
                $('.tabs-tour .column-from_city_select .data-selected_text_span').html('');
            }
        });
    });

});
