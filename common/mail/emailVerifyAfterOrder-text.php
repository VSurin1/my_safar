<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $password string */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
?>

Здравствуйте <?= Html::encode($user->userDetail->full_name) ?>

Вы почти завершили свой заказ, пожалуйста подтвердите свою почту для успешного заказа.

Ниже вы найдете ссылку для подтверждения и доступы для входа которые вы указали при оформлении.

Ссылка:
<?= Html::a(Html::encode($verifyLink), $verifyLink) ?>

Ваши доступы для входа:
Логин: <?= Html::encode($user->email) ?>
Пароль: <?= Html::encode($password) ?>