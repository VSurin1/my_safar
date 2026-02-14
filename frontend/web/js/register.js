$(document).ready(function() {
    function checkMessengerId(classButton, telegramNumber) {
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
                    $(classButton).click();
                } else {
                    localStorage.removeItem('messenger_has_id');
                }
            },
        });
    }

    setInterval(() => {
        let telegramNumber = document.getElementById('signupuserform-telegram').value.trim();
        let telegramNumberAgent = document.getElementById('signupagentform-telegram').value.trim();

        if ($('[data-name="agent-block"]').css('display') === 'block') {
            if (telegramNumberAgent.length < 5) {
                return;
            }

            checkMessengerId('#form-signup-agent .btn__registry', telegramNumberAgent);
        } else {
            if (telegramNumber.length < 5) {
                return;
            }

            checkMessengerId('#form-signup .btn__registry', telegramNumber);
        }
    }, 3000);

    $('#form-signup-agent').on('beforeSubmit', function(event) {
        let checkboxAgentOffert = $('#checkbox__registry-agent-offert');
        let checkboxAgentRulesUsingSite = $('#checkbox__registry-agent-rules-using-site');
        let checkboxAgentPersonalData = $('#checkbox__registry-agent-personal-data');
        let agentRulesUsingSiteError = $('.chose__block_agent .checkbox__rules-using-site-body .checkbox__agent-rules-using-site-error');
        let agentOffertError = $('.chose__block_agent .checkbox__offert-body .checkbox__agent-offert-error');
        let agentPersonalDataError = $('.chose__block_agent .checkbox__personal-data-body .checkbox__registry-agent-personal-data-error');

        if (checkboxAgentOffert.is(':checked') && checkboxAgentPersonalData.is(':checked') && checkboxAgentRulesUsingSite.is(':checked')) {
            agentOffertError.text('');
            agentPersonalDataError.text('');

            if (localStorage.getItem('messenger_has_id')) {
                localStorage.removeItem('messenger_has_id');
                return true;
            }
        } else {
            if (!checkboxAgentOffert.is(':checked')) {
                agentOffertError.text(translations['Это поле обязательное']);
            }
            if (!checkboxAgentPersonalData.is(':checked')) {
                agentPersonalDataError.text(translations['Это поле обязательное']);
            }
            if (!checkboxAgentRulesUsingSite.is(':checked')) {
                agentRulesUsingSiteError.text(translations['Это поле обязательное']);
            }
            return false;
        }

        let telegramNumber = document.getElementById('signupagentform-telegram').value.trim();

        storeMessengerId({'type': 'telegram', 'number': telegramNumber});

        showQrCode();

        return false;
    });

    $('#form-signup').on('beforeSubmit', function(event) {
        let checkboxOffert = $('#checkbox__registry-offert');
        let checkboxRulesUsingSite = $('#checkbox__registry-rules-using-site');
        let checkboxPersonalData = $('#checkbox__registry-personal-data');
        let rulesUsingSiteError = $('.chose__block_user .checkbox__rules-using-site-body .checkbox__rules-using-site-error');
        let offertaError = $('.chose__block_user .checkbox__offert-body .checkbox__offert-error');
        let personalDataError = $('.chose__block_user .checkbox__personal-data-body .checkbox__registry-personal-data-error');

        if (checkboxOffert.is(':checked') && checkboxPersonalData.is(':checked') && checkboxRulesUsingSite.is(':checked')) {
            offertaError.text('');
            personalDataError.text('');

            if (localStorage.getItem('messenger_has_id')) {
                localStorage.removeItem('messenger_has_id');
                return true;
            }
        } else {
            if (!checkboxOffert.is(':checked')) {
                offertaError.text(translations['Это поле обязательное']);
            }
            if (!checkboxPersonalData.is(':checked')) {
                personalDataError.text(translations['Это поле обязательное']);
            }
            if (!checkboxRulesUsingSite.is(':checked')) {
                rulesUsingSiteError.text(translations['Это поле обязательное']);
            }
            return false;
        }

        let telegramNumber = document.getElementById('signupuserform-telegram').value.trim();

        storeMessengerId({'type': 'telegram', 'number': telegramNumber});

        showQrCode();

        return false;
    });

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

        let userName = '';
        let userNameField = '';
        let telegramNumber = '';
        let whatsappNumber = '';

        if ($('[data-name="agent-block"]').css('display') === 'block') {
            userName = document.getElementById('signupagentform-legal_name').value.trim();
            userNameField = document.querySelector('.activation__main_name');
            telegramNumber = document.getElementById('signupagentform-telegram').value.trim();
            whatsappNumber = document.getElementById('signupagentform-whats_app').value.trim();
        } else {
            userName = document.getElementById('signupuserform-first_name').value.trim();
            userNameField = document.querySelector('.activation__main_name');
            telegramNumber = document.getElementById('signupuserform-telegram').value.trim();
            whatsappNumber = document.getElementById('signupuserform-whats_app').value.trim();
        }

        if (telegramNumber) {
            contactType = 'telegram';
            contactValue = telegramNumber;

            telegramBlocks.forEach((telegram) => {
                telegram.style.display = 'inline-block';
            });

            whatsAppBlocks.forEach((whatsApp) => {
                whatsApp.style.display = 'none';
            });

        } else if (whatsappNumber && false) {
            contactType = 'whatsapp';
            contactValue = whatsappNumber;

            whatsAppBlocks.forEach((whatsApp) => {
                whatsApp.style.display = 'inline-block';
            });

            telegramBlocks.forEach((telegram) => {
                telegram.style.display = 'none';
            });
        }

        if (!contactType || !contactValue) {
            return false;
        }

        const urlSite = 'http://' + window.location.hostname;

        let portNode = 2095;
        if (window.location.hostname == 'umrahconnect.online') {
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
});

