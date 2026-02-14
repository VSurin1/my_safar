'use strict';
var firstLoading = translations['<i class="fa fa-bell-o"></i><strong>Загрузка</strong> страницы Не закрывайте эту страницу...'];
var secondLoading = translations['<i class="fa fa-bell-o"></i><strong>Загрузка</strong> внутренних данных.'];
var notify = $.notify(firstLoading, {
    type: 'theme',
    allow_dismiss: true,
    delay: 2000,
    showProgressbar: true,
    timer: 300
});

setTimeout(function() {
    notify.update('message', secondLoading);
}, 1000);
