<?php

use common\models\avia\AviaTicket;
use yii\web\View;

/* @var $aviaTicket AviaTicket */
?>

<div class="col-12">
    <div class="flight-card d-md-flex bg-neutral-0 border border-neutral-40 rounded-4">
        <div class="flight-card__body d-flex flex-column gap-6 px-4 px-sm-6 py-6 flex-grow-1">
            <div class="flight-card__schedule d-md-flex gap-6">
                <div class="d-flex gap-3 gap-md-7 text-center text-md-start flex-grow-2"
                     style="margin-right: 40px;">
                    <div class="d-grid place-content-center w-15 h-15 rounded-circle bg-neutral-0 box-shadow mx-auto ms-md-0">
                        <img src="./assets/img/brand-11.png" alt="image"
                             class="img-fluid object-fit-contain">
                    </div>
                </div>
                <div class="d-flex flex-md-column justify-content-between gap-2 my-6 my-md-0 flex-grow-1">
                    <span class="d-block clr-primary-300"> Откуда </span>
                    <h4 class="mb-0"> 12:10 am </h4>
                    <span class="d-block clr-neutral-700"> <?= $aviaTicket->cityDeparture->title ?>, <b class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-title="Название авиакомпании" data-bs-content="<?= $aviaTicket->aviaAirline->name ?? '' ?>">WAW</b> </span>
                </div>
                <div class="d-flex flex-column gap-2 flex-grow-1">
                    <div class="d-grid place-content-center w-12 h-12 box-shadow rounded-circle">
                        <div class="d-grid place-content-center w-10 h-10 bg-primary-50 clr-primary-300 rounded-circle">
                            <span>
                                <svg width="20" height="20" viewBox="0 0 16 16" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path fill="#243756" d="M12.57 2.26c-0.65 0.29-1.66 0.85-2.8 1.5l-5.46-0.76c-0.093-0.014-0.2-0.022-0.309-0.022-0.211 0-0.414 0.030-0.607 0.086l-1.185 0.336c-0.1 0-0.1 0.1 0 0.14l4.56 2c-1.54 0.92-2.91 1.76-3.51 2.14-0.13 0.082-0.288 0.13-0.458 0.13-0.094 0-0.184-0.015-0.268-0.042l-1.194-0.378c-0.086-0.031-0.186-0.049-0.29-0.049s-0.204 0.018-0.296 0.051l-0.754 0.308 2.52 2.1c0.152 0.127 0.349 0.205 0.565 0.205 0.129 0 0.251-0.028 0.361-0.077 1.204-0.538 4.374-1.998 6.734-3.228 5.24-2.78 5.82-3.26 5.82-3.7 0-0.69-2-1.4-3.43-0.74z"></path>
                                    <path fill="#243756" d="M0 13h16v1h-16v-1z"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <span class="d-block fw-medium"> Прямой </span>
                </div>
                <div class="d-flex flex-md-column justify-content-between gap-2 my-6 my-md-0 flex-grow-1">
                    <span class="d-block clr-primary-300"> Куда </span>
                    <h4 class="mb-0"> 07:20 am </h4>
                    <span class="d-block clr-neutral-700"> <?= $aviaTicket->cityArrival->title ?>, <b  class="info-popover" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-title="Рейс" data-bs-content="<?= $aviaTicket->flight_name ?>">TIA</b> </span>
                </div>
            </div>
            <div class="flight-card__info text-center">
                <p class="mb-0"> Багаж : <span class="clr-tertiary-500">12 кг</span>
                </p>
                <p class="mb-0"> Класс: <span class="clr-primary-300"><?= $aviaTicket->class ?></span>
                </p>
                <p class="mb-0 d-flex">
                    В пути: <span class="d-block clr-neutral-500" style="padding-left: 5px;">02h 15 min </span>
                </p>
            </div>
        </div>
		<div class="flight-card__footer avia__price-block d-md-flex flex-column justify-content-center bg-primary-5p px-4 px-sm-6 py-6 text-center text-md-start">
            <div class="search__discaunt">Цена с учетом Вашей скидки</div>
            <?php if (($aviaTicket->priceWithSale < $aviaTicket->price) && $aviaTicket->priceWithSale > 0) { ?>
                <p class="clr-neutral-200 text-decoration-line-through avia__price-origin"> $<?= $aviaTicket->price ?> </p>
            <?php } ?>

            <div class="d-flex align-items-center justify-content-center gap-2 mb-6">
                <div class="mb-0 clr-neutral-700 avia__price-sale">
                    <?php if (($aviaTicket->priceWithSale < $aviaTicket->price) && $aviaTicket->priceWithSale > 0) { ?>
                        $<?= $aviaTicket->priceWithSale ?>
                    <?php } else { ?>
                        $<?= $aviaTicket->price ?>
                    <?php } ?>
                </div>
            </div>
            <a href="/avia/checkout/?aviaTicketId=<?= $aviaTicket->id ?>"
               class="btn btn-book btn-outline-primary py-3 px-6 d-inline-flex align-items-center gap-1 justify-content-center">
                Забронировать </a>
        </div>
    </div>
</div>

<?php

$this->registerJs('
    $(document).ready(function(){
        $(".info-popover").popover({
            html:true
        });
    });
', View::POS_READY);

?>