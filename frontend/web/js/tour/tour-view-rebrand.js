function tourTabs() {
    if (document.querySelector('.tabs__button') && document.querySelector('.tabs__content')) {
        const tabButtons = document.querySelectorAll('.tabs__button');
        const tabContents = document.querySelectorAll('.tabs__content');

        tabButtons.forEach((button, index) => {
            button.addEventListener('click', () => {
                tabButtons.forEach(btn => btn.classList.remove('tabs__button_active'));
                tabContents.forEach(content => content.classList.remove('tabs__content_active'));

                button.classList.add('tabs__button_active');
                tabContents[index].classList.add('tabs__content_active');
            });
        });

        tabButtons[0].add('tabs__button_active');
        tabContents[0].add('tabs__content_active');
    }
}

tourTabs();
