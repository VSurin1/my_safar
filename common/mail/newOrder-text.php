<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $orderId int */

Yii::$app->urlManager->setBaseUrl(getenv('APP_BACK_URL'));
$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['order/view', 'id' => $orderId]);
Yii::$app->urlManager->setBaseUrl(getenv('APP_FRONT_URL'));
?>
Перейдите по ссылке ниже, чтобы подтвердить бронирование:

<?= Html::a(Html::encode($verifyLink), $verifyLink) ?>
