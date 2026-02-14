const btnExcursionOrder = document.querySelector('.btnExcursionOrder');
if (btnExcursionOrder) {
    btnExcursionOrder.addEventListener('click', function() {
        const url = `${widgetPartnerSite_5ef9b197c865f}/widget/excursion/order/`;
        const formData = new FormData();
        formData.append('excursion_id', document.querySelector('.formInputExcursionOrderExcursionId').value);
        formData.append('count', document.querySelector('.formInputExcursionOrderCount').value);
        formData.append('fio', document.querySelector('.formInputExcursionOrderFio').value);
        formData.append('phone', document.querySelector('.formInputExcursionOrderPhone').value);
        formData.append('email', document.querySelector('.formInputExcursionOrderEmail').value);

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
        })
        .catch(error => {
            console.log('Error: ', error)
        })
    });
}