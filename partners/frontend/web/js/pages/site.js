$(function() {
    "use strict";

    function accessToSiteSubmitBtn() {
        if ($('#siteOrderAgree').is(':checked')) {
            $('.btnSubmitSite').attr('disabled', false);
        } else {
            $('.btnSubmitSite').attr('disabled', true);
        }
    }

    $('.btnSiteFormCreateOrder').on('click', function() {
        const templateId = $(this).data('id');
        const templateName = $(this).data('name');
        const widgetName = $('#field-site-widget-name').val();

        $('#inputTemplateName').val(templateName);
        $('#site-template_id').val(templateId);
        $('#site-name').val(widgetName);

        accessToSiteSubmitBtn();
    });

    $('#siteOrderAgree').on('input', function() {
        accessToSiteSubmitBtn();
    });

    $('.btnModalViewSiteView').on('click', function() {
        const siteId = $(this).data('id');

        $.ajax({
            url: '/site/view/?id=' + siteId,
            success: function(response) {
                $('#modalViewSiteView .modal-content-order-info').html(response);
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});