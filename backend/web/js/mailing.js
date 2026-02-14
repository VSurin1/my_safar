$('.mailing-action__checker').on('input', function() {
    $('.mailing-message__item-checkbox input:checkbox').not(this).prop('checked', this.checked);
    $('.mailing-message__item-checkbox input[type=checkbox]').closest('.mailing-message__item').each(function( index ) {
        if ($(this).find('.mailing-message__item-checkbox input').is(":checked")) {
            $(this).addClass('mailing-message__item-active');
        } else {
            $(this).removeClass('mailing-message__item-active');
        }
    });
});
$('.mailing-message__item-checkbox input').on('click', function() {
    if ($(this).is(":checked")) {
        $(this).closest('.mailing-message__item').addClass('mailing-message__item-active');
    } else {
        $(this).closest('.mailing-message__item').removeClass('mailing-message__item-active');
    }
});
$('.mailing-message__item-click').on('click', function() {
    $(this).closest('.mailing-message__item').next('.mailing-message__item-modal-wrapper').show();
});
$('.mailing-message__item-modal-brn-close').on('click', function() {
    $('.mailing-message__item-modal-wrapper').hide();
});
$('.mailing-pagination__btn-left').on('click', function() {
    let link = $('.mailing-pagination-link-pager .prev a').attr('href');
    if (link) {
        location.href = link;
    }
});
$('.mailing-pagination__btn-right').on('click', function() {
    let link = $('.mailing-pagination-link-pager .next a').attr('href');
    if (link) {
        location.href = link;
    }
});
$('.mailing-action-btn-trash').on('click', function() {
    let mailing = [];
    $.each($(".mailing-message__item-checkbox input[type='checkbox']:checked"), function(){
        mailing.push($(this).val());
    });

    let category_id = $('.mailing-category_id').data('value');

    $.ajax({
        url: 'mailing/delete',
        data: {
            mailing: mailing,
            category: category_id
        },
        method: 'POST',
        success: function (response) {
            location.reload();
        }
    });
});

$('.mailing-message__recipient-values div').on('click', function() {
    $('.mailing-message__recipient-values div').removeClass('mailing-message__recipient-values-active');
    $(this).addClass('mailing-message__recipient-values-active');

    let field_value = $(this).data('value');
    let field_text = $(this).text();

    $('#mailing-recipient').val(field_value);
    $('#mailing-recipient').trigger('input');
    $('.field-mailing-recipient .help-block').html('');
    $('.field-mailing-recipient-show').val(field_text);
});

$('.mailing-message__btn-search').on('click', function() {
    $(this).closest('form').submit();
});

$('.mailing-message__wrapper-recipient').on('click', function() {
    $('.mailing-message__recipient-values').toggleClass('recipient-values');
});
$('#mailing-model__field-file-upload').on('click', function() {
    $('.mailing-model__file-wrapper input').click();
});
$('.mailing-model__file-wrapper input[type="file"]').on('input', function() {
    let fileName = $('.mailing-model__file-wrapper input[type="file"]').val();
    fileName = fileName.replace(/^.*[\\\/]/, '');
    $('.mailing-model__file-wrapper-name').text(fileName);
});