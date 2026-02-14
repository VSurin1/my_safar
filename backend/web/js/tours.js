// Функция для отправки данных
function sendData(selectedCheckboxes, csrfToken) {
    $.ajax({
        url: '/tour-core/delete-select-tour/', // Замените URL_СЕРВЕРА на фактический путь к вашему серверу
        type: 'POST',
        data: {
            selection: selectedCheckboxes,
            _csrf_backend: csrfToken
        },
        success: function(response) {
            window.location.reload();
        },
        error: function(xhr, status, error) {
            console.error('Ошибка при отправке данных', xhr, status, error);
        }
    });
}

// Функция для сбора и отправки данных
function collectAndSendData() {
    // Собираем все отмеченные чекбоксы
    var selectedCheckboxes = [];
    $('input[name="selection[]"]:checked').each(function() {
        selectedCheckboxes.push(this.value);
    });

    // Получаем CSRF токен
    var csrfToken = $('input[name="_csrf-backend"]').val();

    // Отправляем данные
    sendData(selectedCheckboxes, csrfToken);
}

// Пример вызова функции collectAndSendData при нажатии кнопки
$('#delete-select-tour').on('click', function(event) {
    event.preventDefault();
    collectAndSendData();
});