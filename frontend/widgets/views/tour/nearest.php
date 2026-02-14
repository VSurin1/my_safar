<?php
use common\models\guide\Guide;
use common\models\tour\TourNearest;
use common\models\tour\TourNearestStatistic;

/** @var $data array */
/** @var $newData array */
/** @var $modelStatistic TourNearestStatistic */

$this->registerCssFile('@web/css/popup-upcoming-dates/date.css');
$this->registerJSFile('@web/js/popup-upcoming-dates/date.js');

$chunksCity = array_chunk($newData, 2); // Split the data array into chunks of 2 elements
?>

<script>
    const nearestCount = '<?= count($data); ?>';
    // Get the span element
    const spanElement = document.querySelector('.information-header__count-calendar');
    const spanElement2 = document.querySelector('.link-tours__count');


    // Set the value to 12
    spanElement.textContent = nearestCount;
    spanElement2.textContent = nearestCount;

</script>

<div id="data-modal" data-modal class="popup-date">
    <div data-simplebar class="popup-date__body">
        <div class="popup-date__content">
            <div class="popup-date__top top-popup-date">
                <button data-modal-close type="button" class="popup-date__close"></button>
                <div class="top-popup-date__label">
                    <div class="top-popup-date__circle">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path
                                d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z" />
                        </svg>
                    </div>
                    <h4 class="top-popup-date__title">Ближайшие даты</h4>
                </div>
                <p class="top-popup-date__description">
                    Мы подобрали Вам актуальные туры для быстрого и легкого бронирования.
                </p>
            </div>
            <div class="popup-date__cities">
                <?php $cities[0] = 'Все' ?>
                <?php foreach ($chunksCity as $chunk): ?>
                    <?php foreach ($chunk as $item): ?>
                        <?php $city = $item['item']->tourCore->tourCoreOneCityFrom->city; ?>
                        <?php $cities[$city->id] = $city->title; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <?php foreach ($cities as $key => $city) { ?>
                    <div class="button__city nearest_button_city <?= $key === 0 ? 'active' : '' ?>" data-city_id="<?= $key ?>"><a href="#"><?= $city ?></a></div>
                <?php } ?>
            </div>

            <?php foreach ($cities as $key => $city) { ?>
                <?php
                    if ($key == 0) {
                        $chunks = array_chunk($newData, 2);
                    } else {
                        $newDataChunk = [];
                        foreach ($newData as $newDatum) {
                            if ($newDatum['item']->tourCore->tourCoreOneCityFrom->city->id != $key) {
                                continue;
                            }

                            $newDataChunk[] = $newDatum;
                        }

                        $chunks = array_chunk($newDataChunk, 2);
                    }
                ?>
                <div class="popup-date__body-slider <?= $key > 0 ? 'hidden' : '' ?>" data-city_id="<?= $key ?>">
                    <div class="pre_loader_nearest_date" style="display: flex; justify-content: center;">
                        <div style="display:flex;-webkit-flex:0 1 auto;flex:0 1 auto;-webkit-flex-direction:column;flex-direction:column;-webkit-flex-grow:1;flex-grow:1;-webkit-flex-shrink:0;flex-shrink:0;-webkit-flex-basis:25%;flex-basis:25%;max-width:25%;-webkit-align-items:center;align-items:center;-webkit-justify-content:center;justify-content:center;" data-reactid=".1.d"><div data-reactid=".1.d.0"><div style="width:60px;height:60px;position:relative;" data-reactid=".1.d.0.0"><div style="width:60px;height:60px;border:6px solid #4DAF7C;opacity:0.4;border-radius:100%;perspective:800px;animation:anim_131668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.0"></div><div style="width:60px;height:60px;border:6px solid #4DAF7C;opacity:0.4;border-radius:100%;perspective:800px;animation:anim_141668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.1"></div></div></div></div>
                    </div>
                    <div class="popup-date__slider swiper" style="display: none">
                        <div class="popup-date__wrapper swiper-wrapper">
                            <?php foreach ($chunks as $chunk): ?>
                                <div class="popup-date__slide swiper-slide">
                                    <div class="popup-date__items-cards">
                                        <?php foreach ($chunk as $item): ?>
                                            <?php
                                                    if (empty($item['item']->tourCore->tourCoreOneCityFrom->city->title) || empty($item['item']->tourCore->tourCoreOneCityTo->city->title)) {
                                                    continue;
                                                }

                                                $fromCityId = $item['item']->tourCore->tourCoreOneCityFrom->city->id;
                                                $toCityId = $item['item']->tourCore->tourCoreOneCityTo->city->id;
                                                $numberOfNights = $item['item']->tourCore->number_of_nights;
                                                $startDate = date('d.m.Y', strtotime($item['item']->start_date));



                                            //TODO DEFAULT DATA FOR NEAREST
                                            $object = new stdClass();
                                            $object->number_of_adults = 1;
                                            $object->number_of_children = 0;
                                            $object->number_of_baby = 0;
                                            $object->types_room = 1;
                                            $object->transfer_type = 1;
                                            $object->tour = $item['item'];
                                            $object->to_city = $toCityId;

                                            $modelPackage = $item['item']->tourCore->package;
                                            if ($modelPackage) {
                                                $modelPackage->loadPackageOrder($object);
                                            }

                                            $food = 0;
                                            if (in_array($item['item']->tourCore->food, \common\models\TourCore::getFoodArray())) {
                                                $food = $item['item']->tourCore->food;
                                            }

                                            $link = '/tour/index/?TourForm%5Bfrom_city%5D='.$fromCityId.'&TourForm%5Bform_tour_id%5D='.$item['item']->tourCore->id.'&TourForm%5Bnumber_of_nights%5D='.$numberOfNights.'&TourForm%5Bnumber_of_adults%5D=1&TourForm%5Bnumber_of_children%5D=0&TourForm%5Bnumber_of_baby%5D=0&TourForm%5Btypes_room%5D=1&TourForm%5Bstart_date%5D='.$startDate.'&visa='.$item['item']->tourCore->visa.'&food='.$food.'&frontend%5Cmodels%5Cform%5CTourForm%5Bhas_guide%5D=1&TourForm%5Btype_tour%5D=0';

                                                $class = 'card-date_verification';
                                                if ($item['guide']->status == Guide::STATUS_PRO) {
                                                //    $class = 'card-date_user-profi';
                                                } else if ($item['guide']->status == Guide::STATUS_TOP) {
                                                //    $class = 'card-date_user-top';
                                                } else if ($item['guide']->verified == Guide::VERIFIED) {
                                                //    $class = 'card-date_verification';
                                                }
                                            ?>
                                            <a href="<?= $link ?>" class="popup-date__card card-date <?= $class ?>">
                                                <div class="card-date__avatar">
                                                    <?php if ($item['item']->tourCore->logo) { ?>
                                                        <picture>
                                                            <source class="webpSource" srcset="<?= $item['item']->tourCore->getTourLogoLink() ?>" type="image/webp">
                                                            <img src="<?= $item['item']->tourCore->getTourLogoLink() ?>"
                                                                alt="photo user date card" loading="lazy" onerror="ImgError(this)">
                                                        </picture>
                                                    <?php } else { ?>
                                                        <picture>
                                                            <source srcset="/img/gids/no-photo.webp" type="image/webp"><img src="/img/gids/no-photo.webp"
                                                                alt="photo user date card" loading="lazy">
                                                        </picture>
                                                    <?php } ?>

                                                    <?php if ($item['guide']->verified == 1 && false) { ?>
                                                        <div class="card-date__verification-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                                                <path
                                                                    d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                                            </svg>
                                                        </div>
                                                    <?php } ?>
                                                </div>

                                                <?php if ($item['guide']->status == Guide::STATUS_PRO && false) { ?>
                                                    <div class="card-date__user-label-profi">Profi</div>
                                                <?php } else if ($item['guide']->status == Guide::STATUS_TOP && false) { ?>
                                                    <div class="card-date__user-label-top">Top</div>
                                                <?php } ?>

                                                <div class="card-date__content">
                                                    <!-- <div class="card-date__content_experience">Стаж: <?= Yii::$app->i18n->format('{n, plural, =0{# лет} =1{# год} one{# год} few{# года} many{# лет} other{# лет}}', ['n' => $item['guide']->leader_group_work_experience], 'ru_RU') ?></div> -->
                                                    <div class="card-date__content_feedback">5.0 <svg width="12" height="13" viewBox="0 0 12 13"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.43935 0.951945C5.52517 0.667486 5.92795 0.667485 6.01377 0.951944L7.12153 4.62354C7.15975 4.7502 7.27644 4.83688 7.40875 4.83688H11.0382C11.3234 4.83688 11.4477 5.1974 11.223 5.37315L8.24945 7.69978C8.15201 7.77602 8.11137 7.90426 8.1471 8.02271L9.27375 11.7569C9.35833 12.0372 9.0323 12.2603 8.80167 12.0798L5.91143 9.81841C5.80283 9.73344 5.65029 9.73344 5.5417 9.81841L2.65146 12.0798C2.42083 12.2603 2.09479 12.0372 2.17938 11.7569L3.30602 8.02271C3.34176 7.90426 3.30112 7.77602 3.20368 7.69978L0.230088 5.37315C0.00546461 5.1974 0.129744 4.83688 0.414954 4.83688H4.04438C4.17669 4.83688 4.29337 4.7502 4.33159 4.62354L5.43935 0.951945Z"
                                                                fill="#FCC943" />
                                                        </svg></div>
                                                    <time class="card-date__date" datetime="<?= date('d-m-Y', strtotime($item['item']->start_date)) ?>"><?= date('d-m-Y', strtotime($item['item']->start_date)) ?></time>
                                                    <div class="card-date__date-cities">
                                                        <div class="card-date__date-city-from"><?= $item['item']->tourCore->title ?></div>
                                                        <!--<span>-</span>-->
                                                        <!--<div class="card-date__date-city-to"><?= $item['item']->tourCore->tourCoreOneCityTo->city->title ?></div> -->
                                                    </div>
                                                    <div class="card-date__user-info">
                                                        <!-- <div class="card-date__user-name"><?= $item['guide']->leader_group ?></div>-->
                                                    </div>
                                                    <div class="card-date__information">
                                                        <div class="card-date__count-days">Дней: <span><?= $numberOfNights ?></span></div>
                                                        <div class="card-date__number-places">Мест: <span><?= $item['item']->number_of_seats ?></span></div>
                                                    </div>
                                                    <div class="card-date__total-price">
                                                        <?php if (!empty($item['item']->tourCore->package)) { ?>
                                                            <span><?= \common\helpers\CurrencyHelper::convertToCurrentCurrency($modelPackage->getPrice()) ?></span>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="card-date__buttons">
                                                        <div class="card-date__button card-date__button_order" style="margin-right: inherit">
                                                            <svg width="27" height="26" viewBox="0 0 27 26" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <mask id="mask0_431_374" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                                                    width="27" height="26">
                                                                    <rect x="0.226562" width="26" height="26" fill="#D9D9D9" />
                                                                </mask>
                                                                <g mask="url(#mask0_431_374)">
                                                                    <path
                                                                        d="M5.64323 23.8335C5.0474 23.8335 4.53733 23.6213 4.11302 23.197C3.68872 22.7727 3.47656 22.2627 3.47656 21.6668V8.66683C3.47656 8.071 3.68872 7.56093 4.11302 7.13662C4.53733 6.71232 5.0474 6.50016 5.64323 6.50016H7.8099C7.8099 5.00155 8.33802 3.72412 9.39427 2.66787C10.4505 1.61162 11.728 1.0835 13.2266 1.0835C14.7252 1.0835 16.0026 1.61162 17.0589 2.66787C18.1151 3.72412 18.6432 5.00155 18.6432 6.50016H20.8099C21.4057 6.50016 21.9158 6.71232 22.3401 7.13662C22.7644 7.56093 22.9766 8.071 22.9766 8.66683V21.6668C22.9766 22.2627 22.7644 22.7727 22.3401 23.197C21.9158 23.6213 21.4057 23.8335 20.8099 23.8335H5.64323ZM5.64323 21.6668H20.8099V8.66683H5.64323V21.6668ZM13.2266 15.1668C14.7252 15.1668 16.0026 14.6387 17.0589 13.5825C18.1151 12.5262 18.6432 11.2488 18.6432 9.75016H16.4766C16.4766 10.6529 16.1606 11.4203 15.5286 12.0522C14.8967 12.6842 14.1293 13.0002 13.2266 13.0002C12.3238 13.0002 11.5564 12.6842 10.9245 12.0522C10.2925 11.4203 9.97656 10.6529 9.97656 9.75016H7.8099C7.8099 11.2488 8.33802 12.5262 9.39427 13.5825C10.4505 14.6387 11.728 15.1668 13.2266 15.1668ZM9.97656 6.50016H16.4766C16.4766 5.59739 16.1606 4.83002 15.5286 4.19808C14.8967 3.56613 14.1293 3.25016 13.2266 3.25016C12.3238 3.25016 11.5564 3.56613 10.9245 4.19808C10.2925 4.83002 9.97656 5.59739 9.97656 6.50016Z"
                                                                        fill="#207592" />
                                                                </g>
                                                            </svg>
                                                            <span class="btn-order-fg4524">
                                                                Заказать
                                                            </span>
                                                        </div>
                                                        <div class="card-date__button card-date__button_call d-none">
                                                            <svg width="22" height="21" viewBox="0 0 22 21" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M20.0716 14.4433C18.6366 14.4433 17.2482 14.21 15.9532 13.79C15.5449 13.65 15.0899 13.755 14.7749 14.07L12.9432 16.3683C9.64156 14.7933 6.5499 11.8183 4.9049 8.4L7.1799 6.46333C7.4949 6.13667 7.58823 5.68167 7.4599 5.27333C7.02823 3.97833 6.80656 2.59 6.80656 1.155C6.80656 0.525 6.28156 0 5.65156 0H1.6149C0.984896 0 0.226562 0.28 0.226562 1.155C0.226562 11.9933 9.2449 21 20.0716 21C20.8999 21 21.2266 20.265 21.2266 19.6233V15.5983C21.2266 14.9683 20.7016 14.4433 20.0716 14.4433Z"
                                                                    fill="#ef4050" />
                                                            </svg>
                                                            <span class="btn-call-4576g">Связаться</span>
                                                            <div class="choose-call-number">
                                                                <div class="choose-call-number-close">
                                                                    <xml version="1.0" encoding="UTF-8">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1"
                                                                        viewBox="0 0 24 24" width="512" height="512">
                                                                        <path
                                                                            d="m15.854,8.854l-3.146,3.146,3.146,3.146c.195.195.195.512,0,.707-.098.098-.226.146-.354.146s-.256-.049-.354-.146l-3.146-3.146-3.146,3.146c-.098.098-.226.146-.354.146s-.256-.049-.354-.146c-.195-.195-.195-.512,0-.707l3.146-3.146-3.146-3.146c-.195-.195-.195-.512,0-.707s.512-.195.707,0l3.146,3.146,3.146-3.146c.195-.195.512-.195.707,0s.195.512,0,.707Zm8.146,3.146c0,6.617-5.383,12-12,12S0,18.617,0,12,5.383,0,12,0s12,5.383,12,12Zm-1,0c0-6.065-4.935-11-11-11S1,5.935,1,12s4.935,11,11,11,11-4.935,11-11Z" />
                                                                    </svg>
                                                                </div>
                                                                <span class="choose-call-number-name">
                                                                    <b>Номер менеджера</b>
                                                                </span>
                                                                <span class="choose-call-number-phone"><img src="<?php Yii::getAlias('@web') ?>/img/popup/upcoming-dates/phone.webp" alt="phone"><?= $item['guide']->manager_phone ?></span>
                                                                <div class="choose-call-number-phone-line"></div>
                                                                <span class="choose-call-number-name">
                                                                    <b>Номер гида</b>
                                                                </span>
                                                                <span class="choose-call-number-phone"><img src="<?php Yii::getAlias('@web') ?>/img/popup/upcoming-dates/phone.webp" alt="phone"><?= $item['guide']->guide_phone ?></span>
                                                                <?php if (!empty($item['guide']->social_telegram_link)) { ?>
                                                                    <div class="choose-call-number-phone-line"></div>
                                                                    <span class="choose-call-number-name">
                                                                        <b>Telegram</b>
                                                                    </span>
                                                                    <span class="choose-call-telegram" onclick="window.open('https://t.me/<?= $item['guide']->social_telegram_link ?>', '_blank')"><img src="<?php Yii::getAlias('@web') ?>/img/popup/upcoming-dates/telegram.webp" alt="phone">Связаться</span>
                                                                <?php } ?>
                                                                <?php if (!empty($item['guide']->whatsapp)) { ?>
                                                                    <div class="choose-call-number-phone-line"></div>
                                                                    <span class="choose-call-number-name">
                                                                        <b>WhatsApp</b>
                                                                    </span>
                                                                    <span class="choose-call-whatsapp" onclick="window.open('https://wa.me/<?= str_replace(' ', '', $item['guide']->whatsapp) ?>', '_blank')"><img src="<?php Yii::getAlias('@web') ?>/img/popup/upcoming-dates/whatsapp.webp" alt="phone">Связаться</span>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="popup-date__pagination"></div>
                    <div class="popup-date__buttons-slider">
                        <button type="button" class="popup-date__swiper-button-prev">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="24" height="24" />
                                <path d="M14.5 17L9.5 12L14.5 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button type="button" class="popup-date__swiper-button-next">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="24" height="24" />
                                <path d="M14.5 17L9.5 12L14.5 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
function ImgError(imgElement) {
    imgElement.src = "/img/gids/no-photo.png";
    imgElement.onerror = "";
    imgElement.classList.add('404');

    var pictureElement = imgElement.closest('picture');
    if (pictureElement) {
        var sourceElement = pictureElement.querySelector('.webpSource');
        if (sourceElement) {
            sourceElement.classList.add('404');
            sourceElement.srcset = "/img/gids/no-photo.png";
        }
    }

    return true;
}
</script>

<style>
    .btn-call-4576g {
        color: #ef4050 !important;
    }
    .btn-order-fg4524 {
        min-height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 25px;
        padding: 0px 18px;
        line-height: 27px;
        padding-top: 1px;
        padding-bottom: 4px;
        background: #3ec143;
        transition: all 0.7s;
        cursor: pointer;
        margin-top: 5px!important;
        border: 1px solid #3ec143;
    }
    .btn-order-fg4524:hover {
        background-color: transparent;
        border: 1px solid #3ec143;
    }
    .card-date__button_order span {
        color: #ffffff;
        width: 108px;
    }
    .card-date__button_order:hover span{
        color: #3ec143;
        text-decoration: none;
    }
    .card-date__button_order svg {
        display: none !important;
    }
    .popup-date__cities {
        width: 75%;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        border-radius: 10px;
        margin-bottom: 35px;
    }
    .popup-date__cities .button__city {
        display: flex;
        justify-content: center;
        border: 1px solid rgb(16 64 80 / 31%);
        border-radius: 8px;
        color: #104050;
        width: 150px;
        margin: 0px 12px;
    }
    .popup-date__cities .button__city.active {
        color: #fff;
        background: #2575bf;
    }
    .popup-date__cities .button__city a {
        width: 100%;
        text-align: center;
        padding: 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        border-radius: 8px;
        font-size: 16px;
    }
    .popup-date__cities .button__city:hover > a {
        color: #fff;
        background: #2575bf;
        transition: 0.5s;
    }
</style>