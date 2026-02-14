<?php

use yii\web\View;

/* @var $this View */
/* @var $currencies [] */
/* @var $currencyTitle string */
?>

<div class="exchange_numbers">
    <?php foreach ($currencies as $key => $currency): ?>
        <p>
            <span class="font_s_gold"><?= Yii::$app->formatter->asCurrency($currency, Yii::$app->geo->currencyTitle) ?></span>
            <span class="ml-1"><?= Yii::$app->formatter->asCurrency(1, $key) ?></span>
        </p>
    <?php endforeach; ?>
</div>