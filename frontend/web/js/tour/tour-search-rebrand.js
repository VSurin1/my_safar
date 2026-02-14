$(document).ready(function () {
    $('.slider__main .main').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        prevArrow: $('.slider__arrow_left'),
        nextArrow: $('.slider__arrow_right'),
        fade: true,
        asNavFor: '.slider__additional'
    });

    $('.slider__additional').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        asNavFor: '.slider__main .main',
        focusOnSelect: true,
        arrows: false,
        centerMode: false
    });
});

function openPopup() {
    if (document.querySelector('.search-btn__more-tour')) {
        const openBtn = document.querySelector('.search-btn__more-tour');
        const popup = document.querySelector('.tour-popup');
        const closeBtn = popup.querySelector('.tour__close');

        openBtn.addEventListener('click', (e) => {
            e.preventDefault();
            popup.classList.add('active');
            document.querySelector('html').style.overflowY = 'hidden';
        });

        closeBtn.addEventListener('click', () => {
            popup.classList.remove('active');
            document.querySelector('html').style.overflowY = '';
        });

        popup.addEventListener('click', (e) => {
            if (e.target === popup) {
                popup.classList.remove('active');
            }
        });
    }
}

openPopup();

function showMoreDescription(block, btn, count) {
    if (document.querySelector(block && btn)) {
        const textElement = document.querySelector(block);
        const button = document.querySelector(btn);
        const fullText = textElement.textContent.trim();
        const shortText = fullText.slice(0, count) + '...';

        let isExpanded = false;

        textElement.textContent = shortText;

        button.addEventListener('click', () => {
            isExpanded = !isExpanded;
            textElement.textContent = isExpanded ? fullText : shortText;
            button.textContent = isExpanded ? 'Скрыть' : 'Показать больше';
        });
    }
}

showMoreDescription('.description-text', '.show-more-btn', 250);