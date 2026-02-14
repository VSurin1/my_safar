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

            // Получаем все скрипты в контенте и добавляем их в DOM
            var scripts = scriptContainer.querySelectorAll('script');
            scripts.forEach(function (script) {
                // Создаем новый скрипт и устанавливаем содержимое из оригинального скрипта
                var newScript = document.createElement('script');
                newScript.src = script.src;
                console.log(script)
                // Добавляем новый скрипт в DOM
                document.body.appendChild(newScript);
            });

            c(element);
        })
        .catch(function (error) {
            // Обрабатываем ошибки
            console.error('Error during request:', error);
        });
}

// Пример использования
getElement('http://work.loc/listing.html', '.widget', function (element) {
    // console.log(element.innerHTML);
    document.querySelector('#widget-container-5ef9b197c865f').innerHTML = element.innerHTML;
});
