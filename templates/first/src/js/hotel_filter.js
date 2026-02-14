$(document).ready(function () {

    function updateCities(cities, items, item_id) {
        if (cities) {
            $('.' + items).css('display', 'none');
            cities.forEach(function (city) {
                $('#' + item_id + city.city_id).css('display', 'block');
            });
        } else {
            $('.city_item').css('display', 'none');
        }
    }

    function formData() {

        var city = $('#hotel_city_search').val();

        var data = {
            city: city,
        };

        return data;
    }

    function request() {

        var data = formData();

        $.ajax({
            method: 'post',
            url: '/filter/hotel-form/',
            dataType: "json",
            data: data,
            success: function (response) {
                var cities = response.cities;

                if (cities.length === 0) {
                    $('#hotel_city_error').css('display', 'block');
                } else {
                    $('#hotel_city_error').css('display', 'none');
                }
                updateCities(cities, 'hotel_city_item', 'hotel_city_');
            }
        });

    }

    /** Місто готелів */
    $(document).on('keyup', '#hotel_city_search', function (e) {
        e.preventDefault();

        request();
    });

    $(document).on('click', '.hotel_city_input', function () {
        var id = $(this).data('id');

        $('.hotelCity').val(id);

        request();
    });

    $(document).on('change', '.hotelDate', function (){
        var date = $(this).val();
        if (date !== 0){
            $('#hotel_date_error').css('display', 'block');
        } else {
            $('#hotel_date_error').css('display', 'none');
            $('#hotels').submit();
        }
    })

    /** Кнопка форми */
    $(document).on('click', '#hotel_form_btn', function (e) {
        e.preventDefault();

        var cities = $('.hotelCity').val();
        if (cities == 0) {
            $('#hotel_city_error').css('display', 'block');
        } else {
            $('#hotel_city_error').css('display', 'none');
            $('#hotels').submit();
        }
    });


});