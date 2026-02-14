/**
 * Сортировка экскрусий
 */
function handleSortLinkClick(event) {
    event.preventDefault();

    let searchInput = document.querySelector('.inputExcursionSearch').value;

    let url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/index/?ExcursionSearch[title]=' + searchInput + '&sort=' + this.value;

    getElement(url, '.widget', function (element) {
        document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
        document.querySelector('.inputExcursionSearch ').value = searchInput;
    });
}

function addHandleSelectExcursionSort()
{
    const selectExcursionSortLink = document.querySelector('.widget-index-page .selectExcursionSort');
    selectExcursionSortLink.addEventListener('input', handleSortLinkClick);
}

/**
 * Подробнее об экскрусии
 */
function handleViewLinkClick(event) {
    event.preventDefault();

    let id = this.dataset.id,
        url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/view/?id=' + id;

    getElement(url, '.widget', function (element) {
        document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
    });
}

const btnExcursionViewLink = document.querySelectorAll('.widget-index-table .btn-excursion-show-detail');
btnExcursionViewLink.forEach(element => {
    element.addEventListener('click', handleViewLinkClick);
});

/**
 * Поиск екскурсии
 */
let timeoutId;
function handleExcursionSearchInput() {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(function() {
        let searchInput = document.querySelector('.inputExcursionSearch').value;
        let url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/get-locations/?value=' + searchInput;

        getElement(url, '.widget', function (element) {
            document.querySelector('.form-field-search-result').innerHTML = element.innerHTML;
        });
    }, 600);
}

function handleExcursionSearch() {
    const inputField = document.querySelector('.widget-index-page .inputExcursionSearch');
    inputField.addEventListener('input', handleExcursionSearchInput);
}

function handleExcursionSearchCheckbox() {
    let url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/list-excursion/?ExcursionSearch[city_id]='+ this.value;

    getElement(url, '.widget', function (element) {
        document.querySelector('.widget-page-index-content').innerHTML = element.innerHTML;
    });
}

function handleExcursionSearchRun() {
    const inputField = document.querySelector('.widget-index-page .checkboxExcursionSearch');
    inputField.addEventListener('input', handleExcursionSearchCheckbox);
}

/**
 * Постраничная навигация
 * */
function handlePaginationLinkClick(event) {
    event.preventDefault();

    const link = this.href;
    const regex = /page=(\d+)/;
    const match = link.match(regex);
    const pageValue = match ? match[1] : null;

    let searchInput = document.querySelector('.inputExcursionSearch').value;
    let sort = document.querySelector('.selectExcursionSort').value;

    let id = pageValue,
        url = widgetPartnerSite_5ef9b197c865f + '/widget/excursion/index/?ExcursionSearch[title]='+ searchInput +'&sort='+ sort +'&page=' + id;

    getElement(url, '.widget', function (element) {
        document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
        document.querySelector('.inputExcursionSearch ').value = searchInput;
    });
}

const btnExcursionPaginationLink = document.querySelectorAll('.widget-index-table .pagination .page-link');
btnExcursionPaginationLink.forEach(element => {
    element.addEventListener('click', handlePaginationLinkClick);
});


/**
 * Закрепляем обработчики событий
 **/
document.addEventListener('click', function(event) {
    if (event.target.matches('.widget-index-table .pagination .page-link')) {
        handlePaginationLinkClick.call(event.target, event);
    }

    if (event.target.matches('.widget-index-table .btn-excursion-show-detail')) {
        handleViewLinkClick.call(event.target, event);
    }

    if (event.target.matches('.widget-index-page .inputExcursionSearch')) {
        handleExcursionSearch()
    }

    if (event.target.matches('.widget-index-page .selectExcursionSort')) {
        addHandleSelectExcursionSort();
    }

    if (event.target.matches('.widget-index-page .checkboxExcursionSearch')) {
        handleExcursionSearchRun();
    }
});


