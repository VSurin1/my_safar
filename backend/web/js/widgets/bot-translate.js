function setupBotTranslate() {
    const selectors = {
        chat: '.bot-translate',
        btn: '.bot-translate-button',
        btnScroll: '.bot-translate .navigation__link',
        close: '.bot-translate .navigation__close',
        blockToScroll: '.bot-translate .bot__body .statistic__massages',
    };

    const elements = Object.fromEntries(
        Object.entries(selectors).map(([key, selector]) => [key, document.querySelector(selector)])
    );

    if (!elements.chat) return;

    const localStorageKey = 'chatTranslate';
    const {chat, btn, btnScroll, close, blockToScroll} = elements;

    const showChat = () => {
        chat.classList.add('bot-translate-show');
        btn.classList.remove('bot-translate-button-show');
        localStorage.removeItem(localStorageKey);
    };

    const hideChat = () => {
        chat.classList.remove('bot-translate-show');
        btn.classList.add('bot-translate-button-show');
        localStorage.setItem(localStorageKey, 'hide');
    };

    if (localStorage.getItem(localStorageKey)) {
        hideChat();
    }

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        btn.classList.remove('bot-translate-button-show');
        setTimeout(showChat, 850);
    });

    btnScroll.addEventListener('click', (e) => {
        const startPosition = blockToScroll.scrollTop;
        animateScroll(startPosition, 0, blockToScroll);
    });

    close.addEventListener('click', (e) => {
        hideChat();
    });
}

setupBotTranslate();

function animateScroll(start, end, element) {
    const duration = 300;
    const startTime = performance.now();

    function scrollStep(timestamp) {
        const currentTime = timestamp - startTime;
        const scrollPosition = easeInOut(currentTime, start, end - start, duration);
        element.scrollTop = scrollPosition;
        if (currentTime < duration) {
            window.requestAnimationFrame(scrollStep);
        }
    }

    function easeInOut(t, b, c, d) {
        t /= d / 2;
        if (t < 1) return c / 2 * t * t + b;
        t--;
        return -c / 2 * (t * (t - 2) - 1) + b;
    }

    window.requestAnimationFrame(scrollStep);
}


setInterval(function() {
    $(document).ready(function () {
        $.ajax({
            url: '/translate/translate/',
            type: 'post',
            success: function (data) {
                $('.statistic__massages').html(data.messages);

                if (data.action == 'show') {
                    $('.bot-success-button').hide();
                    $('.bot-in-progress-button').show();

                    if (
                        !$('.bot-translate').hasClass('bot-translate-show')
                        && !$('.bot-translate-button').hasClass('bot-translate-button-show')
                    ) {
                        $('.bot-translate').addClass('bot-translate-show');
                    }

                    const blockToScroll = document.querySelector('.bot-translate .bot__body .statistic__massages');
                    console.log('blockToScroll.', blockToScroll);

                    const startPosition = blockToScroll.scrollTop;
                    animateScroll(startPosition, 0, blockToScroll);
                } else {
                    $('.bot-in-progress-button').hide();
                    $('.bot-success-button').show();

                    setTimeout(function() {
                        $('.bot-translate').removeClass('bot-translate-show');
                        $('.bot-translate-button').removeClass('bot-translate-button-show');
                    }, 5000);
                }
            }
        });
    });
}, 5000);