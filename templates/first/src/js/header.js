(() => {
    "use strict";
    function isWebp() {
        function testWebP(callback) {
            let webP = new Image;
            webP.onload = webP.onerror = function() {
                callback(webP.height == 2);
            };
            webP.src = "data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA";
        }
        testWebP((function(support) {
            let className = support === true ? "webp" : "no-webp";
            document.documentElement.classList.add(className);
        }));
    }
    let _slideUp = (target, duration = 500, showmore = 0) => {
        if (!target.classList.contains("_slide")) {
            target.classList.add("_slide");
            target.style.transitionProperty = "height, margin, padding";
            target.style.transitionDuration = duration + "ms";
            target.style.height = `${target.offsetHeight}px`;
            target.offsetHeight;
            target.style.overflow = "hidden";
            target.style.height = showmore ? `${showmore}px` : `0px`;
            target.style.paddingTop = 0;
            target.style.paddingBottom = 0;
            target.style.marginTop = 0;
            target.style.marginBottom = 0;
            window.setTimeout((() => {
                target.hidden = !showmore ? true : false;
                !showmore ? target.style.removeProperty("height") : null;
                target.style.removeProperty("padding-top");
                target.style.removeProperty("padding-bottom");
                target.style.removeProperty("margin-top");
                target.style.removeProperty("margin-bottom");
                !showmore ? target.style.removeProperty("overflow") : null;
                target.style.removeProperty("transition-duration");
                target.style.removeProperty("transition-property");
                target.classList.remove("_slide");
                document.dispatchEvent(new CustomEvent("slideUpDone", {
                    detail: {
                        target
                    }
                }));
            }), duration);
        }
    };
    let _slideDown = (target, duration = 500, showmore = 0) => {
        if (!target.classList.contains("_slide")) {
            target.classList.add("_slide");
            target.hidden = target.hidden ? false : null;
            showmore ? target.style.removeProperty("height") : null;
            let height = target.offsetHeight;
            target.style.overflow = "hidden";
            target.style.height = showmore ? `${showmore}px` : `0px`;
            target.style.paddingTop = 0;
            target.style.paddingBottom = 0;
            target.style.marginTop = 0;
            target.style.marginBottom = 0;
            target.offsetHeight;
            target.style.transitionProperty = "height, margin, padding";
            target.style.transitionDuration = duration + "ms";
            target.style.height = height + "px";
            target.style.removeProperty("padding-top");
            target.style.removeProperty("padding-bottom");
            target.style.removeProperty("margin-top");
            target.style.removeProperty("margin-bottom");
            window.setTimeout((() => {
                target.style.removeProperty("height");
                target.style.removeProperty("overflow");
                target.style.removeProperty("transition-duration");
                target.style.removeProperty("transition-property");
                target.classList.remove("_slide");
                document.dispatchEvent(new CustomEvent("slideDownDone", {
                    detail: {
                        target
                    }
                }));
            }), duration);
        }
    };
    let _slideToggle = (target, duration = 500) => {
        if (target.hidden) return _slideDown(target, duration); else return _slideUp(target, duration);
    };
    function spollers() {
        const spollersArray = document.querySelectorAll("[data-spollers]");
        if (spollersArray.length > 0) {
            const spollersRegular = Array.from(spollersArray).filter((function(item, index, self) {
                return !item.dataset.spollers.split(",")[0];
            }));
            if (spollersRegular.length) initSpollers(spollersRegular);
            let mdQueriesArray = dataMediaQueries(spollersArray, "spollers");
            if (mdQueriesArray && mdQueriesArray.length) mdQueriesArray.forEach((mdQueriesItem => {
                mdQueriesItem.matchMedia.addEventListener("change", (function() {
                    initSpollers(mdQueriesItem.itemsArray, mdQueriesItem.matchMedia);
                }));
                initSpollers(mdQueriesItem.itemsArray, mdQueriesItem.matchMedia);
            }));
            function initSpollers(spollersArray, matchMedia = false) {
                spollersArray.forEach((spollersBlock => {
                    spollersBlock = matchMedia ? spollersBlock.item : spollersBlock;
                    if (matchMedia.matches || !matchMedia) {
                        spollersBlock.classList.add("_spoller-init");
                        initSpollerBody(spollersBlock);
                        spollersBlock.addEventListener("click", setSpollerAction);
                    } else {
                        spollersBlock.classList.remove("_spoller-init");
                        initSpollerBody(spollersBlock, false);
                        spollersBlock.removeEventListener("click", setSpollerAction);
                    }
                }));
            }
            function initSpollerBody(spollersBlock, hideSpollerBody = true) {
                let spollerTitles = spollersBlock.querySelectorAll("[data-spoller]");
                if (spollerTitles.length) {
                    spollerTitles = Array.from(spollerTitles).filter((item => item.closest("[data-spollers]") === spollersBlock));
                    spollerTitles.forEach((spollerTitle => {
                        if (hideSpollerBody) {
                            spollerTitle.removeAttribute("tabindex");
                            if (!spollerTitle.classList.contains("_spoller-active")) spollerTitle.nextElementSibling.hidden = true;
                        } else {
                            spollerTitle.setAttribute("tabindex", "-1");
                            spollerTitle.nextElementSibling.hidden = false;
                        }
                    }));
                }
            }
            function setSpollerAction(e) {
                const el = e.target;
                if (el.closest("[data-spoller]")) {
                    const spollerTitle = el.closest("[data-spoller]");
                    const spollersBlock = spollerTitle.closest("[data-spollers]");
                    const oneSpoller = spollersBlock.hasAttribute("data-one-spoller");
                    const spollerSpeed = spollersBlock.dataset.spollersSpeed ? parseInt(spollersBlock.dataset.spollersSpeed) : 500;
                    if (!spollersBlock.querySelectorAll("._slide").length) {
                        if (oneSpoller && !spollerTitle.classList.contains("_spoller-active")) hideSpollersBody(spollersBlock);
                        spollerTitle.classList.toggle("_spoller-active");
                        _slideToggle(spollerTitle.nextElementSibling, spollerSpeed);
                    }
                    e.preventDefault();
                }
            }
            function hideSpollersBody(spollersBlock) {
                const spollerActiveTitle = spollersBlock.querySelector("[data-spoller]._spoller-active");
                const spollerSpeed = spollersBlock.dataset.spollersSpeed ? parseInt(spollersBlock.dataset.spollersSpeed) : 500;
                if (spollerActiveTitle && !spollersBlock.querySelectorAll("._slide").length) {
                    spollerActiveTitle.classList.remove("_spoller-active");
                    _slideUp(spollerActiveTitle.nextElementSibling, spollerSpeed);
                }
            }
            const spollersClose = document.querySelectorAll("[data-spoller-close]");
            if (spollersClose.length) document.addEventListener("click", (function(e) {
                const el = e.target;
                if (!el.closest("[data-spollers]")) spollersClose.forEach((spollerClose => {
                    const spollersBlock = spollerClose.closest("[data-spollers]");
                    const spollerSpeed = spollersBlock.dataset.spollersSpeed ? parseInt(spollersBlock.dataset.spollersSpeed) : 500;
                    spollerClose.classList.remove("_spoller-active");
                    _slideUp(spollerClose.nextElementSibling, spollerSpeed);
                }));
            }));
        }
    }

    function uniqArray(array) {
        return array.filter((function(item, index, self) {
            return self.indexOf(item) === index;
        }));
    }

    function dataMediaQueries(array, dataSetValue) {
        const media = Array.from(array).filter((function(item, index, self) {
            if (item.dataset[dataSetValue]) return item.dataset[dataSetValue].split(",")[0];
        }));
        if (media.length) {
            const breakpointsArray = [];
            media.forEach((item => {
                const params = item.dataset[dataSetValue];
                const breakpoint = {};
                const paramsArray = params.split(",");
                breakpoint.value = paramsArray[0];
                breakpoint.type = paramsArray[1] ? paramsArray[1].trim() : "max";
                breakpoint.item = item;
                breakpointsArray.push(breakpoint);
            }));
            let mdQueries = breakpointsArray.map((function(item) {
                return "(" + item.type + "-width: " + item.value + "px)," + item.value + "," + item.type;
            }));
            mdQueries = uniqArray(mdQueries);
            const mdQueriesArray = [];
            if (mdQueries.length) {
                mdQueries.forEach((breakpoint => {
                    const paramsArray = breakpoint.split(",");
                    const mediaBreakpoint = paramsArray[1];
                    const mediaType = paramsArray[2];
                    const matchMedia = window.matchMedia(paramsArray[0]);
                    const itemsArray = breakpointsArray.filter((function(item) {
                        if (item.value === mediaBreakpoint && item.type === mediaType) return true;
                    }));
                    mdQueriesArray.push({
                        itemsArray,
                        matchMedia
                    });
                }));
                return mdQueriesArray;
            }
        }
    }
    const userAuthorized = document.querySelector(".user-authorized");
    const infoUser = document.querySelector(".info-user");
    function showInfoUser() {
        infoUser.classList.add("_open-user");
    }
    function hideInfoUser() {
        if(infoUser) {
            infoUser.classList.remove("_open-user");
        }

    }
    console.log(userAuthorized);
    if(userAuthorized) {
        userAuthorized.addEventListener("click", (function(event) {
            if (event.target.closest(".user-authorized")) if (infoUser.classList.contains("_open-user")) hideInfoUser(); else showInfoUser(); else hideInfoUser();
        }));
    }

    document.addEventListener("click", (function(event) {
        if (!event.target.closest(".user-authorized") && !event.target.closest(".info-user")) hideInfoUser();
    }));
    
    const script_button = document.querySelector(".actions-header__button");
    const exitButton = document.querySelector(".aside__exit");
    const aside = document.querySelector("aside");
    script_button.addEventListener("click", (() => {
        toggleAside();
    }));
    exitButton.addEventListener("click", (() => {
        toggleAside();
    }));
    document.addEventListener("click", (event => {
        const target = event.target;
        if (!script_button.contains(target) && !exitButton.contains(target) && aside.classList.contains("_open-aside") && !aside.contains(target)) toggleAside();
    }));
    function toggleAside() {

        var body = document.body;
        if (body.style.overflow === 'hidden') {
            body.style.overflow = 'auto'; // Змінити на 'auto', якщо вже 'hidden'
        } else {
            body.style.overflow = 'hidden'; // Змінити на 'hidden', якщо вже 'auto' або інше значення
        }

        aside.classList.toggle("_open-aside");
        document.documentElement.classList.toggle("_open-aside");
    }
    const menuButton = document.querySelector(".menu__button");
    const menuBody = document.querySelector(".menu__body");
    const menuExit = document.querySelector(".menu__exit");
    menuButton.addEventListener("click", (() => {
        menuBody.classList.toggle("_menu-open");
    }));
    menuExit.addEventListener("click", (() => {
        menuBody.classList.remove("_menu-open");
    }));
    document.addEventListener("click", (event => {
        const target = event.target;
        if (!menuButton.contains(target) && !menuBody.contains(target)) menuBody.classList.remove("_menu-open");
    }));
    isWebp();
    spollers();
})();

$('.no-user-authorized__avatar').on('click', function () {
    closePopups(this);
    $('.popup-form-registry').addClass('active');
    return false;
})

function closePopups(obj) {
    $(obj).closest('.popupBack').removeClass('active');
    $('.header__box .close').click();
}

try {
    const btnNearest = document.querySelector('.information-header__button-calendar'),
        blockNear = document.querySelector('.nearest__back');

    btnNearest.addEventListener('click', (e) => {
        e.preventDefault();
        blockNear.style.display = 'flex';
        $('body').addClass('body-no-scroll');
    });
} catch (e) {

}

// Get references to the popup and buttons
const popupCall = document.getElementById('popupCall');
const openButtonPopupCall = document.getElementById('openPopupCallButton');
const closeButtonPopupCall = document.getElementById('closePopupCallButton');

// Function to open the popup
function openPopupCall() {
    if (popupCall) {
        popupCall.style.display = 'block';
    }
}

// Function to close the popup
function closePopupCall() {
    if (popupCall) {
        popupCall.style.display = 'none';
    }
}

// Attach click event listeners to the buttons
if (openButtonPopupCall) {
    openButtonPopupCall.addEventListener('click', openPopupCall);
}
if (closeButtonPopupCall) {
    closeButtonPopupCall.addEventListener('click', closePopupCall);
}

$(document).ready(function() {
    $('.button__city').click(function() {
        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
        } else {
            $('.button__city').removeClass('active');
            $(this).addClass('active');
        }
    });
});

$(document).ready(function() {
    $('.button__order-call').click(function() {
        $('#callback_content .call-button').click();
    });
});

$(document).ready(function(){
    $(".main__page-slider.owl-carousel").owlCarousel({
        items: 1,
        lazyLoad:true,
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
        autoplay:true,
        autoplayTimeout:10000,
    });
});

//First hotel slider in Main Page
$(document).ready(function(){
    $(".reccomended-hotels__slider-first.owl-carousel").owlCarousel({
        items: 1,
        lazyLoad:true,
        loop: true,
        dots: false,
        nav: true,
        mouseDrag: false,
        touchDrag: false,
        navText:[
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M7.5 1L1 9L7.5 17.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>",
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M0.5 17L7 9L0.5 0.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>"
        ]
    });
});

//Second hotel slider in Main Page
$(document).ready(function(){
    $(".reccomended-hotels__slider-second.owl-carousel").owlCarousel({
        items: 3,
        lazyLoad:true,
        margin: 12,
        loop: true,
        dots: false,
        nav: true,
        startPosition: 1,
        mouseDrag: false,
        touchDrag: false,
        navText:[
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M7.5 1L1 9L7.5 17.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>",
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M0.5 17L7 9L0.5 0.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>"
        ],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
            },
            440:{
                items:2,
            },
            680:{
                items:3,
            },
        }
    });

    $(document).on('click', '.reccomended-hotels__slider-second .owl-next', function () {
        $(document).find('.reccomended-hotels__slider-first .owl-next').trigger('click');
    });

    $(document).on('click', '.reccomended-hotels__slider-second .owl-prev', function () {
        $(document).find('.reccomended-hotels__slider-first .owl-prev').trigger('click');
    });
});

//Tour slider in Main Page
$(document).ready(function(){
    $(".recommended-tours__slider.owl-carousel").owlCarousel({
        items: 3,
        lazyLoad:true,
        margin: 25,
        loop: true,
        dots: false,
        nav: true,
        navText:[
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M7.5 1L1 9L7.5 17.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>",
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M0.5 17L7 9L0.5 0.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>"
        ],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
            },
            680:{
                items:2,
            },
            992:{
                items:3,
            },
        }
    });
});

/* Calendar functions */
$(document).ready(function(){
    let gridOverlayPlugin = {
        id: 'gridOverlayPlugin',
        afterDatasetsDraw(chart, args, options) {
            let {ctx, chartArea, scales} = chart;
            let yAxis = scales.y;

            ctx.save();
            ctx.strokeStyle = options.color || '#ccc';
            ctx.setLineDash(options.dash || [5, 5]);
            ctx.lineWidth = options.lineWidth || 1;

            yAxis.ticks.forEach((_, i) => {
                let y = yAxis.getPixelForTick(i);
                ctx.beginPath();
                ctx.moveTo(chartArea.left, y);
                ctx.lineTo(chartArea.right, y);
                ctx.stroke();
            });

            ctx.restore();
        }
    };

    function createMonthLabelPlugin(monthRanges) {
        return {
            id: 'monthLabelPlugin',
            afterDraw(chart) {
                let { ctx, chartArea, scales } = chart;
                let xAxis = scales.x;

                ctx.save();
                ctx.font = 'bold 14px sans-serif';
                ctx.fillStyle = '#666';
                ctx.textAlign = 'center';

                monthRanges.forEach(range => {
                    let xFrom = xAxis.getPixelForTick(range.from);
                    let xTo = xAxis.getPixelForTick(range.to);
                    let x = (xFrom + xTo) / 2;
                    let y = chartArea.bottom + 50;

                    ctx.fillText(range.label, x, y);
                });

                ctx.restore();
            }
        };
    }

    function renderCalendarChart(response) {
        let container = document.querySelector('.price-calendar-block__chart');
        container.style.display = 'block';
        container.innerHTML = '<canvas id="calendarChart"></canvas>';
        let ctx = document.getElementById('calendarChart').getContext('2d');

        function formatPriceNumber(value) {
            const numberValue = typeof value === 'string' ? Number(value) : value;
            if (!Number.isFinite(numberValue)) return '';
            return numberValue.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2,
            });
        }

        function formatPriceText(value) {
            const formatted = formatPriceNumber(value);
            return formatted ? `От $${formatted}` : '';
        }

        let monthLabelPlugin = createMonthLabelPlugin(response.monthRanges);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: response.labels,
                datasets: [{
                    data: response.prices,
                    backgroundColor: '#dfb466',
                    hoverBackgroundColor: '#999999',
                    borderRadius: 6,
                    barPercentage: 0.6,
                    categoryPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => {
                                const formatted = formatPriceNumber(value);
                                if (!formatted) return '';
                                return Number(value) === 0 ? `$${formatted}` : `От $${formatted}`;
                            }
                        },
                        grid: {
                            color: '#ccc',
                            borderDash: [5, 5]
                        },
                        border: {
                            dash: [5, 5]
                        }
                    },
                    x: {
                        grid: { display: false },
                        border: { dash: [5, 5] }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        callbacks: {
                            title: () => '',
                            label: function(context) {
                                let name = response.tourNames?.[context.dataIndex] || '';
                                let price = response.prices?.[context.dataIndex];

                                let priceText = price !== undefined ? formatPriceText(price) : '';
                                return [name, priceText];
                            }
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    intersect: true
                },
                onClick: (event, elements) => {
                    if (elements.length > 0) {
                        let index = elements[0].index;
                        let url = response.links?.[index];
                        if (url) window.open(url, '_blank');
                    }
                },
                layout: {
                    padding: { bottom: 30 }
                }
            },
            plugins: [gridOverlayPlugin, monthLabelPlugin]
        });
    }

    $(document).on('change', '.tour-form__cities-from', function (e) {
        e.preventDefault();
        let cityFromId = $(this).val();
        $(this).parent().find('#calendarInputCityFromId').val(cityFromId);

        $.ajax({
            method: 'post',
            url: '/site/render-low-price-calendar/',
            data: {
                city_from_id: cityFromId,
            },
            success: renderCalendarChart
        });
    });
});

//Transfer slider in Main Page
$(document).ready(function(){
    $(".recommended-transfers__slider.owl-carousel").owlCarousel({
        items: 3,
        lazyLoad:true,
        margin: 25,
        loop: true,
        dots: false,
        nav: true,
        navText:[
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M7.5 1L1 9L7.5 17.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>",
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M0.5 17L7 9L0.5 0.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>"
        ],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
            },
            680:{
                items:2,
            },
            992:{
                items:3,
            },
        }
    });
});

//Visa slider in Main Page
$(document).ready(function(){
    $(".recommended-visa__slider.owl-carousel").owlCarousel({
        items: 3,
        lazyLoad:true,
        margin: 25,
        loop: true,
        dots: false,
        nav: true,
        navText:[
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M7.5 1L1 9L7.5 17.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>",
            "<svg width=\"8\" height=\"18\" viewBox=\"0 0 8 18\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
            "<path d=\"M0.5 17L7 9L0.5 0.5\" stroke=\"#DBDBDB\"/>\n" +
            "</svg>"
        ],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
            },
            680:{
                items:2,
            },
            992:{
                items:3,
            },
        }
    });
});

//Transfer Slider With Main Page (Click event)
$(document).on('click', '.recommended-transfers__slider-item', function (e) {
    e.preventDefault();

    $('html, body').animate({
        scrollTop: $('.header').offset().top
    }, 1000);
});

//Visa Slider With Main Page (Click event)
$(document).on('click', '.recommended-visa__slider-item', function (e) {
    e.preventDefault();

    $('html, body').animate({
        scrollTop: $('.header').offset().top
    }, 1000);
});

//Render Calendar After Load Main Page
$(document).ready(function () {
    let departureSelect = $('.tour-form__cities-from');
    let firstDepartureVal = departureSelect.find('option').first().val();

    departureSelect.val(firstDepartureVal).trigger('change');
});

//Calculate Peoples Count
$(document).ready(function () {
    $(document).on('click', '.form-tour .row-tourists__quantity .quantity__button_minus, .form-tour .row-tourists__quantity .quantity__button_plus', function () {
        let items = $('.form-tour .row-tourists .row-tourists__item');
        let count = 0;
        let spanPeopleCount = $('.form-tour .adults.counter span');

        setTimeout(function () {
            items.each(function () {
                let item = $(this).find('.quantity__input input');
                let countItem = parseInt(item.val(), 10);
                console.log(countItem);

                if (!isNaN(countItem)) {
                    count += countItem;
                }
            });

            spanPeopleCount.text(count);
        }, 100);
    });
});

function getCookieValue(cookieName) {
const name = cookieName + "=";
const decodedCookie = decodeURIComponent(document.cookie);
const cookieArray = decodedCookie.split(';');

for (let i = 0; i < cookieArray.length; i++) {
    let cookie = cookieArray[i].trim();
    if (cookie.indexOf(name) === 0) {
    return cookie.substring(name.length, cookie.length);
    }
}

return null;
}
  
const myCookieValue = getCookieValue("googtrans");
if (myCookieValue !== null) {
    const parts = myCookieValue.split('/');
    if (parts.length >= 3) {
        const secondPart = parts[2] + '-language';
        document.body.classList.add(secondPart);
    }
}
  
$(document).ready(function () {
    $(".custom-tab").on("click", function () {
        $(".custom-tab").removeClass("active");
        $(".custom-tab-content").removeClass("active");

        var tab = $(this).attr("data-tab");
        $(this).addClass("active");
        $("#" + tab).addClass("active");

    });

});
