<?php

/* @var $dataAllGuides array */
?>

<div class="date-second">
    <div class="pre_loader_nearest_date" style="display: flex; justify-content: center;">
        <div style="display:flex;-webkit-flex:0 1 auto;flex:0 1 auto;-webkit-flex-direction:column;flex-direction:column;-webkit-flex-grow:1;flex-grow:1;-webkit-flex-shrink:0;flex-shrink:0;-webkit-flex-basis:25%;flex-basis:25%;max-width:25%;-webkit-align-items:center;align-items:center;-webkit-justify-content:center;justify-content:center;" data-reactid=".1.d"><div data-reactid=".1.d.0"><div style="width:60px;height:60px;position:relative;" data-reactid=".1.d.0.0"><div style="width:60px;height:60px;border:6px solid #5090cb;opacity:0.4;border-radius:100%;perspective:800px;animation:anim_131668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.0"></div><div style="width:60px;height:60px;border:6px solid #5090cb;opacity:0.4;border-radius:100%;perspective:800px;animation:anim_141668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.1"></div></div></div></div>
    </div>
    <div class="date-second__slider swiper" style="visibility: hidden;">
        <div class="date-second__wrapper swiper-wrapper">
            <?php foreach ($dataAllGuides as $item) { ?>
                <?php
                if (empty($item['item']->tourCore->tourCoreOneCityFrom->city->title) || empty($item['item']->tourCore->tourCoreOneCityTo->city->title)) {
                    continue;
                }

                $fromCityId = $item['item']->tourCore->tourCoreOneCityFrom->city->id;
                $toCityId = $item['item']->tourCore->tourCoreOneCityTo->city->id;
                $fromCity = $item['item']->tourCore->tourCoreOneCityFrom->city->title;
                $toCity = $item['item']->tourCore->tourCoreOneCityTo->city->title;
                $numberOfNights = $item['item']->tourCore->number_of_nights;
                $startDate = date('d.m.Y', strtotime($item['item']->start_date));
                $date = date('d M', strtotime($item['item']->start_date));
                $numberOfSeats = $item['item']->number_of_seats;


                //TODO DEFAULT DATA FOR NEAREST
                $object = new stdClass();
                $object->number_of_adults = 1;
                $object->number_of_children = 0;
                $object->number_of_baby = 0;
                $object->types_room = 1;
                $object->transfer_type = 1;
                $object->tour = $item;
                $object->to_city = $toCityId;

                $modelPackage = $item['item']->tourCore->package;
                if ($modelPackage) {
                    $modelPackage->loadPackageOrder($object);
                }

                $food = 0;
                if (in_array($item['item']->tourCore->food, \common\models\TourCore::getFoodArray())) {
                    $food = $item['item']->tourCore->food;
                }

                $link = '/tour/index/?TourForm%5Bfrom_city%5D='.$fromCityId.'&TourForm%5Bform_tour_id%5D='.$item['item']->tourCore->id.'&TourForm%5Bnumber_of_nights%5D='.$numberOfNights.'&TourForm%5Bnumber_of_adults%5D=1&TourForm%5Bnumber_of_children%5D=0&TourForm%5Bnumber_of_baby%5D=0&TourForm%5Btypes_room%5D=1&TourForm%5Bstart_date%5D='.$startDate.'&visa='.$item['item']->tourCore->visa.'&food='.$food.'&frontend%5Cmodels%5Cform%5CTourForm%5Bhas_guide%5D=1&TourForm%5Btype_tour%5D=0&page_size=10';
                ?>
                <?php if ($item['guide']->status == 1) { ?>
                    <a href="<?= $link ?>" class="date-second__card card-date-second card-date-second_profi swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $date ? 'price__block_active' : '' ?>" data-start_date="<?= $startDate ?>">
                        <!--<div class="card-date-second__user-label-profi">Profi</div>-->
                        <div class="card-date-second__avatar">
                            <?php if (!empty($item['item']->tourCore->logo)) { ?>
                                <picture>
                                    <source class="webpSource" srcset="<?= $item['item']->tourCore->getTourLogoLink() ?>" type="image/webp">
                                        <img src="<?= $item['item']->tourCore->getTourLogoLink() ?>" alt="photo" loading="lazy" onerror="ImgError(this)">
                                </picture>
                            <?php } else { ?>
                                <picture>
                                    <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo" loading="lazy">
                                </picture>
                            <?php } ?>
                            <?php if ($item['guide']->verified == 1 && false) { ?>
                                <div class="card-date-second__verification-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                    </svg>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-date-second__content">
                            <div class="card-date-second__user-info">
                               <!-- <div class="card-date-second__name"><?= $fromCity ?><span>-</span><?= $toCity ?></div> -->
                                <div class="card-date-second__name"><?= $item['item']->tourCore->title ?></div>
                                <div class="card-date-second__last-name"></div>
                            </div>
                            <div class="card-date-second__information">
                                <div class="card-date-second__count-days">Дней: <span><?= $numberOfNights ?></span></div>
                                <div class="card-date-second__count-places">Мест: <span><?= $numberOfSeats ?></span></div>
                            </div>
                            <div class="card-date-second__bottom">
                                <div class="card-date-second__date"><?= $date ?></div>
                                <div class="card-date-second__price">
                                    <?php if ($item['item']->tourCore->package) { ?>
                                        <?= \common\helpers\CurrencyHelper::convertToCurrentCurrency($item['item']->tourCore->package->getPrice()) ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php } else if ($item['guide']->status == 2) { ?>
                    <a href="<?= $link ?>" class="date-second__card card-date-second card-date-second_top swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $date ? 'price__block_active' : '' ?>" data-start_date="<?= $startDate ?>">
                        <!--<div class="card-date-second__user-label-top">Top</div>-->
                        <div class="card-date-second__avatar">
                            <?php if (!empty($item['item']->tourCore->logo)) { ?>
                                <picture>
                                    <source class="webpSource" srcset="<?= $item['item']->tourCore->getTourLogoLink() ?>" type="image/webp">
                                    <img src="<?= $item['item']->tourCore->getTourLogoLink() ?>" alt="photo" loading="lazy" onerror="ImgError(this)">
                                </picture>
                            <?php } else { ?>
                                <picture>
                                    <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo" loading="lazy">
                                </picture>
                            <?php } ?>
                            <?php if ($item['guide']->verified == 1 && false) { ?>
                                <div class="card-date-second__verification-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                    </svg>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-date-second__content">
                            <div class="card-date-second__user-info">
                                <!-- <div class="card-date-second__name"><?= $fromCity ?><span>-</span><?= $toCity ?></div> -->
                                <div class="card-date-second__name"><?= $item['item']->tourCore->title ?></div>
                                <div class="card-date-second__last-name"></div>
                            </div>
                            <div class="card-date-second__information">
                                <div class="card-date-second__count-days">Дней: <span><?= $numberOfNights ?></span></div>
                                <div class="card-date-second__count-places">Мест: <span><?= $numberOfSeats ?></span></div>
                            </div>
                            <div class="card-date-second__bottom">
                                <div class="card-date-second__date"><?= $date ?></div>
                                <?php if (!empty($item['item']->tourCore->package)) { ?>
                                    <div class="card-date-second__price"><?= \common\helpers\CurrencyHelper::convertToCurrentCurrency($item['item']->tourCore->package->getPrice()) ?></div>
                                <?php } ?>
                            </div>
                        </div>
                    </a>
                <?php } else { ?>
                    <a href="<?= $link ?>" class="date-second__card card-date-second card-date-second_verification swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $date ? 'price__block_active' : '' ?>" data-start_date="<?= $startDate ?>">
                        <div class="card-date-second__avatar">
                            <?php if (!empty($item['item']->tourCore->logo)) { ?>
                                <picture>
                                    <source class="webpSource" srcset="<?= $item['item']->tourCore->getTourLogoLink() ?>" type="image/webp">
                                        <img src="<?= $item['item']->tourCore->getTourLogoLink() ?>" alt="photo" loading="lazy" onerror="ImgError(this)">
                                </picture>
                            <?php } else { ?>
                                <picture>
                                    <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo" loading="lazy">
                                </picture>
                            <?php } ?>
                            <?php if ($item['guide']->verified == 1) { ?>
                                <div class="card-date-second__verification-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                    </svg>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-date-second__content">
                            <div class="card-date-second__user-info">
                                <!-- <div class="card-date-second__name"><?= $fromCity ?><span>-</span><?= $toCity ?></div> -->
                                <div class="card-date-second__name"><?= $item['item']->tourCore->title ?></div>
                                <div class="card-date-second__last-name"></div>
                            </div>
                            <div class="card-date-second__information">
                                <div class="card-date-second__count-days">Дней: <span><?= $numberOfNights ?></span></div>
                                <div class="card-date-second__count-places">Мест: <span><?= $numberOfSeats ?></span></div>
                            </div>
                            <div class="card-date-second__bottom">
                                <div class="card-date-second__date"><?= $date ?></div>
                                <div class="card-date-second__price">
                                    <?php if (!empty($item['item']->tourCore->package)) { ?>
                                        <?= \common\helpers\CurrencyHelper::convertToCurrentCurrency($item['item']->tourCore->package->getPrice()) ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            <?php } ?>
        </div>
        <div class="date-second__pagination"></div>
    </div>
</div>