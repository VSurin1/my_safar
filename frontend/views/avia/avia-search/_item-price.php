<?php

use common\models\avia\AviaTicket;
use common\models\avia\search\AviaTicketForUserSearch;

/* @var $aviaTicket AviaTicket */
/* @var $aviaTicketBack AviaTicket|Bool */
/* @var $modelAviaTicketSearch AviaTicketForUserSearch */

$priceWithSale = $aviaTicket->priceWithSale;
$price = $aviaTicket->price;
if ($aviaTicketBack && $modelAviaTicketSearch->date_back) {
    $priceWithSale = $aviaTicket->priceWithSale + $aviaTicketBack->priceWithSale;
    $price = $aviaTicket->price + $aviaTicketBack->price;
}
?>

<?php if (($priceWithSale < $price) && $priceWithSale > 0) { ?>
    <div class="search__discaunt"><?= Yii::t('app', 'Цена с учетом Вашей скидки') ?></div>
    <p class="clr-neutral-200 text-decoration-line-through avia__price-origin"> $<?= $price ?> </p>
<?php } ?>

<div class="d-flex align-items-center justify-content-center gap-2 mb-6">
    <div class="mb-0 clr-neutral-700 avia__price-sale">
        <?php if (($priceWithSale < $price) && $priceWithSale > 0) { ?>
            $<?= $priceWithSale ?>
        <?php } else { ?>
            $<?= $price ?>
        <?php } ?>
    </div>
</div>