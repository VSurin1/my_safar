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
    function functions_getHash() {
        if (location.hash) return location.hash.replace("#", "");
    }
    function setHash(hash) {
        hash = hash ? `#${hash}` : window.location.href.split("#")[0];
        history.pushState("", "", hash);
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
    let bodyLockStatus = true;
    let bodyLockToggle = (delay = 500) => {
        if (document.documentElement.classList.contains("lock")) bodyUnlock(delay); else bodyLock(delay);
    };
    let bodyUnlock = (delay = 500) => {
        let body = document.querySelector("body");
        if (bodyLockStatus) {
            let lock_padding = document.querySelectorAll("[data-lp]");
            setTimeout((() => {
                for (let index = 0; index < lock_padding.length; index++) {
                    const el = lock_padding[index];
                    el.style.paddingRight = "0px";
                }
                body.style.paddingRight = "0px";
                document.documentElement.classList.remove("lock");
            }), delay);
            bodyLockStatus = false;
            setTimeout((function() {
                bodyLockStatus = true;
            }), delay);
        }
    };
    let bodyLock = (delay = 500) => {
        let body = document.querySelector("body");
        if (bodyLockStatus) {
            let lock_padding = document.querySelectorAll("[data-lp]");
            for (let index = 0; index < lock_padding.length; index++) {
                const el = lock_padding[index];
                el.style.paddingRight = window.innerWidth - document.querySelector(".wrapper").offsetWidth + "px";
            }
            body.style.paddingRight = window.innerWidth - document.querySelector(".wrapper").offsetWidth + "px";
            document.documentElement.classList.add("lock");
            bodyLockStatus = false;
            setTimeout((function() {
                bodyLockStatus = true;
            }), delay);
        }
    };
    function tabs() {
        const tabs = document.querySelectorAll("[data-tabs]");
        let tabsActiveHash = [];
        if (tabs.length > 0) {
            const hash = functions_getHash();
            if (hash && hash.startsWith("tab-")) tabsActiveHash = hash.replace("tab-", "").split("-");
            tabs.forEach(((tabsBlock, index) => {
                tabsBlock.classList.add("_tab-init");
                tabsBlock.setAttribute("data-tabs-index", index);
                tabsBlock.addEventListener("click", setTabsAction);
                initTabs(tabsBlock);
            }));
            let mdQueriesArray = dataMediaQueries(tabs, "tabs");
            if (mdQueriesArray && mdQueriesArray.length) mdQueriesArray.forEach((mdQueriesItem => {
                mdQueriesItem.matchMedia.addEventListener("change", (function() {
                    setTitlePosition(mdQueriesItem.itemsArray, mdQueriesItem.matchMedia);
                }));
                setTitlePosition(mdQueriesItem.itemsArray, mdQueriesItem.matchMedia);
            }));
        }
        function setTitlePosition(tabsMediaArray, matchMedia) {
            tabsMediaArray.forEach((tabsMediaItem => {
                tabsMediaItem = tabsMediaItem.item;
                let tabsTitles = tabsMediaItem.querySelector("[data-tabs-titles]");
                let tabsTitleItems = tabsMediaItem.querySelectorAll("[data-tabs-title]");
                let tabsContent = tabsMediaItem.querySelector("[data-tabs-body]");
                let tabsContentItems = tabsMediaItem.querySelectorAll("[data-tabs-item]");
                tabsTitleItems = Array.from(tabsTitleItems).filter((item => item.closest("[data-tabs]") === tabsMediaItem));
                tabsContentItems = Array.from(tabsContentItems).filter((item => item.closest("[data-tabs]") === tabsMediaItem));
                tabsContentItems.forEach(((tabsContentItem, index) => {
                    if (matchMedia.matches) {
                        tabsContent.append(tabsTitleItems[index]);
                        tabsContent.append(tabsContentItem);
                        tabsMediaItem.classList.add("_tab-spoller");
                    } else {
                        tabsTitles.append(tabsTitleItems[index]);
                        tabsMediaItem.classList.remove("_tab-spoller");
                    }
                }));
            }));
        }
        function initTabs(tabsBlock) {
            let tabsTitles = tabsBlock.querySelectorAll("[data-tabs-titles]>*");
            let tabsContent = tabsBlock.querySelectorAll("[data-tabs-body]>*");
            const tabsBlockIndex = tabsBlock.dataset.tabsIndex;
            const tabsActiveHashBlock = tabsActiveHash[0] == tabsBlockIndex;
            if (tabsActiveHashBlock) {
                const tabsActiveTitle = tabsBlock.querySelector("[data-tabs-titles]>._tab-active");
                tabsActiveTitle ? tabsActiveTitle.classList.remove("_tab-active") : null;
            }
            if (tabsContent.length) {
                tabsContent = Array.from(tabsContent).filter((item => item.closest("[data-tabs]") === tabsBlock));
                tabsTitles = Array.from(tabsTitles).filter((item => item.closest("[data-tabs]") === tabsBlock));
                tabsContent.forEach(((tabsContentItem, index) => {
                    tabsTitles[index].setAttribute("data-tabs-title", "");
                    tabsContentItem.setAttribute("data-tabs-item", "");
                    if (tabsActiveHashBlock && index == tabsActiveHash[1]) tabsTitles[index].classList.add("_tab-active");
                    tabsContentItem.hidden = !tabsTitles[index].classList.contains("_tab-active");
                }));
            }
        }
        function setTabsStatus(tabsBlock) {
            let tabsTitles = tabsBlock.querySelectorAll("[data-tabs-title]");
            let tabsContent = tabsBlock.querySelectorAll("[data-tabs-item]");
            const tabsBlockIndex = tabsBlock.dataset.tabsIndex;
            function isTabsAnamate(tabsBlock) {
                if (tabsBlock.hasAttribute("data-tabs-animate")) return tabsBlock.dataset.tabsAnimate > 0 ? Number(tabsBlock.dataset.tabsAnimate) : 500;
            }
            const tabsBlockAnimate = isTabsAnamate(tabsBlock);
            if (tabsContent.length > 0) {
                const isHash = tabsBlock.hasAttribute("data-tabs-hash");
                tabsContent = Array.from(tabsContent).filter((item => item.closest("[data-tabs]") === tabsBlock));
                tabsTitles = Array.from(tabsTitles).filter((item => item.closest("[data-tabs]") === tabsBlock));
                tabsContent.forEach(((tabsContentItem, index) => {
                    if (tabsTitles[index].classList.contains("_tab-active")) {
                        if (tabsBlockAnimate) _slideDown(tabsContentItem, tabsBlockAnimate); else tabsContentItem.hidden = false;
                        if (isHash && !tabsContentItem.closest(".popup")) setHash(`tab-${tabsBlockIndex}-${index}`);
                    } else if (tabsBlockAnimate) _slideUp(tabsContentItem, tabsBlockAnimate); else tabsContentItem.hidden = true;
                }));
            }
        }
        function setTabsAction(e) {
            const el = e.target;
            if (el.closest("[data-tabs-title]")) {
                const tabTitle = el.closest("[data-tabs-title]");
                const tabsBlock = tabTitle.closest("[data-tabs]");
                if (!tabTitle.classList.contains("_tab-active") && !tabsBlock.querySelector("._slide")) {
                    let tabActiveTitle = tabsBlock.querySelectorAll("[data-tabs-title]._tab-active");
                    tabActiveTitle.length ? tabActiveTitle = Array.from(tabActiveTitle).filter((item => item.closest("[data-tabs]") === tabsBlock)) : null;
                    tabActiveTitle.length ? tabActiveTitle[0].classList.remove("_tab-active") : null;
                    tabTitle.classList.add("_tab-active");
                    setTabsStatus(tabsBlock);

                    if ($(tabTitle).hasClass('tab-has_block_flight')) {
                        $('.tabs-main__flight').css('display', 'block');
                    } else {
                        $('.tabs-main__flight').css('display', 'none');
                    }

                    if ($(tabTitle).hasClass('tab-has_block_transfer')) {
                        $('.tabs-main__transfer-need-guide').show();
                    } else {
                        $('.tabs-main__transfer-need-guide').hide();
                    }
                }
                e.preventDefault();
            }
        }
    }
    function menuInit() {
        if (document.querySelector(".icon-menu")) document.addEventListener("click", (function(e) {
            if (bodyLockStatus && e.target.closest(".icon-menu")) {
                bodyLockToggle();
                document.documentElement.classList.toggle("menu-open");
            }
        }));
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
    function formQuantity() {
        document.addEventListener("click", (function(e) {
            let targetElement = e.target;
            if (targetElement.closest("[data-quantity-plus]") || targetElement.closest("[data-quantity-minus]")) {
                const valueElement = targetElement.closest("[data-quantity]").querySelector("[data-quantity-value]");
                let value = parseInt(valueElement.value);
                if (targetElement.hasAttribute("data-quantity-plus")) {
                    value++;
                    if (+valueElement.dataset.quantityMax && +valueElement.dataset.quantityMax < value) value = valueElement.dataset.quantityMax;
                } else {
                    --value;
                    if (+valueElement.dataset.quantityMin) {
                        if (+valueElement.dataset.quantityMin > value) value = valueElement.dataset.quantityMin;
                    } else if (value < 0) value = 0;
                }
                targetElement.closest("[data-quantity]").querySelector("[data-quantity-value]").value = value;
            }

            let arrTourists = new Array();
            let countTourists = 0;
            $('.tour-tourists__items input[type=text]').each(function(){
                let res = '';
                if ($(this).data('type') == 'adults') {
                    res = 'Взрослых: ' + $(this).val();
                } else if ($(this).data('type') == 'children') {
                    res = 'Детей: ' + $(this).val();
                } else if ($(this).data('type') == 'baby') {
                    res = 'Младенцев: ' + $(this).val();
                }

                arrTourists.push(res);
                countTourists += Number($(this).val());
            })

            let text = $('.tour-tourists__items .row-tourists__selected').data('text');
            if (countTourists >= 1) {
                text = arrTourists.join(', ');
            }
            $('.tour-tourists__items .row-tourists__selected').html(text);
        }));
    }
    let addWindowScrollEvent = false;
    setTimeout((() => {
        if (addWindowScrollEvent) {
            let windowScroll = new Event("windowScroll");
            window.addEventListener("scroll", (function(e) {
                document.dispatchEvent(windowScroll);
            }));
        }
    }), 0);
    class DynamicAdapt {
        constructor(type) {
            this.type = type;
        }
        init() {
            this.оbjects = [];
            this.daClassname = "_dynamic_adapt_";
            this.nodes = [ ...document.querySelectorAll("[data-da]") ];
            this.nodes.forEach((node => {
                const data = node.dataset.da.trim();
                const dataArray = data.split(",");
                const оbject = {};
                оbject.element = node;
                оbject.parent = node.parentNode;
                оbject.destination = document.querySelector(`${dataArray[0].trim()}`);
                оbject.breakpoint = dataArray[1] ? dataArray[1].trim() : "767";
                оbject.place = dataArray[2] ? dataArray[2].trim() : "last";
                оbject.index = this.indexInParent(оbject.parent, оbject.element);
                this.оbjects.push(оbject);
            }));
            this.arraySort(this.оbjects);
            this.mediaQueries = this.оbjects.map((({breakpoint}) => `(${this.type}-width: ${breakpoint}px),${breakpoint}`)).filter(((item, index, self) => self.indexOf(item) === index));
            this.mediaQueries.forEach((media => {
                const mediaSplit = media.split(",");
                const matchMedia = window.matchMedia(mediaSplit[0]);
                const mediaBreakpoint = mediaSplit[1];
                const оbjectsFilter = this.оbjects.filter((({breakpoint}) => breakpoint === mediaBreakpoint));
                matchMedia.addEventListener("change", (() => {
                    this.mediaHandler(matchMedia, оbjectsFilter);
                }));
                this.mediaHandler(matchMedia, оbjectsFilter);
            }));
        }
        mediaHandler(matchMedia, оbjects) {
            if (matchMedia.matches) оbjects.forEach((оbject => {
                this.moveTo(оbject.place, оbject.element, оbject.destination);
            })); else оbjects.forEach((({parent, element, index}) => {
                if (element.classList.contains(this.daClassname)) this.moveBack(parent, element, index);
            }));
        }
        moveTo(place, element, destination) {
            element.classList.add(this.daClassname);
            if (place === "last" || place >= destination.children.length) {
                destination.append(element);
                return;
            }
            if (place === "first") {
                destination.prepend(element);
                return;
            }
            destination.children[place].before(element);
        }
        moveBack(parent, element, index) {
            element.classList.remove(this.daClassname);
            if (parent.children[index] !== void 0) parent.children[index].before(element); else parent.append(element);
        }
        indexInParent(parent, element) {
            return [ ...parent.children ].indexOf(element);
        }
        arraySort(arr) {
            if (this.type === "min") arr.sort(((a, b) => {
                if (a.breakpoint === b.breakpoint) {
                    if (a.place === b.place) return 0;
                    if (a.place === "first" || b.place === "last") return -1;
                    if (a.place === "last" || b.place === "first") return 1;
                    return 0;
                }
                return a.breakpoint - b.breakpoint;
            })); else {
                arr.sort(((a, b) => {
                    if (a.breakpoint === b.breakpoint) {
                        if (a.place === b.place) return 0;
                        if (a.place === "first" || b.place === "last") return 1;
                        if (a.place === "last" || b.place === "first") return -1;
                        return 0;
                    }
                    return b.breakpoint - a.breakpoint;
                }));
                return;
            }
        }
    }
    const da = new DynamicAdapt("max");
    da.init();
    const spoilers = document.querySelectorAll("[data-select]");
    spoilers.forEach((spoiler => {
        const button = spoiler.querySelector("[data-selected]");
        const span = button.querySelector("span");
        const list = spoiler.querySelector("ul");
        if (list) {
            const inputs = list.querySelectorAll("input:checked");
            const values = Array.from(inputs).map((input => $(input).data('value')));
            if (span && values.length > 0) span.textContent = values.join(", ");
        }
        button.addEventListener("click", (event => {
            event.stopPropagation();
            const selectValue = spoiler.dataset.select;
            const isOpen = document.documentElement.classList.contains(`select-open-${selectValue}`);
            spoilers.forEach((otherSpoiler => {
                if (otherSpoiler !== spoiler) {
                    const otherSelectValue = otherSpoiler.dataset.select;
                    document.documentElement.classList.remove(`select-open-${otherSelectValue}`);
                }
            }));
            handleSpoilerOpen(spoiler);
            if (isOpen) document.documentElement.classList.remove(`select-open-${selectValue}`); else document.documentElement.classList.add(`select-open-${selectValue}`);

            if ($(spoiler).data('select') == 'date') {
                $('.calendar_date_option').click();
            }
        }));
    }));
    document.addEventListener("click", (event => {
        const isSpoilerClicked = event.target.closest("[data-select]");
        if (!isSpoilerClicked) spoilers.forEach((spoiler => {
            const selectValue = spoiler.dataset.select;
            document.documentElement.classList.remove(`select-open-${selectValue}`);
        }));
    }));
    function handleSpoilerOpen(spoiler) {
        const list = spoiler.querySelector("ul");
        if (list) {
            const inputs = list.querySelectorAll("input");
            inputs.forEach((input => {
                input.addEventListener("change", (() => {
                    const button = spoiler.querySelector("[data-selected]");
                    const span = button.querySelector("span");
                    const selectedInputs = Array.from(inputs).filter((input => input.checked));
                    const values = selectedInputs.map((input => $(input).data('value')));
                    if (span && values.length > 0) span.textContent = values.join(", ");
                }));
            }));
        }
    }
    const radioButtons = document.querySelectorAll('.flight-tour input[type="radio"]');
    function setInitialClass() {
        const selectedRadioButton = document.querySelector('.flight-tour input[type="radio"]:checked');
        if (selectedRadioButton && selectedRadioButton.value === "false") document.documentElement.classList.add("_inputs-false"); else document.documentElement.classList.remove("_inputs-false");
    }
    function handleRadioButtonChange(event) {
        const selectedValue = event.target.value;
        if (selectedValue === "false") {
            document.documentElement.classList.add("_inputs-false");
            $('.column-location__input').find('input').val('');
        } else {
            document.documentElement.classList.remove("_inputs-false");
        }
    }
    radioButtons.forEach((function(radioButton) {
        radioButton.addEventListener("change", handleRadioButtonChange);
    }));
    setInitialClass();
    // const submitButtons = document.querySelectorAll(".search-btn");
    // const searchSettings = document.querySelector("._search-settings");
    // const searchSettingsInputs = searchSettings.querySelectorAll("input");
    // submitButtons.forEach((button => {
    //     button.addEventListener("click", (event => {
    //         event.preventDefault();
    //         const tab = button.closest("[data-search-tab]");
    //         const textInputs = tab.querySelectorAll('[data-search-input][type="text"]');
    //         const selectedRadios = tab.querySelectorAll('[data-search-input][type="radio"]:checked');
    //         const selectedCheckboxes = tab.querySelectorAll('[data-search-input][type="checkbox"]:checked');
    //         const formData = new FormData;
    //         textInputs.forEach((input => {
    //             formData.append(input.name, input.value);
    //         }));
    //         selectedRadios.forEach((radio => {
    //             formData.append(radio.name, radio.value);
    //         }));
    //         selectedCheckboxes.forEach((checkbox => {
    //             formData.append(checkbox.name, checkbox.value);
    //         }));
    //         searchSettingsInputs.forEach((input => {
    //             if (input.checked) formData.append(input.name, input.value);
    //         }));
    //         fetch("https://jsonplaceholder.typicode.com/posts", {
    //             method: "POST",
    //             body: formData
    //         }).then((response => {
    //             if (response.ok) {
    //                 console.log("Form submitted successfully");
    //                 console.log(formData);
    //             } else console.error("Form submission failed");
    //         })).catch((error => {
    //             console.error("Error occurred during form submission:", error);
    //         }));
    //     }));
    // }));
    window["FLS"] = true;
    isWebp();
    menuInit();
    tabs();
    formQuantity();

    $('#partners-only').on('click', function() {
        if ($(this).is(':checked')) {
            $('#isOnlyPartners').val(1);
        } else {
            $('#isOnlyPartners').val(0);
        }
    });

    let timeoutId;
    $('.form_find_excursions').on('input', function() {
        clearTimeout(timeoutId);
        let obj = this;

        timeoutId = setTimeout(function() {
            $.ajax({
                url: '/excursion/get-locations/',
                data: {'value': $(obj).val()},
                dataType: 'json'
            }).done(function (data) {
                $('html.webp').addClass('select-open-excursions');
                $('.column-excursions__items').html(data.html);
            });
        }, 600);
    });

    $(document).on('click', '.column-excursions__item', function() {
        let text = $(this).find('.checkbox__content').html();
        let city_id = $(this).find('.checkbox__content').data('city_id');

        $('.form_find_excursions').val(text);
        $('.form_find_excursions').attr('data-city_id', city_id);
        $('html').removeClass();
        $('html').addClass('webp');
    });

    $('.form-excursions__button').on('click', function() {
        let link = '/excursion/index/?category=all&city=' + $('.form_find_excursions').data('city_id');
        window.location = link;
    });

    $('.column-visa_from_city_select__item').on('click', function() {
        let link = '/visa/get-views-visa/?id=' + $(this).find('input').val();

        $.ajax({
            url: link,
            dataType: 'json'
        }).done(function (data) {
            $('.column-visa_view_select__wrapper').find('.data-selected_text_span').html('');

            let result = '';
            $.each(data, function(key, value) {
                result += `
                    <li class="column-from_city_select__item checkbox checkbox--right">
                        <input
                            data-search-input
                            class="inp-hidden"
                            type="radio"
                            name="VisaOrderForm[visa_view_id]"
                            value="${key}"
                            data-value="${value}"
                            id="visa__view_${key}"
                        >
                        <div class="checkbox__content">${value}</div>
                        <label for="visa__view_${key}"></label>
                    </li>
                `;
            });

            $('.column-visa_view_select__items').html(result);
        });
    });

    $(document).on('click', '.column-transfer_from_country_select__item', function() {
        let link = '/transfer/get-cities/?id=' + $(this).find('input').val();

        $.ajax({
            url: link,
            dataType: 'json'
        }).done(function (data) {
            $('.column-transfer_from_city_select__wrapper').find('.data-selected_text_span').html('');
            $('.column-transfer_airport_select__wrapper').find('.data-selected_text_span').html('');

            let result = '';
            $.each(data, function(key, value) {
                result += `
                    <li class="column-from_city_select__item column-transfer_from_city_select__item checkbox checkbox--right">
                        <input
                            data-search-input
                            class="inp-hidden"
                            type="radio"
                            name="TransferForm[from_city]"
                            value="${key}"
                            data-value="${value}"
                            id="transfer__from_city_${key}"
                        >
                        <div class="checkbox__content">${value}</div>
                        <label for="transfer__from_city_${key}"></label>
                    </li>
                `;
            });

            $('.column-transfer_from_city_select__items').html(result);
        });
    });

    $(document).on('click', '.column-transfer_from_city_select__item', function() {
        let link = 'transfer/get-airports/?id=' + $(this).find('input').val();

        $.ajax({
            url: link,
            dataType: 'json'
        }).done(function (data) {
            $('.column-transfer_airport_select__wrapper').find('.data-selected_text_span').html('');

            let result = '';
            $.each(data, function(key, value) {
                result += `
                    <li class="column-airport_select__item column-transfer_airport_select__item checkbox checkbox--right">
                        <input
                            data-search-input
                            class="inp-hidden"
                            type="radio"
                            name="TransferForm[airport]"
                            value="${key}"
                            data-value="${value}"
                            id="transfer__airport_${key}"
                        >
                        <div class="checkbox__content">${value}</div>
                        <label for="transfer__airport_${key}"></label>
                    </li>
                `;
            });

            $('.column-transfer_airport_select__items').html(result);
        });
    });

    $('.nearest .close').on('click', function() {
        $('.nearest__back').hide();
    });

    $('#transfer_check_guide').on('click', function() {
        $('.transfer_check_guide--field').click();
    });
})();