<?php

/* @var int $id */
?>

<p>
    <?= Yii::t('app', 'Ваша оплата прошла успешно <br>Ваучер у Вас уже на почте.') ?>
</p>
<p>
    <?= Yii::t('app', 'Также Вы можете скачать ваучер здесь') ?>
</p>
<p>
    <?= Yii::t('app', '<span style="color: #a52a2a;"><b>Внимание!</b></span><br>Визу сможете скачать в личном кабинете <b>за 48 часов</b> до вылета') ?>
</p>
<p>
    <?= Yii::t('app', 'Спасибо за доверие, хорошего дня!') ?>
</p>

<a class="btn btn-success btn-lg"
   href="/uploads/vouchers/<?= $id ?>/voucher.pdf"
   style="margin-top: 15px;"
   target="_blank"
>
    <span class="icon-import"></span> <?= Yii::t('app', 'Скачать ваучер') ?>
</a>