$(document).on('click', '.btn-open-order-conversations', function() {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');
    let backdrop = $('<div class="modal-backdrop"></div>');

    $('body').append(backdrop);

    backdrop.addClass('fade').addClass('show');

    function isInViewport(element) {
        const chatHistory = $('.chat-history');

        const elementTop = $(element).position().top;
        const elementBottom = elementTop + $(element).outerHeight();

        const viewportTop = 0;
        const viewportBottom = chatHistory.height();

        return elementBottom > viewportTop && elementTop < viewportBottom;
    }

    function markMessageAsRead(messageId, messageElement) {
        if (messageId === undefined) {
            return false;
        }

        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajax({
            url: '/order-conversations/mark-as-read/',
            type: 'POST',
            data: {
                id: messageId,
                _csrf: csrfToken
            },
            success: function(response) {
                if (response.success) {
                    messageElement.addClass('order_conversation_message_read');

                    let orderId = $('#myLargeModalLabel').data('order-id');
                    $('.count-order-message-' + orderId).html(response.count);

                    if (response.count === '0') {
                        $('.count-order-message-' + orderId).remove();
                    }
                }
            }
        });
    }

    function markVisibleMessagesAsRead() {
        $('.order-conversation-messages li').each(function() {
            if (isInViewport(this) && !$(this).hasClass('order_conversation_message_read')) {
                $(this).addClass('order_conversation_message_read');

                let messageId = $(this).data('id');
                markMessageAsRead(messageId, $(this));
            }
        });
    }

    $.ajax({
        url: `/order-conversations/get-chat/?orderId=${order_id}&type=${order_type}`,
        dataType: 'json',
        success: function(data) {
            $('#model-order-conversations').html(data.view);

            $('.chat-history').scrollTop(1);

            markVisibleMessagesAsRead();

            $('.chat-history').on('scroll', function() {
                markVisibleMessagesAsRead();
            });
        },
    });
});

$(document).on('click', '.btn-open-admin-order-conversations', function() {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');

    $.ajax({
        url: `/order-conversations/get-admin-chat/?orderId=${order_id}&type=${order_type}`,
        dataType: 'json',
        success: function(data) {
            $('.count-order-message-user').remove();
            $('#model-order-conversations').html(data.view);
        },
    });
});

$('body').on('click', '#model-order-conversations .btn-close', function () {
    $('body').find('.modal-backdrop').remove();
    $('#model-order-conversations').html('');
});

$('body').on('click', '#model-order-conversations .btn-send-message', function () {
    let order_id = $(this).data('order_id');
    let order_type = $(this).data('order_type');
    let message = $('#order-conversation-text').val();

    $.ajax({
        url: `/order-conversations/send-message/`,
        type: 'post',
        dataType: 'json',
        data: {
            order_id: order_id,
            order_type: order_type,
            message: message,
        },
        success: function(data) {
            $('#order-conversation-text').val('');
            $('.order-conversation-messages').append(data.view);
        },
    });
});

