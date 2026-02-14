<?php

use common\components\payments\freedompay\FreedomPay;

/* @var $freedomPay FreedomPay */

echo $freedomPay->buttonPay([
    'name' => 'Оплатить картой',
    'class' => 'btn btn-success btnPay',
    'style' => 'display: none'
]);

?>

<div class="loader-container">
    <div class="loader"></div>
</div>

<style>
.btnPay {display: none}
.loader-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Занимает 100% высоты экрана */
}

.loader {
    border: 4px solid rgba(0, 0, 0, 0.1);
    border-left: 4px solid #000;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
    document.querySelector('.btnPay ').click();
</script>