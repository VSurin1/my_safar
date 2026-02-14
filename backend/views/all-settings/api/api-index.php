<?php

/* @var $this yii\web\View */

$this->title = 'API для сайта';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-api-index">
    <h3>API Token</h3>
    <span id="wts_api_token"></span>
</div>

<?php

$url = getenv('WTS_API_URL');
$email = getenv('WTS_API_EMAIL');
$password = getenv('WTS_API_PASSWORD');
$site = getenv('WTS_API_SITE');

$this->registerJs(<<<JS
    $.ajax({
        url: '{$url}/api/auth/token', 
        method: 'POST',
        data: {
            email: '{$email}',
            password: '{$password}',
            site: '{$site}'
        },
        success: function (response) {
            $('#wts_api_token').text(response.data.token);
        },
        error: function (xhr, status, error) {
            console.error('Ошибка запроса:', error);
        }
    });
JS);
