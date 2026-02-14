<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $password string */
/* @var $logo \common\models\voucher\VoucherLogo */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
?>

<div id=":nz" class="a3s aiL ">
    <div id="m_4728099936501142448:2am" aria-label="Текст письма" role="textbox" aria-multiline="true"
         style="direction:ltr;min-height:537px" aria-owns=":2dh" aria-controls=":2dh">
        <div id="m_4728099936501142448:2am" aria-label="Текст письма" role="textbox" aria-multiline="true" style="direction:ltr;min-height:537px" aria-owns=":2dh" aria-controls=":2dh">
            <div class="adM"> </div>
            <div style="width:600px;margin:0 auto">
                <div class="adM"> </div>
                <div>
                    <div class="adM"> </div>
                    <div style="padding-top:12px">
                        <div class="adM"> </div>
                        <?php if(isset($logo->logo)) { ?>
                            <img src="<?= $logo->getVoucherLogo(); ?>" alt="logo" style="width:80px;margin:0 auto;display:block;margin-top:12px" class="CToWUd" data-bit="iit">
                        <?php } ?>
                    </div>
                </div>
                <div>
                    <h1 style="font-weight:700;font-size:18px;line-height:131%;color:#43454d;margin-top:25px;text-align:center;margin-bottom:20px">
                        Подтвердить почту для успешного заказа
                    </h1>
                    <h2 style="font-weight:400;font-size:12px;line-height:131%;text-transform:uppercase;color:#acacac;margin-left:122px">
                        Ваши доступы для входа
                    </h2>
                    <table style="background: #673d3e0a;border-radius:6px;width:360px;margin:0 auto">
                        <tbody>
                            <tr style="text-align:left">
                                <th style="color:#acacac;font-style:normal;font-weight:400;font-size:13px;line-height:131%;padding-left:20px;padding-bottom:10px;padding-top:10px">
                                    Логин
                                </th>
                                <th style="font-style:normal;font-weight:400;font-size:13px;line-height:131%;color:#000000;text-align:right;padding-right:20px;padding-bottom:10px;padding-top:10px">
                                    <?= Html::encode($user->email) ?>
                                </th>
                            </tr>
                            <tr style="text-align:left">
                                <th style="color:#acacac;font-style:normal;font-weight:400;font-size:13px;line-height:131%;padding-left:20px;padding-bottom:7px;padding-top:7px">
                                    Пароль
                                </th>
                                <th style="font-style:normal;font-weight:400;font-size:13px;line-height:131%;color:#000000;text-align:right;padding-right:20px;padding-bottom:7px;padding-top:7px">
                                    <?= Html::encode($password) ?>
                                </th>
                            </tr>
                        </tbody>
                    </table>

                    <a href="<?= Html::encode($verifyLink) ?>" style="width: 360px; margin: 0 auto; display: block; margin-top: 20px;"><?= $verifyLink ?></a>

                    <h2 style="font-weight:400;font-size:12px;line-height:131%;text-transform:uppercase;color:#acacac;margin-left:122px;margin-top:25px">
                        Информация
                    </h2>
                    <div style="font-style:normal;font-weight:400;font-size:14px;line-height:150%;color:#000000;margin-left:122px;padding-bottom:35px">
                        Здравствуйте <?= Html::encode($user->userDetail->full_name) ?> <br>

                        Вы почти завершили свой заказ, пожалуйста подтвердите свою почту для успешного заказа. <br>

                        Ниже вы найдете ссылку для подтверждения и доступы для входа которые вы указали при оформлении. <br>
                    </div>
                </div>
                <div style="padding:20px;background: #673d3e0a;text-align:center;font-style:normal;font-weight:400;font-size:13px;line-height:15px;color:#43454d">
                    <?= date('Y') ?>
                </div>
                <div class="yj6qo"></div>
                <div class="adL"> </div>
            </div>
            <div class="adL"> </div>
        </div>
        <div class="adL"> </div>
    </div>
    <div class="adL">
    </div>
</div>