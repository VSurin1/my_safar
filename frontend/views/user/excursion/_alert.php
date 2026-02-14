<?php

/* @var int $id */
?>

<p>
    Ваша оплата прошла успешно
    Ваучер у Вас уже на почте.
</p>
<p>
    Также Вы можете скачать ваучер здесь
</p>
<p>
    <span style="color: #a52a2a;"><b>Внимание!</b></span>
    Визу сможете скачать по готовности в личном кабинете
</p>
<p>
    Спасибо за доверие, хорошего дня!
</p>

<a class="btn btn-success btn-lg"
   href="/uploads/excursion/vouchers/<?= $id ?>/voucher.pdf"
   style="margin-top: 15px;"
   target="_blank"
>
    <span class="icon-import"></span> Скачать ваучер
</a>