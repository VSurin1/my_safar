/**
 * Забронировать тур
 */
function handleOrder() {
    let obj = this;

    $(this).prop('disabled', true);

    let userFIO = document.querySelectorAll('.widget--user_fio');
    let userEmail = document.querySelectorAll('.widget--user_email');
    let userPhone = document.querySelectorAll('.widget--user_phone');
    let userGender = document.querySelectorAll('.widget--user_gender');
    let userPassportValidUntil = document.querySelectorAll('.widget--user_passport_valid_until');
    let userPassportSeries = document.querySelectorAll('.widget--user_passport_series');
    let userBirthday = document.querySelectorAll('.widget--user_birthday');
    let userPassport = document.querySelectorAll('.widget--passport');
    let userPhoto = document.querySelectorAll('.widget--user_photo');
    let userCitizenship = document.querySelectorAll('.widget--user_citizenship');
    let customerPhone = document.querySelectorAll('.widget--customer_phone');
    let customerEmail = document.querySelectorAll('.widget--customer_email');
    let customerLastName = document.querySelectorAll('.widget--customer_last_name');
    let customerName = document.querySelectorAll('.widget--customer_name');

    const formElements = [
        userFIO, userEmail, userPhone, userGender, userPassportValidUntil, userPassportSeries, userBirthday,
        userPassport, userPhoto, userCitizenship, customerPhone, customerEmail, customerLastName, customerName
    ];

    const isFormValid = validateForm(formElements);
    if (!isFormValid) {
        console.log('Ошибка валидации')
        return false;
    }

    var formData = new FormData();

    var widgetFormTouristsOrder = new FormData($(".widgetFormTouristsOrder")[0]);
    for (var pair of widgetFormTouristsOrder.entries()) {
        formData.append(pair[0], pair[1]);
    }

    var widgetFormCustomerOrder = new FormData($(".widgetFormCustomerOrder")[0]);
    for (var pair of widgetFormCustomerOrder.entries()) {
        formData.append(pair[0], pair[1]);
    }

    $.ajax({
        url: widgetPartnerSite_5ef9b197c865f + '/widget/tour/order/',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            alert('Заказ отправлен');

            $(obj).prop('disabled', false);

            setTimeout(function() {
                $('.widget-modal-window .close').click();
            }, 2000);
        },
        error: function(xhr, status, error) {
            console.log('Server response:', error);
            alert('Что-то пошло не так');

            $(obj).prop('disabled', false);
        }
    });
}

function validateAndHighlightField(field) {
    const value = field.value.trim();

    if (value === '') {
        field.classList.add('is-invalid');
        return true;
    } else {
        field.classList.remove('is-invalid');
        return false;
    }
}

function validateForm(formElements) {
    let isFormValid = true;

    formElements.forEach((turistForm) => {
        for (let element of turistForm) {
            if (validateAndHighlightField(element)) {
                isFormValid = false;
            }
        }
    })

    return isFormValid;
}

/**
 * Закрепляем обработчики событий
 **/
document.addEventListener('click', function(event) {
    if (event.target.matches('.widget-page-tour-view .btn-widget-page-tour-view-order')) {
        alert(123);
        handleOrder();
    }
});


