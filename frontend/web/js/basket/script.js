function basketPopup() {
    const basket = document.querySelector('.basket__box'),
        open = document.querySelector('.basket__open'),
        btnOpen = document.querySelector('.basket__open_btn'),
        btnAgent = document.querySelector('.basket__agent'),
        price = document.querySelector('.basket__price'),
        orderPrice = document.querySelector('.order__price'),
        orderPriceAgent = document.querySelector('.order__price_agent'),
        agentPrice = document.querySelector('.agent__price'),
        agentPriceCart = document.querySelector('.agent__price'),
        agentClose = document.querySelector('.basket__open .basket__close'),
        agentTitleBtn = document.querySelector('.order__agent'),
        agentCloseCart = document.querySelector('.order__agent_close'),
        close = document.querySelector('.basket__close'),
        basketBox = document.querySelector('.order__union_box'),
        additionalServiceButtons = document.querySelectorAll('.additional-service-item');
        orderTourist = document.querySelectorAll('[name^="OrderTourist"][name$="[last_name]"]');

    additionalServiceButtons.forEach((element, index) => {
        const additionalButtonAdd = element.querySelector('.additional-service-button-add');
        const additionalButtonRemove = element.querySelector('.additional-service-button-delete');
        const additionalButtonTrainIsReturn = element.querySelector('.checkbox_service_train_is_return');

        additionalButtonAdd.addEventListener('click', () => {
            const nameService = additionalButtonAdd.closest('.additional-service-header').querySelector('.additional-service-type').textContent;
            const parentBlock = additionalButtonAdd.closest('.d-flex');
            const blockPriceValue = parentBlock.querySelector('.additional-service-price');
            const dataPriceValue = blockPriceValue.getAttribute('data-price');
            const additionalPrice = Number(dataPriceValue) * orderTourist.length;

            blockPriceValue.setAttribute('data-active', true);

            const newDiv = document.createElement('div');
            newDiv.classList.add('order__union');
            newDiv.setAttribute('data-id', index);

            const titleDiv = document.createElement('div');
            titleDiv.classList.add('order__union_title');
            titleDiv.textContent = `${nameService}`;
            newDiv.appendChild(titleDiv);

            const priceDiv = document.createElement('div');
            priceDiv.classList.add('order__union_price');
            priceDiv.textContent = '$' + `${additionalPrice}`;
            newDiv.appendChild(priceDiv);

            const countDiv = document.createElement('div');
            countDiv.classList.add('order__union_count');
            countDiv.textContent = orderTourist.length;
            newDiv.appendChild(countDiv);

            basketBox.appendChild(newDiv);

            const orderPriceNumber = Number($('.order__prices .order__price').attr('data-price'));
            const orderPriceAgentNumber = Number($('.order__prices .order__price_agent').attr('data-price'));

            var additionalServicePrice = 0;
            $('.additional-service-price[data-active="true"]').each(function(index, elem) {
                additionalServicePrice += Number($(elem).attr('data-price'));
            });
            additionalServicePrice *= orderTourist.length;

            let updatedPrice = orderPriceNumber + additionalServicePrice;
            let updatedPriceAgent = orderPriceAgentNumber + additionalServicePrice;

            orderPrice.textContent = `$${updatedPrice}`;
            orderPriceAgent.textContent = `$${updatedPriceAgent}`;
            price.textContent = `$${updatedPrice}`;
            agentPrice.textContent = `$${updatedPriceAgent}`;
        });

        additionalButtonRemove.addEventListener('click', () => {
            const parentBlock = additionalButtonAdd.closest('.d-flex');
            const blockPriceValue = parentBlock.querySelector('.additional-service-price');
            const dataPriceValue = blockPriceValue.getAttribute('data-price');
            const removePrice = Number(dataPriceValue) * orderTourist.length;
            const blockToRemove = document.querySelector(`.order__union[data-id="${index}"]`);

            blockPriceValue.setAttribute('data-active', false);

            if (blockToRemove) {
                blockToRemove.remove();
            }

            const orderPriceNumber = Number($('.order__prices .order__price').attr('data-price'));
            const orderPriceAgentNumber = Number($('.order__prices .order__price_agent').attr('data-price'));

            var additionalServicePrice = 0;
            $('.additional-service-price[data-active="true"]').each(function(index, elem) {
                additionalServicePrice += Number($(elem).attr('data-price'));
            });
            additionalServicePrice *= orderTourist.length;

            let updatedPrice = orderPriceNumber + additionalServicePrice;
            let updatedPriceAgent = orderPriceAgentNumber + additionalServicePrice;

            orderPrice.textContent = `$${updatedPrice}`;
            orderPriceAgent.textContent = `$${updatedPriceAgent}`;
            price.textContent = `$${updatedPrice}`;
            agentPrice.textContent = `$${updatedPriceAgent}`;
        });

        if (additionalButtonTrainIsReturn) {
            additionalButtonTrainIsReturn.addEventListener('change', () => {
                additionalButtonRemove.click();
                additionalButtonAdd.click();
            });
        }
    });

    const toggleDisplay = (btnVisible, agentVisible) => {
        btnAgent.style.display = btnVisible;
        agentTitleBtn.style.display = btnVisible;
        orderPrice.style.display = btnVisible;
        agentPrice.style.display = agentVisible;
        orderPriceAgent.style.display = agentVisible;
        agentPriceCart.style.display = agentVisible;
        agentCloseCart.style.display = agentVisible;
        agentClose.style.display = agentVisible;
        price.classList.toggle('basket__price_low');
    };

    const openBasket = (e) => {
        e.preventDefault();
        basket.classList.remove('hide-basket');
        basket.style.opacity = 1;
        open.style.opacity = 0;
        open.classList.add('hide-btn');
    };

    const closeBasket = (e) => {
        e.preventDefault();
        basket.classList.add('hide-basket');
        basket.style.opacity = 0;
        open.style.opacity = 1;
        open.classList.remove('hide-btn');
    };

    const agentActions = (e) => {
        e.preventDefault();
        toggleDisplay('none', 'block');
    };

    const closeAgent = (e) => {
        e.preventDefault();
        toggleDisplay('block', 'none');
    };

    btnOpen.addEventListener('click', openBasket);
    close.addEventListener('click', closeBasket);
    btnAgent.addEventListener('click', agentActions);
    agentTitleBtn.addEventListener('click', agentActions);
    agentClose.addEventListener('click', closeAgent);
    agentCloseCart.addEventListener('click', closeAgent);
}

basketPopup();