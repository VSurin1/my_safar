$('.manager-chat__field-btn-send').on('click', function() {
    let message = $('.manager-chat__field-text').text();
    $('#chat-message__message').val(message);
    $.ajax({
        url: '/chat/users/send-message',
        type: 'POST',
        data: $('.form-manager-message').serialize(),
        success: function (response) {
            $('.manager-chat__field-text').text('');
            $('#chat-message__message').val('');

            $('.manager-chat__content-message').append(response);

            scrollDownChat();
        }
    });
});

$('.manager-chat__field-text').keypress(function(event){
    var keycode = (event.keyCode ? event.keyCode : event.which);
    if(keycode == '13' && !event.shiftKey){
        $('.manager-chat__field-btn-send').click();
    }
    event.stopPropagation();
});

$('.manager-chat-guest__field-btn-send').on('click', function() {
    let message = $('.manager-chat__field-text').text();
    $('#chat-message__message').val(message);
    $.ajax({
        url: '/chat/users/send-message-guest',
        type: 'POST',
        data: $('.form-manager-message').serialize(),
        success: function (response) {
            $('.manager-chat__field-text').text('');
            $('#chat-message__message').val('');

            $('.manager-chat__content-message').append(response);

            scrollDownChat();
        }
    });
});

if ($('.manager-chat__content-message').hasClass('manager-chat-user')) {
    setInterval(function() {
        $.ajax({
            url: '/chat/users/load-messages',
            type: 'POST',
            data: {chatId: $('#chatmessage-chat_id').val()},
            success: function (response) {
                $('.manager-chat__content-message').html(response);
                scrollDownChat();
            }
        });
    }, 5000);

    function scrollDownChat()
    {
        let div = $(".manager-chat__content-message");
        div.scrollTop(div.prop('scrollHeight'));
    }
}

if ($('.manager-chat__content-message').hasClass('manager-chat-guest')) {
    setInterval(function() {
        $.ajax({
            url: '/chat/users/load-messages-guest',
            type: 'POST',
            data: {chatId: $('#chatguestmessage-chat_guest_id').val()},
            success: function (response) {
                $('.manager-chat__content-message').html(response);
                scrollDownChat();
            }
        });
    }, 5000);

    function scrollDownChat()
    {
        let div = $(".manager-chat__content-message");
        div.scrollTop(div.prop('scrollHeight'));
    }
}