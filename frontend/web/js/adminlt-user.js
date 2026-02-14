$(document).ready(function () {
    $('.user-fast-order-disable').on('click', function() {
        let key = $(this).data('key');
        $.ajax({
            url: '/user/disable-fast-order/',
            data: {id: key}
        }).done(function () {
            location.reload();
        });
    });

    $('.order-download-panel').on('click', function() {
        $(this).closest('.order-table').find('.order-row--files').toggleClass('active');
    });

    $('.btn-copy-referral').on('click', function () {
        let textToCopy = $('.ref_link').text();
        unsecuredCopyToClipboard(textToCopy);
    });
});

function unsecuredCopyToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        document.execCommand('copy');
    } catch (err) {
       console.log('Unable to copy to clipboard', err);
    }
    document.body.removeChild(textArea);
}

$('.popup__close').on('click', function() {
    $(this).closest('.popupBack').removeClass('active');
    $('body').css('overflow', 'auto');
});


$('.order_select_hint > div').on('click', function() {
    $('.order_select_hint > div').removeClass('active');
    $(this).addClass('active');
});

$('.user-dashboard--item').on('click', function() {
    $('.order_select_hint').removeClass('active');
    $(this).find('.order_select_hint').addClass('active');

    setTimeout(function() {
        $('.order_select_hint').removeClass('active');
    }, 5000);
});

$('.block-after-click').on('click', function() {
    $(this).replaceWith('<span class="' + $(this).attr('class') + '" style="' + $(this).attr('style') + '">' + $(this).text() + '</span>');
});