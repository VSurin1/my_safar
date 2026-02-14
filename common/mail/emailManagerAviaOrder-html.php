<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $logo \common\models\voucher\VoucherLogo */
?>

<div id=":nz" class="a3s aiL ">
    <div id="m_4728099936501142448:2am" aria-label="Текст письма" role="textbox" aria-multiline="true" style="direction:ltr;min-height:537px" aria-owns=":2dh" aria-controls=":2dh">
        <div id="m_4728099936501142448:2am" aria-label="Текст письма" role="textbox" aria-multiline="true" style="direction:ltr;min-height:537px" aria-owns=":2dh" aria-controls=":2dh">
            <div class="adM"></div>
            <div style="width:600px;margin:0 auto">
                <div class="adM"></div>
                <div>
                    <div class="adM"></div>
                    <div style="padding-top:12px">
                        <div class="adM"></div>
                        <?php if(isset($logo->logo)) { ?>
                            <img src="<?= $logo->getVoucherLogo(); ?>" alt="logo" style="width:80px;margin:0 auto;display:block;margin-top:12px" class="CToWUd" data-bit="iit">
                        <?php } ?>
                    </div>
                </div>
                <div>
                    <h1 style="font-weight:700;font-size:18px;line-height:131%;color:#43454d;margin-top:25px;text-align:center;margin-bottom:20px">
                        Новый заказ визы. От пользователя: <?= $user->userDetail->full_name
                            ? $user->userDetail->full_name
                            : Html::encode($user->userDetail->last_name) . ' ' . Html::encode($user->userDetail->first_name) ?>
                    </h1>
                    <h2 style="font-weight:400;font-size:12px;line-height:131%;text-transform:uppercase;color:#acacac;margin-left:122px;margin-top:25px">
                        Информация
                    </h2>
                    <div style="font-style:normal;font-weight:400;font-size:14px;line-height:150%;color:#000000;margin-left:122px;padding-bottom:35px">
                        Имя заказчика: <?= $user->userDetail->full_name
                            ? $user->userDetail->full_name
                            : Html::encode($user->userDetail->last_name) . ' ' . Html::encode($user->userDetail->first_name) ?> <br>
                        Номер телефона: <?= $user->userDetail->phone ?> <br>
                        Почта: <?= $user->email ?> <br><br>
                        Перейти к просмотру: <br>
                        <a href="https://info-ourtest.wts.online/visa/order/users" target="_blank">https://ourtest.wts.online/order</a>
                    </div>
                </div>
                <div style="padding:20px;background: #673d3e0a;text-align:center;font-style:normal;font-weight:400;font-size:13px;line-height:15px;color:#43454d">
                    <?= date('Y') ?>
                </div>
                <div class="yj6qo"></div>
                <div class="adL"></div>
            </div>
            <div class="adL"></div>
        </div>
        <div class="adL"></div>
    </div>
    <div class="adL"></div>
</div>