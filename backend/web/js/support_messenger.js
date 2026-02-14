$('.btn-from-send-message').on('click', function () {
    let message = $('.message-input').val();

    $.ajax({
        url: '/support/messenger/send-message',
        type: 'POST',
        data: {
            'message': message,
        },
        success: function (response) {
            response = JSON.parse(response);

            $('.message-input').val('');

            let message = `
                <div class="direct-chat-msg right">
                    <div class="direct-chat-infos clearfix">
                        <span class="direct-chat-name float-right">${response.author.name}</span>
                        <span class="direct-chat-timestamp float-left">${response.created_at}</span>
                    </div>
                    <img class="direct-chat-img" src="/img/message/user.png"
                         alt="Message User Image">
                    <div class="direct-chat-text">
                        ${response.message}
                    </div>
                </div>
            `;

            $('.direct-chat-messages').append(message);
        },
    });
});

function fetchMessages() {
    $.ajax({
        url: '/support/messenger',
        method: 'GET',
        success: function (data) {
            $('.direct-chat-messages').html(data.view);
        }
    });
}

setInterval(fetchMessages, 5000);