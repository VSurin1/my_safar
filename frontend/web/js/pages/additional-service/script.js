$('.additional-service-button-add').click(function() {
    let serviceItem = $(this).closest('.additional-service-item');

    $(serviceItem).find('.additional-service-button-add')
        .removeClass('additional-service-green')
        .addClass('d-none');

    $(serviceItem).find('.additional-service-button-delete').removeClass('add-s-button-hide');

    $(serviceItem).find('.additional-service-form').css('display', 'flex');
    $(serviceItem).find('.add_service_is_submit').val('true');

    calcTour();
});

$('.additional-service-button-delete').click(function() {
    let serviceItem = $(this).closest('.additional-service-item');

    $(serviceItem).find('.additional-service-button-add')
        .removeClass('d-none')
        .addClass('additional-service-green');

    $(serviceItem).find('.additional-service-button-delete').addClass('add-s-button-hide');

    $(serviceItem).find('.additional-service-form').hide();
    $(serviceItem).find('.add_service_is_submit').val('false');

    calcTour();
});

function calcTour()
{
    let price = $('.price_product').data('price');

    let addServicePrice = 0;

    $('.additional-service-price').each(function() {
        let serviceItem = $(this).closest('.additional-service-item');
        if ($(serviceItem).find('.add_service_is_submit').val() == 'true') {
            let price = parseFloat($(this).data('price'));

            if (!isNaN(price)) {
                addServicePrice += price;
            }
        }
    });

    let priceProduct = price + addServicePrice;

    getConvertPrice(priceProduct)
        .then(function(result) {
            $('.price_product').html(result);
        })
        .catch(function(error) {
            console.error("Произошла ошибка:", error);
        });
}

function getConvertPrice(price)
{
    return new Promise(function(resolve, reject) {
        $.ajax({
            url: "/additional-service/convert-price/",
            method: "POST",
            data: {price: price},
            success: function(data){
                resolve(data.result);
            },
            error: function(xhr, status, error){
                reject(error);
            }
        });
    });
}

$(document).ready(function(){
    $(".owl-carousel").owlCarousel({
        items: 1,
        autoWidth: true,
        margin: 5,
        loop: true,
        nav: true,
        navText:[
            "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"800px\" height=\"800px\" viewBox=\"0 0 24 24\" fill=\"none\">\n" +
            "<path d=\"M14.2893 5.70708C13.8988 5.31655 13.2657 5.31655 12.8751 5.70708L7.98768 10.5993C7.20729 11.3805 7.2076 12.6463 7.98837 13.427L12.8787 18.3174C13.2693 18.7079 13.9024 18.7079 14.293 18.3174C14.6835 17.9269 14.6835 17.2937 14.293 16.9032L10.1073 12.7175C9.71678 12.327 9.71678 11.6939 10.1073 11.3033L14.2893 7.12129C14.6799 6.73077 14.6799 6.0976 14.2893 5.70708Z\" fill=\"#0F0F0F\"/>\n" +
            "</svg>",
            "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"800px\" height=\"800px\" viewBox=\"0 0 24 24\" fill=\"none\">\n" +
            "<path d=\"M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z\" fill=\"#0F0F0F\"/>\n" +
            "</svg>"
        ],
        dots: true,
    });

    $('.additional-service-slider .slider-item').on('click', function() {
        let additionalServiceItem = $(this).data('additional-service');

        GLightbox({
            selector: '.additional-service-slider .slider-item[data-additional-service="' + additionalServiceItem + '"] .additional-service-img',
            autoplayVideos: false,
            skin: 'tour-slider',
            loop: true,
        });
    });
});

function setPriceAdditionalServiceTrain(obj) {
    let price = $(obj).closest('.additional-service-item').find('.additional-service-price').data('value_price');
    price = parseFloat(price);
    let price_business = $(obj).closest('.additional-service-item').find('.additional-service-price').data('value_price_business');
    price_business = parseFloat(price_business);
    let price_result = 0;

    let serviceType = $(obj).closest('.additional-service-item').find('.additional-service_train-form-to select').val();
    let serviceTypeReturn = $(obj).closest('.additional-service-item').find('.additional-service_train-form-return select').val();

    if (serviceType === '0') {
        price_result += price_business;
    } else {
        price_result += price;
    }

    if ($('.checkbox_service_train_is_return').is(':checked')) {
        if (serviceTypeReturn === '0') {
            price_result += price_business;
        } else {
            price_result += price;
        }
    }

    $.ajax({
        url: '/user-transaction/convert-to-current-currency/',
        type: 'POST',
        data: {
            price: price_result,
            withSymbol: true
        },
        success: function(response) {
            $(obj).closest('.additional-service-item').find('.additional-service-price').html(response);
            $(obj).closest('.additional-service-item').find('.additional-service-button-delete').click();
            $(obj).closest('.additional-service-item').find('.additional-service-button-add').click();
        }
    });

    $(obj).closest('.additional-service-item').find('.additional-service-price').attr('data-price', price_result);
}

$('.checkbox_service_train_is_return').on('change', function() {
    if ($(this).is(':checked')) {
        $(this).closest('.additional-service-form').find('.additional-service_train-form-return').removeClass('not-active');
    } else {
        $(this).closest('.additional-service-form').find('.additional-service_train-form-return').addClass('not-active');
    }

    setPriceAdditionalServiceTrain(this);
});

$('.additional-service-select_service_train').on('change', function() {
    setPriceAdditionalServiceTrain(this);
});