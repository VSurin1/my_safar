setInterval(function() {
    let link = '/chat/users/';
    if ($.trim($('.chat-menu__item-active').data('department-id')) !== '') {
        link += '?chatDepartmentId=' + $('.chat-menu__item-active').data('department-id');
    }
    $.ajax({
        url: link,
        success: function (response) {
            if ($.trim(response) !== '') {
                $('.chat').html(response);
            }
        }
    });
}, 5000);