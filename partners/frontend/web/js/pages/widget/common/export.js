function getElement(url, selector, c) {
    // Используем fetch для отправки запроса
    fetch(url)
        .then(function (response) {
            // Проверяем статус ответа
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            // Преобразуем ответ в текст
            return response.text();
        })
        .then(function (data) {
            // Создаем временный div-контейнер и помещаем в него HTML-контент
            var html = document.createElement('div');
            html.innerHTML = data;
            // Ищем элемент, который соответствует селектору и передаем его в функцию обратного вызова
            var element = html.querySelector(selector);

            // Создаем временный div-контейнер и помещаем в него весь контент с тегами <script>
            var scriptContainer = document.createElement('div');
            scriptContainer.innerHTML = data;

            var script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js';
            script.type = 'text/javascript';
            document.getElementsByTagName('head')[0].appendChild(script);

            script.onload = function () {
                // Получаем все скрипты в контенте и добавляем их в DOM
                var scripts = scriptContainer.querySelectorAll('script');
                let widgetDiv = document.querySelector('#widget-container-5ef9b197c865f');
                scripts.forEach(function (script) {
                    // Создаем новый скрипт и устанавливаем содержимое из оригинального скрипта
                    var newScript = document.createElement('script');
                    newScript.src = script.src;
                    // Добавляем новый скрипт в DOM
                    widgetDiv.appendChild(newScript);
                    script.remove();
                });
            };

            c(element);
        })
        .catch(function (error) {
            // Обрабатываем ошибки
            console.error('Error during request:', error);
        });
}

// Пример использования
getElement(widgetPartnerSite_5ef9b197c865f + '/widget/main/index/?site=' + widgetUserSite_5ef9b197c865f, '.widget', function (element) {
    document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
});


// Подгрузка скриптов
function loadScripts(data, contentSelector) {
    var scriptContainer = document.createElement('div');
    scriptContainer.innerHTML = data;

    var scripts = scriptContainer.querySelectorAll('script');
    let widgetDiv = document.querySelector(contentSelector);
    scripts.forEach(function (script) {
        var newScript = document.createElement('script');
        newScript.src = script.src;
        widgetDiv.appendChild(newScript);
        script.remove();
    });
}
