$('.e-prevent-default').on('click', function(e) {
    e.preventDefault();
});

$('.start_manager_chat').on('click', function () {
    $.ajax(window.location.href, {
        success: function (data) {
            $('.start_manager_chat').remove();
            $('.start_message').html(data);
        }
    });
});

$('.nav-tabs .nav-link').on('click', function () {
    if ($(this).attr('data-key') == 'fix') {
        $('.field-package-agent_type_price input').val(1);
        $('.field-transfer-agent_type_price input').val(1);
        $('.field-visaview-agent_type_price input').val(1);
    }
    if ($(this).attr('data-key') == 'percent') {
        $('.field-package-agent_type_price input').val(0);
        $('.field-transfer-agent_type_price input').val(0);
        $('.field-visaview-agent_type_price input').val(0);
    }
});

$('.tour-excel-click-export-field').on('click', function () {
    $(this).removeClass('active');
    $('.tour-excel-click-import-field').addClass('active');
});

$('.tour-excel-click-import-field').on('click', function () {
    $('.tour-excel-import-field').click();
});

$('.accesses .access_input').on('click', function () {
    $.ajax({
        url: '/access/group',
        type: 'POST',
        data: {
            'AuthItemChild[parent]': $(this).data('parent'),
            'AuthItemChild[child]': $(this).data('child'),
            'isChecked': $(this).is(':checked')
        }, success: function () {
            location.reload();
        }
    });
});

$(document).ready(function () {

    function playAudio() {
        var audio = new Audio('/music/notif.mp3');
        audio.play();
    }

    function updateOrderCount(orderClass) {
        var $sum = $('.' + orderClass).text();
        var $total;

        if ($sum === null || $sum.trim() === '') {
            $total = 1;
        } else {
            $total = parseInt($sum, 10) + 1;
        }

        $('.' + orderClass).text($total);
    }

    function updateOrders(orderClass, count) {
        playAudio();
        updateOrderCount(orderClass);

        toastr.success('Добавлена новая заявка!');

        console.log('orderClass: ', orderClass);
        if (orderClass == 'tours_count'){
            localStorage.setItem("orders", count);
        } else if (orderClass == 'excursion_count'){
            localStorage.setItem("excursion_orders", count);
        } else if (orderClass == 'visa_count'){
            localStorage.setItem("visa_orders", count);
        } else if (orderClass == 'transfers_count'){
            localStorage.setItem("transfers_orders", count);
        } else if (orderClass == 'hotel_count'){
            localStorage.setItem("hotel_orders", count);
        }

    }

    function checkForNewRequests() {
        var orders = localStorage.getItem("orders");
        var excursionOrders = localStorage.getItem("excursion_orders");
        var transfersOrders = localStorage.getItem("transfers_orders");
        var visaOrders = localStorage.getItem("visa_orders");
        var hotelsOrders = localStorage.getItem("hotel_orders");

        $.ajax({
            url: '/tour-core/get-new-orders',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                /* Tour orders */
                var ordersCount = data.tourCount;
                if (orders !== null) {
                    if (ordersCount > orders) {
                        updateOrders('tours_count', ordersCount);
                    }
                } else {
                    localStorage.setItem("orders", ordersCount);
                }

                /* Excursion orders */
                var excursionOrdersCount = data.excursionOrdersCount;
                if (excursionOrders !== null) {
                    if (excursionOrdersCount > excursionOrders) {
                        updateOrders('excursion_count', excursionOrdersCount);
                    }
                } else {
                    localStorage.setItem("excursion_orders", excursionOrdersCount);
                }

                /* Transfers orders */
                var transfersCount = data.transfersCount;
                if (transfersOrders !== null) {
                    if (transfersCount > transfersOrders) {
                        updateOrders('transfers_count', transfersCount);
                    }
                } else {
                    localStorage.setItem("transfers_orders", transfersCount);
                }

                /* Visa orders */
                var visaOrdersCount = data.visaOrdersCount;
                if (visaOrders !== null) {
                    if (visaOrdersCount > visaOrders) {
                        updateOrders('visa_count', visaOrdersCount);
                    }
                } else {
                    localStorage.setItem("visa_orders", visaOrdersCount);
                }

                /* Hotel orders */
                var hotelOrdersCount = data.hotelOrdersCount;
                if (hotelsOrders !== null) {
                    if (hotelOrdersCount > hotelsOrders) {
                        updateOrders('hotel_count', hotelOrdersCount);
                    }
                } else {
                    localStorage.setItem("hotel_orders", hotelOrdersCount);
                }
            },
        });

    }

    if (!window.location.href.includes('/site/login')) {
        setInterval(checkForNewRequests, 5000);
    }
});



