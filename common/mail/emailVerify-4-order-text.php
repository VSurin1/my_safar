<?php

/* @var $this yii\web\View */
/* @var $verification_token string */
/* @var $token string */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['basket/verify-email', 'token' => $verification_token]);
$detailLink = Yii::$app->urlManager->createAbsoluteUrl(['basket/view', 'token' => $token]);
?>
Здравствуйте,

Перейдите по ссылке ниже, чтобы подтвердить свою электронную почту:

<?= $verifyLink ?>

Детали заказа доступны по ссылке ниже:

<?= $detailLink ?>