<?php

$this->registerCssFile("@web/css/subscription/expired-style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);
$this->title = 'Истек срок подписки';
?>

<div class="card bg-gradient-danger"
     style="position: absolute;top: 80px;left: 50%;transform: translateX(-26%);width: 500px;">
    <div class="card-header"><h3 class="card-title">Ваша подписка не активная</h3></div>
    <div class="card-body"> Пожалуйста продлите подписку, чтобы использовать весь перечень возможностей
        <a href="/subscription/index" class="btn btn-block btn-outline-danger btn-sm" style=" color: #ffffff; border-color: #ffffff; width: 200px; margin-top: 15px; ">
            Продлить подписку
        </a>
    </div>
</div>