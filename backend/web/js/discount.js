$(document).ready(function () {
    let $discountType = $('#discount-type');
    let $discountClass = $('#discount-class');
    let $pjaxContainer = $('#sub-form');
    let $discountPercentBlock = $('#discount-percent-block');
    let $discountSumBlock = $('#discount-sum-block');
    updateType();

    $discountType.on('change', function () {
        updateType();
    });

    $discountClass.on('change', function () {
        let url = new URL($(this).data('url'));
        let id;

        url.searchParams.set('type', $(this).val());
        if ((id = $(this).data('id')) !== undefined) {
            url.searchParams.set('id', id);
        }

        $.pjax.reload('#sub-form', {
            history: false,
            type: 'GET',
            url: url,
            timeout: 3000,
        });

    });

    function updateType() {
        let val = $('#discount-type').val();
        switch (val) {
            case '1':
                $discountPercentBlock.show();
                $discountSumBlock.hide();
                break;
            case '2':
                $discountPercentBlock.hide();
                $discountSumBlock.show();
                break;
        }
    }
});