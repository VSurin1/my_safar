<?php

use common\models\avia\AviaLuggage;
use common\models\avia\AviaTicket;
use common\models\avia\search\AviaTicketForUserSearch;

/* @var $aviaTicket AviaTicket */
/* @var $aviaTicketBack AviaTicket|Bool */
/* @var $modelAviaTicketSearch AviaTicketForUserSearch */
/* @var $aviaLuggageHand AviaLuggage */
/* @var $aviaLuggageLuggage AviaLuggage */
/* @var $aviaLuggageOversize AviaLuggage */
/* @var $aviaOrderCountAdults */
/* @var $aviaOrderCountChildrens */
/* @var $aviaOrderCountBabys */

?>

<div class="col-12">
    <div class="flight-card d-flex bg-neutral-0 border border-neutral-40 rounded-4">
        <div class="flight-card__body d-flex flex-column gap-6 px-4 px-sm-6 py-6 flex-grow-1">
            <?= $this->render('_item-card', [
                'aviaTicket' => $aviaTicket,
                'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
            ]) ?>

            <?php if ($aviaTicketBack) { ?>
                <?= $this->render('_item-card', [
                    'aviaTicket' => $aviaTicketBack,
                    'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                    'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                    'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                ]) ?>
            <?php } ?>
        </div>
		<div class="flight-card__footer avia__price-block d-flex flex-column justify-content-center bg-primary-5p px-4 px-sm-6 py-6 text-center text-md-start <?= !Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() ? 'sale' : '' ?>">
            <?= $this->render('_item-price', [
                'aviaTicket' => $aviaTicket,
                'aviaTicketBack' => $aviaTicketBack,
                'modelAviaTicketSearch' => $modelAviaTicketSearch,
            ]) ?>

            <?php
                $link = '/avia/checkout/?aviaTicketId=' . $aviaTicket->id .'&aviaOrderCountAdults=' . $aviaOrderCountAdults . '&aviaOrderCountChildrens=' . $aviaOrderCountChildrens . '&aviaOrderCountBabys=' . $aviaOrderCountBabys;
                if ($aviaTicketBack) {
                    $link = '/avia/checkout/?aviaTicketId=' . $aviaTicket->id .'&aviaTicketBackId=' . $aviaTicketBack->id .'&aviaOrderCountAdults=' . $aviaOrderCountAdults . '&aviaOrderCountChildrens=' . $aviaOrderCountChildrens . '&aviaOrderCountBabys=' . $aviaOrderCountBabys;
                }
            ?>
            <a href="<?= $link ?>"
               class="btn btn-book btn-outline-primary py-3 px-6 d-inline-flex align-items-center gap-1 justify-content-center unique-hover-btn"
            >
                <?= Yii::t('app', 'Забронировать') ?>
            </a>

            <?= $this->render('_item-price-agent', [
                'aviaTicket' => $aviaTicket,
                'aviaTicketBack' => $aviaTicketBack,
                'modelAviaTicketSearch' => $modelAviaTicketSearch,
            ]) ?>
        </div>
    </div>
</div>