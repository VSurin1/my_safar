$('#form-settings').on('beforeSubmit', function(event) {
    let telegramNumber = document.getElementById('usersettingsform-telegram').value.trim();
    let telegramNumberOld = document.getElementById('usersettingsform-telegram_old').value.trim();
    let telegramNumberId = document.getElementById('usersettingsform-telegram_id').value.trim();

    if (
        telegramNumber.length < 5
        || (telegramNumberId.length > 0 && telegramNumberOld === telegramNumber)
    ) {
        return;
    }

    if (localStorage.getItem('messenger_has_id')) {
        localStorage.removeItem('messenger_has_id');
        return true;
    } else {
        storeMessengerId({'type': 'telegram', 'number': telegramNumber});
    }

    showQrCode();

    return false;
});

setInterval(() => {
    let telegramNumber = document.getElementById('usersettingsform-telegram').value.trim();
    let telegramNumberOld = document.getElementById('usersettingsform-telegram_old').value.trim();
    let telegramNumberId = document.getElementById('usersettingsform-telegram_id').value.trim();

    if (
        telegramNumber.length < 5
        || (telegramNumberId.length > 0 && telegramNumberOld === telegramNumber)
    ) {
        return;
    }

    checkMessengerId('#form-settings', telegramNumber);
}, 3000);

function checkMessengerId(idForm, telegramNumber) {
    $.ajax({
        url: '/messaging-auth/show-messenger-id/',
        method: 'POST',
        dataType: 'json',
        data: {
            number: telegramNumber
        },
        success: function(response) {
            if (response.status) {
                localStorage.setItem('messenger_has_id', true);
                $(idForm).submit();
            } else {
                localStorage.removeItem('messenger_has_id');
            }
        },
    });
}

function storeMessengerId(data) {
    $.ajax({
        url: '/messaging-auth/store-messenger-id/',
        method: 'POST',
        dataType: 'json',
        data: {
            phone_number: data.number,
            messenger_type: data.type
        },
        success: function(response) {
            console.log(response);
        },
    });
}

function showQrCode() {
    const popup = document.querySelector('.activation-popup');
    const closeBtns = popup.querySelectorAll('.activation__close');
    const telegramBlocks = popup.querySelectorAll('.telegram');
    const whatsAppBlocks = popup.querySelectorAll('.whats-app');
    const qrContainer = popup.querySelector('.activation__qr_code .code');

    let userName = "";

    const legalNameInput = document.getElementById('agentcontact-legal_name');
    const firstNameInput = document.getElementById('usersettingsform-first_name');

    if (legalNameInput && legalNameInput.value.trim()) {
        userName = legalNameInput.value.trim();
    } else if (firstNameInput && firstNameInput.value.trim()) {
        userName = firstNameInput.value.trim();
    }

    userNameField = document.querySelector('.activation__main_name');
    telegramNumber = document.getElementById('usersettingsform-telegram').value.trim();
    whatsappNumber = document.getElementById('usersettingsform-whats_app').value.trim();

    if (telegramNumber) {
        contactType = 'telegram';
        contactValue = telegramNumber;

        telegramBlocks.forEach((telegram) => {
            telegram.style.display = 'inline-block';
        });

        whatsAppBlocks.forEach((whatsApp) => {
            whatsApp.style.display = 'none';
        });

    }

    if (!contactType || !contactValue) {
        return false;
    }

    const urlSite = 'http://' + window.location.hostname;

    let portNode = 2095;
    if (window.location.hostname == 'ourtest.wts.online') {
        portNode = 2086;
    }

    const redirectUrl = `${urlSite}:${portNode}/activate?type=${contactType}&number=${encodeURIComponent(contactValue)}`;
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(redirectUrl)}`;

    qrContainer.innerHTML = `<img src="${qrCodeUrl}" alt="QR Code">`;
    userNameField.innerHTML = userName;

    popup.classList.add('active');
    document.querySelector('html').style.overflowY = 'hidden';

    closeBtns.forEach((closeBtn) => {
        closeBtn.addEventListener('click', () => {
            popup.classList.remove('active');
            document.querySelector('html').style.overflowY = '';
        });
    });
}