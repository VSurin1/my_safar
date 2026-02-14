$('#reg-tabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    $(e.target).parent('li').addClass('active');
    $(e.relatedTarget).parent('li').removeClass('active');
});

$(document).ready(function () {

    /*
     * Add error to step label
     */
    $('#form-signup-agent .error').parents('.carousel-item').each(function () {
        var id = $(this).attr('id');
        $('#' + id + '-label').addClass('error-text');
    });

    /*
     * fields by steps
     */
    const fields = {
        'step-0-block': ['signupagentform-inn', 'signupagentform-name', 'signupagentform-economic_activities_code', 'signupagentform-ogrn', 'signupagentform-registry_number', 'signupagentform-legal_name', 'signupagentform-legal_address', 'signupagentform-full_name_head', 'signupagentform-site'],
        'step-1-block': ['signupagentform-username', 'signupagentform-position', 'signupagentform-full_name', 'signupagentform-city_id', 'signupagentform-date_of_birth', 'signupagentform-gender']
    };

    var $stepCarousel = $('#step-carousel');
    var $li = $('.registration-tabs__steps li');
    var $form = $('#form-signup-agent');

    /*
     * Try go to next step
     */
    $('.registration-tabs__next a.next').on('click', function (e) {
        e.preventDefault();

        var id = $stepCarousel.find('.carousel-item.active').attr('id');

        fields[id].forEach(function (item) {
            var input = $form.yiiActiveForm('find', item);
            if (input) {
                input.status = 2;
            }
        });

        $form.one('afterValidate', function (event, messages, errorAttributes) {
            if (errorAttributes.length < 1) {
                $stepCarousel.carousel('next');
                $('#' + id + '-label').removeClass('error-text');
            }
        });
        $form.yiiActiveForm('validate', false);
    });

    /*
     * Go to prev step
     */
    $('.registration-tabs__next a.prev').on('click', function (e) {
        e.preventDefault();
        $stepCarousel.carousel('prev');
    });

    /*
     * Add active class to step label
     */
    $stepCarousel.on('slide.bs.carousel', function (e) {
        var data = $('#step-carousel').data('bs.carousel');
        $li.removeClass('active');
        $('#step-' + e.to + '-block-label').addClass('active');


        if (data._items.length - 1 === e.to) {
            $('.registration-tabs__next a.next').addClass('d-none');
            $('.registration-tabs__next button').removeClass('d-none');
        } else {
            $('.registration-tabs__next a.next').removeClass('d-none');
            $('.registration-tabs__next button').addClass('d-none');
        }

        if (0 === e.to) {
            $('.registration-tabs__next a.prev').addClass('d-none');
        } else {
            $('.registration-tabs__next a.prev').removeClass('d-none');
        }
    });
});