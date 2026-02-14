<?php

use common\models\Tour;
use common\helpers\tour\TourPriceHelper;
use frontend\helpers\AdminPermission;
use frontend\helpers\Words;
use frontend\models\form\TourForm;
use frontend\widgets\BuyButton;
use common\models\modules\ModuleSettings;

/* @var $modelTour Tour */
/* @var $modelTourForm TourForm */
/* @var $roomTypePlacement Array */
/* @var $tourBaskets Array */
/* @var $moduleStateInstallment string */
/* @var $valuesWithKeysForModule ModuleSettings */
?>

<div class="search__item search__item__today new-search__item">
    <div class="search__box">
        <div class="search__setting">
            <div class="search__discaunt">
                <?= Yii::t('app', 'Цена с учетом Вашей скидки') ?>
            </div>
            <div class="search__price">
                <?php
                $tourPriceHelper = new TourPriceHelper($modelTour, [
                    'countAdults' => $modelTourForm->number_of_adults ?? 0,
                    'countChildren' => $modelTourForm->number_of_children ?? 0,
                    'countBaby' => $modelTourForm->number_of_baby ?? 0,
                    'idRoomTypePlacement' => $modelTourForm->types_room,
                ]);
                ?>

                <?php if ($tourPriceHelper->hasSalePrice()) { ?>
                    <p class="search__price-origin">
                        <?= $tourPriceHelper->calculatePrice()->convert()->addSymbolCurrency()->getPrice() ?>
                    </p>
                <?php } ?>
                <p class="search__price-sale">
                    <?= $tourPriceHelper->calculateSalePrice()->convert()->addSymbolCurrency()->getPrice() ?>
                </p>
            </div>
            <div class="search__support">
                <?= Yii::t('app', 'Поддержка включена') ?> <br>
            </div>

            <?php $countUser = (int)$modelTourForm->number_of_adults + (int)$modelTourForm->number_of_children + (int)$modelTourForm->number_of_baby; ?>

            <?php if ($modelTour->number_of_seats >= $countUser) { ?>
                <?= BuyButton::widget([
                    'basketItem' => $tourBaskets,
                    'link' => true,
                ]) ?>
            <?php } ?>

            <?= $this->render('_item-person') ?>

            <div class="search__info">
                <?= Yii::t('app', 'Осталось') ?> <b style="color: var(--red-color); opacity: 0.8;"><?= Words::trueWordForm($modelTour->number_of_seats, Yii::t('app', 'место'), Yii::t('app', 'места'), Yii::t('app', 'мест')) ?> </b><?= Yii::t('app', 'по этой цене') ?>

                <?php if ($modelTour->number_of_seats < $countUser) { ?>
                    <br><br>
                    <?= Yii::t('app', 'Пожалуйста укажите меньшее количество участников') ?>
                <?php } ?>

                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                    <div class="agent-sale-price__body">
                        <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1_644)">
                                <path d="M6.31576 0.328423L0.378947 6.5975C-0.126316 7.13104 -0.126316 7.96472 0.378947 8.49826L4.26316 12.5999C4.76842 13.1334 5.55791 13.1334 6.06316 12.5999L12 6.33073V1.66227C12 0.928653 11.4316 0.328423 10.7368 0.328423H6.31576ZM10.1053 2.99612C9.75791 2.99612 9.47367 2.69601 9.47367 2.3292C9.47367 1.96239 9.75791 1.66227 10.1053 1.66227C10.4527 1.66227 10.7368 1.96239 10.7368 2.3292C10.7368 2.69601 10.4527 2.99612 10.1053 2.99612Z" fill="var(--svg-color)"/>
                                <path d="M6.69464 8.66499C5.81046 9.59871 4.86307 8.83172 4.6736 8.66499L4.16833 9.19853L3.78938 8.7984L4.29465 8.26486C4.16833 8.09814 3.3157 6.99769 4.42096 5.86392L5.14728 6.63087C5.02096 6.76428 4.5157 7.29782 5.08412 7.86468C5.5578 8.36491 5.93673 7.96472 5.99989 7.89804C6.78938 7.06437 4.86307 5.6972 6.12622 4.36334C6.88413 3.56303 7.83147 4.02987 8.14729 4.32999L8.68413 3.76311L9.09464 4.19661L8.5578 4.76349C8.77887 5.06361 9.28413 5.99728 8.33673 6.99769L7.61046 6.23074C7.79989 6.03065 8.14729 5.53047 7.76831 5.09696C7.32622 4.63011 6.94729 5.03026 6.88413 5.09696C6.03147 5.96397 7.9578 7.33114 6.69464 8.66499Z" fill="white"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_1_644">
                                    <rect width="12" height="13" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                        <button class="show-agent-sale-price"><?= Yii::t('app', 'Цена для агента') ?></button>
                    </div>

                    <p class="show-agent-sale-price__content"><?= Yii::t('app', 'Цена с учетом скидки') ?>: <?= $tourPriceHelper->calculatePriceForAgent()->convert()->addSymbolCurrency()->getPrice() ?></p>
                <?php } else if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isSubAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                    <div class="agent-sale-price__body">
                        <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1_644)">
                                <path d="M6.31576 0.328423L0.378947 6.5975C-0.126316 7.13104 -0.126316 7.96472 0.378947 8.49826L4.26316 12.5999C4.76842 13.1334 5.55791 13.1334 6.06316 12.5999L12 6.33073V1.66227C12 0.928653 11.4316 0.328423 10.7368 0.328423H6.31576ZM10.1053 2.99612C9.75791 2.99612 9.47367 2.69601 9.47367 2.3292C9.47367 1.96239 9.75791 1.66227 10.1053 1.66227C10.4527 1.66227 10.7368 1.96239 10.7368 2.3292C10.7368 2.69601 10.4527 2.99612 10.1053 2.99612Z" fill="var(--svg-color)"/>
                                <path d="M6.69464 8.66499C5.81046 9.59871 4.86307 8.83172 4.6736 8.66499L4.16833 9.19853L3.78938 8.7984L4.29465 8.26486C4.16833 8.09814 3.3157 6.99769 4.42096 5.86392L5.14728 6.63087C5.02096 6.76428 4.5157 7.29782 5.08412 7.86468C5.5578 8.36491 5.93673 7.96472 5.99989 7.89804C6.78938 7.06437 4.86307 5.6972 6.12622 4.36334C6.88413 3.56303 7.83147 4.02987 8.14729 4.32999L8.68413 3.76311L9.09464 4.19661L8.5578 4.76349C8.77887 5.06361 9.28413 5.99728 8.33673 6.99769L7.61046 6.23074C7.79989 6.03065 8.14729 5.53047 7.76831 5.09696C7.32622 4.63011 6.94729 5.03026 6.88413 5.09696C6.03147 5.96397 7.9578 7.33114 6.69464 8.66499Z" fill="white"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_1_644">
                                    <rect width="12" height="13" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                        <button class="show-subagent-sale-price"><?= Yii::t('app', 'Цена для субагента') ?></button>
                    </div>

                    <p class="show-agent-sale-price__content"><?= Yii::t('app', 'Цена с учетом скидки') ?>: <?= $tourPriceHelper->calculatePriceForAgent()->convert()->addSymbolCurrency()->getPrice() ?></p>
                <?php } ?>
            </div>
        </div>

        <?= $this->render('_item-tour-airline', compact('modelTour')) ?>

        <div class="search__information currentDateTour">
            <?= $this->render('_installment-plan', compact(
                'moduleStateInstallment', 'modelTour', 'modelTourForm', 'valuesWithKeysForModule'
            )) ?>

            <div class="search__block-information-main">
                <?= $this->render('_item-images', compact('modelTour', 'modelTourForm')) ?>

                <div class="search__contant">
                    <div class="search__contant-row">
                        <div class="search__block_item_box">
                            <div class="search__block_item search__block_item-tour-info">
                                <div class="search__description">
                                    <h2 class="search__title <?php if (!empty($modelTour->tourAirline) && $modelTour->tourCore->is_flight == 1) { echo 'full'; } else { 'not_full'; } ?>">
                                        <a href="/tour/view/?id=<?= $modelTour->id ?>&TourForm%5Bis_flight%5D=<?= Yii::$app->request->get('TourForm')['is_flight'] ?>&TourForm%5Bfrom_city%5D=<?= Yii::$app->request->get('TourForm')['from_city'] ?>&TourForm%5Bnumber_of_nights%5D=<?= Yii::$app->request->get('TourForm')['number_of_nights'] ?>&TourForm%5Btypes_room%5D=<?= Yii::$app->request->get('TourForm')['types_room'] ?>&TourForm%5Bstart_date%5D=<?= Yii::$app->request->get('TourForm')['start_date'] ?>&TourForm%5Bpre_start_date%5D=<?= Yii::$app->request->get('TourForm')['pre_start_date'] ?>&TourForm%5Bnumber_of_adults%5D=<?= Yii::$app->request->get('TourForm')['number_of_adults'] ?>&TourForm%5Bnumber_of_children%5D=<?= Yii::$app->request->get('TourForm')['number_of_children'] ?>&TourForm%5Bnumber_of_baby%5D=<?= Yii::$app->request->get('TourForm')['number_of_baby'] ?>&TourForm%5Bhas_guide%5D=<?= Yii::$app->request->get('TourForm')['has_guide'] ?>&TourForm%5Bis_only_partners%5D=<?= Yii::$app->request->get('TourForm')['is_only_partners'] ?>&TourForm%5Btype_tour%5D=<?= Yii::$app->request->get('TourForm')['type_tour'] ?>" target="_blank">
                                            <?= $modelTour->tourCore->title ?>
                                        </a>
                                    </h2>
                                    <div class="search__description">
                                        <?= $modelTour->tourCore->package->name ?>
                                    </div>
                                </div>
                                <div class="search__description current__date-tour">
                                    <span>
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.1668 2.37334V1.33334C11.1668 1.06 10.9401 0.833336 10.6668 0.833336C10.3935 0.833336 10.1668 1.06 10.1668 1.33334V2.33334H5.83348V1.33334C5.83348 1.06 5.60681 0.833336 5.33348 0.833336C5.06014 0.833336 4.83348 1.06 4.83348 1.33334V2.37334C3.03348 2.54 2.16014 3.61334 2.02681 5.20667C2.01348 5.4 2.17348 5.56 2.36014 5.56H13.6401C13.8335 5.56 13.9935 5.39334 13.9735 5.20667C13.8401 3.61334 12.9668 2.54 11.1668 2.37334Z" fill="var(--svg-color)"></path>
                                            <path d="M13.3333 6.56006H2.66667C2.3 6.56006 2 6.86007 2 7.22674V11.3334C2 13.3334 3 14.6667 5.33333 14.6667H10.6667C13 14.6667 14 13.3334 14 11.3334V7.22674C14 6.86007 13.7 6.56006 13.3333 6.56006ZM6.14 12.1401C6.10667 12.1667 6.07333 12.2001 6.04 12.2201C6 12.2467 5.96 12.2667 5.92 12.2801C5.88 12.3001 5.84 12.3134 5.8 12.3201C5.75333 12.3267 5.71333 12.3334 5.66667 12.3334C5.58 12.3334 5.49333 12.3134 5.41333 12.2801C5.32667 12.2467 5.26 12.2001 5.19333 12.1401C5.07333 12.0134 5 11.8401 5 11.6667C5 11.4934 5.07333 11.3201 5.19333 11.1934C5.26 11.1334 5.32667 11.0867 5.41333 11.0534C5.53333 11.0001 5.66667 10.9867 5.8 11.0134C5.84 11.0201 5.88 11.0334 5.92 11.0534C5.96 11.0667 6 11.0867 6.04 11.1134L6.14 11.1934C6.26 11.3201 6.33333 11.4934 6.33333 11.6667C6.33333 11.8401 6.26 12.0134 6.14 12.1401ZM6.14 9.80674C6.01333 9.92674 5.84 10.0001 5.66667 10.0001C5.49333 10.0001 5.32 9.92674 5.19333 9.80674C5.07333 9.68007 5 9.50674 5 9.3334C5 9.16007 5.07333 8.98674 5.19333 8.86007C5.38 8.6734 5.67333 8.6134 5.92 8.72007C6.00667 8.7534 6.08 8.80007 6.14 8.86007C6.26 8.98674 6.33333 9.16007 6.33333 9.3334C6.33333 9.50674 6.26 9.68007 6.14 9.80674ZM8.47333 12.1401C8.34667 12.2601 8.17333 12.3334 8 12.3334C7.82667 12.3334 7.65333 12.2601 7.52667 12.1401C7.40667 12.0134 7.33333 11.8401 7.33333 11.6667C7.33333 11.4934 7.40667 11.3201 7.52667 11.1934C7.77333 10.9467 8.22667 10.9467 8.47333 11.1934C8.59333 11.3201 8.66667 11.4934 8.66667 11.6667C8.66667 11.8401 8.59333 12.0134 8.47333 12.1401ZM8.47333 9.80674C8.44 9.8334 8.40667 9.86007 8.37333 9.88674C8.33333 9.9134 8.29333 9.9334 8.25333 9.94674C8.21333 9.96674 8.17333 9.98007 8.13333 9.98674C8.08667 9.9934 8.04667 10.0001 8 10.0001C7.82667 10.0001 7.65333 9.92674 7.52667 9.80674C7.40667 9.68007 7.33333 9.50674 7.33333 9.3334C7.33333 9.16007 7.40667 8.98674 7.52667 8.86007C7.58667 8.80007 7.66 8.7534 7.74667 8.72007C7.99333 8.6134 8.28667 8.6734 8.47333 8.86007C8.59333 8.98674 8.66667 9.16007 8.66667 9.3334C8.66667 9.50674 8.59333 9.68007 8.47333 9.80674ZM10.8067 12.1401C10.68 12.2601 10.5067 12.3334 10.3333 12.3334C10.16 12.3334 9.98667 12.2601 9.86 12.1401C9.74 12.0134 9.66667 11.8401 9.66667 11.6667C9.66667 11.4934 9.74 11.3201 9.86 11.1934C10.1067 10.9467 10.56 10.9467 10.8067 11.1934C10.9267 11.3201 11 11.4934 11 11.6667C11 11.8401 10.9267 12.0134 10.8067 12.1401ZM10.8067 9.80674C10.7733 9.8334 10.74 9.86007 10.7067 9.88674C10.6667 9.9134 10.6267 9.9334 10.5867 9.94674C10.5467 9.96674 10.5067 9.98007 10.4667 9.98674C10.42 9.9934 10.3733 10.0001 10.3333 10.0001C10.16 10.0001 9.98667 9.92674 9.86 9.80674C9.74 9.68007 9.66667 9.50674 9.66667 9.3334C9.66667 9.16007 9.74 8.98674 9.86 8.86007C9.92667 8.80007 9.99333 8.7534 10.08 8.72007C10.2 8.66674 10.3333 8.6534 10.4667 8.68007C10.5067 8.68674 10.5467 8.70007 10.5867 8.72007C10.6267 8.7334 10.6667 8.7534 10.7067 8.78007C10.74 8.80674 10.7733 8.8334 10.8067 8.86007C10.9267 8.98674 11 9.16007 11 9.3334C11 9.50674 10.9267 9.68007 10.8067 9.80674Z" fill="var(--svg-color)"></path>
                                        </svg>
                                    </span>
                                    <?= Yii::t('app', 'Заезд') ?>: <?= Yii::$app->formatter->asDate($modelTour->start_date, 'php:d.m.y') ?>
                                    <?= '/' ?>
                                    <?= date('H:i', strtotime($modelTour->start_time)) ?>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="search__contant-row">
                        <div class="search__block_item_box">
                            <div class="search__block_item search__block_item-tour-options">
                                <?php if ($modelTour->tourCore->number_of_nights) { ?>
                                    <div class="search__option-item search__option-item-night">
                                        <span>
                                            <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.79755 5.69832C9.69482 5.67264 9.5921 5.69832 9.50221 5.76253C9.16835 6.04503 8.78312 6.27616 8.35938 6.43025C7.96131 6.58434 7.52472 6.66139 7.06245 6.66139C6.02235 6.66139 5.07213 6.23764 4.39156 5.55708C3.711 4.87651 3.28725 3.92629 3.28725 2.88619C3.28725 2.4496 3.3643 2.02585 3.4927 1.64063C3.63395 1.22972 3.83941 0.857335 4.10906 0.536315C4.22463 0.395066 4.19895 0.189613 4.0577 0.0740454C3.96781 0.0098413 3.86509 -0.0158403 3.76236 0.00984129C2.67089 0.30518 1.72067 0.960062 1.04011 1.83324C0.385225 2.69357 0 3.75936 0 4.91503C0 6.31468 0.564996 7.58593 1.48954 8.51046C2.41407 9.435 3.67248 10 5.08497 10C6.26632 10 7.35779 9.58909 8.23097 8.90853C9.11698 8.21513 9.75903 7.22638 10.0287 6.09639C10.08 5.91662 9.97732 5.73685 9.79755 5.69832Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span><?= Yii::t('app', 'Ночей') ?> <?= $modelTour->tourCore->number_of_nights ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->tourCore->transfer->title) { ?>
                                    <div class="search__option-item search__option-item-placement">
                                        <span>
                                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M14.0625 8.4375V11.7188C14.0625 11.9775 13.8525 12.1875 13.5938 12.1875C13.335 12.1875 13.125 11.9775 13.125 11.7188V11.25H1.875V11.7188C1.875 11.9775 1.665 12.1875 1.40625 12.1875C1.1475 12.1875 0.9375 11.9775 0.9375 11.7188V8.4375C0.9375 7.66219 1.56844 7.03125 2.34375 7.03125H12.6562C13.4316 7.03125 14.0625 7.66219 14.0625 8.4375Z" fill="var(--svg-color)"></path>
                                                <path d="M2.34375 6.09375V3.28125C2.34375 3.0225 2.55375 2.8125 2.8125 2.8125H12.1875C12.4462 2.8125 12.6562 3.0225 12.6562 3.28125V6.09375H11.25V5.625C11.25 5.10797 10.8295 4.6875 10.3125 4.6875H8.90625C8.38922 4.6875 7.96875 5.10797 7.96875 5.625V6.09375H7.03125V5.625C7.03125 5.10797 6.61078 4.6875 6.09375 4.6875H4.6875C4.17047 4.6875 3.75 5.10797 3.75 5.625V6.09375H2.34375Z" fill="var(--svg-color)"></path>
                                            </svg>
                                        </span>
                                        <?= $roomTypePlacement[$modelTourForm->types_room] ?>
                                    </div>
                                <?php } ?>

                                <?php if ($modelTour->food) { ?>
                                    <div class="search__option-item search__option-item-food">
                                        <span>
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_1_800)">
                                                    <path d="M15.9506 11.158C15.8892 11.06 15.7819 11 15.6666 11H0.333273C0.217929 11 0.110616 11.06 0.049929 11.158C-0.0107273 11.256 -0.0167273 11.3787 0.0352727 11.482C0.503273 12.4187 1.44393 13 2.49058 13H13.5092C14.5552 13 15.4959 12.4187 15.9652 11.4827C16.0159 11.3787 16.0113 11.2567 15.9506 11.158Z" fill="var(--svg-color)"/>
                                                    <path d="M8.91393 4.40266C8.96859 4.27931 8.99993 4.14331 8.99993 4C8.99993 3.44866 8.55128 3 7.99993 3C7.44859 3 6.99993 3.44866 6.99993 4C6.99993 4.14334 7.03128 4.27934 7.08593 4.40266C4.06528 4.818 1.67993 7.25 1.37393 10.3333H14.6253C14.3193 7.25134 11.9333 4.818 8.91393 4.40266ZM7.68859 6.33266C5.82393 6.456 4.21793 7.67331 3.59859 9.434C3.55059 9.57066 3.42124 9.65666 3.28393 9.65666C3.24728 9.65666 3.20993 9.65066 3.17328 9.638C2.99993 9.57666 2.90862 9.38666 2.96928 9.21266C3.67728 7.19931 5.51262 5.808 7.64462 5.66731C7.82128 5.65597 7.98662 5.79397 7.99928 5.97797C8.01128 6.162 7.87259 6.32066 7.68859 6.33266Z" fill="var(--svg-color)"/>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_1_800">
                                                        <rect width="16" height="16" fill="white"/>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </span>
                                        <?= Yii::t('app', 'Питание') ?> - <?= $modelTour->getFoodArrayForDropdown($modelTour->food) ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->baggage && $modelTour->tourCore->is_flight == 1) { ?>
                                    <div class="search__option-item search__option-item-baggage">
                                        <span>
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.9907 5.40738H13.9412V15.057H13.9907C14.5766 15.057 15.1386 14.8241 15.5529 14.4098C15.9672 13.9954 16.2 13.4335 16.2 12.8475V7.61688C16.2 7.03091 15.9672 6.46895 15.5529 6.05459C15.1386 5.64023 14.5766 5.40743 13.9907 5.40738Z" fill="var(--svg-color)"/>
                                                <path d="M4.05882 5.40738H4.00932C3.42336 5.40743 2.86141 5.64023 2.44709 6.05459C2.03276 6.46895 1.8 7.03091 1.8 7.61688V12.8475C1.8 13.4335 2.03276 13.9954 2.44709 14.4098C2.86141 14.8241 3.42336 15.057 4.00932 15.057H4.05882V5.40738Z" fill="var(--svg-color)"/>
                                                <path d="M12.2411 6.07499C12.1466 6.07497 12.0545 6.04519 11.9778 5.98988C11.9012 5.93457 11.8439 5.85653 11.8141 5.76683C11.4311 4.61627 10.4411 3.84299 9.35046 3.84299H8.64954C7.95582 3.84299 7.30116 4.14521 6.80598 4.69385C6.5279 5.00529 6.31683 5.37057 6.18588 5.76701C6.14816 5.88025 6.06701 5.97387 5.96027 6.02727C5.85353 6.08067 5.72995 6.08949 5.61672 6.05177C5.50348 6.01406 5.40986 5.93291 5.35646 5.82617C5.30306 5.71943 5.29424 5.59585 5.33196 5.48261C5.50253 4.96841 5.77687 4.4947 6.138 4.09085C6.80616 3.35069 7.69806 2.94299 8.64972 2.94299H9.35064C10.0948 2.94299 10.8065 3.19319 11.4088 3.66659C11.9891 4.12271 12.4247 4.75073 12.6688 5.48261C12.6913 5.55027 12.6975 5.62231 12.6867 5.69282C12.676 5.76332 12.6486 5.83026 12.6069 5.88811C12.5652 5.94597 12.5104 5.99308 12.4469 6.02558C12.3834 6.05807 12.3131 6.07501 12.2418 6.07499H12.2411Z" fill="var(--svg-color)"/>
                                                <path d="M4.41882 5.40738V15.057H13.5808V5.40738H4.41882ZM8.36082 12.0974L6.6969 10.4335L7.48602 9.6444L8.36082 10.519L10.5134 8.36694L11.3026 9.15606L8.36082 12.0974Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span>
                                        <?= Yii::t('app', 'Багаж') ?> - <?= $modelTour->baggage ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->visa !== 0) { ?>
                                    <div class="search__option-item search__option-item-visa">
                                        <span>
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.95653 2.50163H10.1068C10.6493 2.50163 11.0931 2.94541 11.0931 3.48785V14.7638C11.0931 15.3062 10.6493 15.75 10.1068 15.75H2.95653C2.41409 15.75 1.97031 15.3062 1.97031 14.7638V3.48785C1.97031 2.94541 2.41409 2.50163 2.95653 2.50163ZM13.3436 2.47144L6.53209 0.296569C6.01534 0.131569 5.45763 0.419319 5.29266 0.936069L4.95241 2.00166H10.1069C10.9253 2.00166 11.5931 2.66948 11.5931 3.48788V11.1964L13.9832 3.71091C14.1482 3.19413 13.8604 2.63641 13.3436 2.47144ZM6.53172 3.92519C5.7285 3.92519 5.00128 4.25079 4.47491 4.77719C3.9485 5.3036 3.62291 6.03082 3.62291 6.83404C3.62291 7.63726 3.9485 8.36448 4.47491 8.89085C5.00131 9.41726 5.7285 9.74285 6.53172 9.74285C7.33494 9.74285 8.06216 9.41726 8.58856 8.89085C9.11494 8.36444 9.44056 7.63723 9.44056 6.83401C9.44056 6.03079 9.11497 5.30357 8.58856 4.77716C8.06216 4.25082 7.33494 3.92519 6.53172 3.92519ZM5.06269 14.6619H8.00072C8.13878 14.6619 8.25072 14.5499 8.25072 14.4119C8.25072 14.2738 8.13878 14.1619 8.00072 14.1619H5.06269C4.92462 14.1619 4.81269 14.2738 4.81269 14.4119C4.81269 14.5499 4.92462 14.6619 5.06269 14.6619ZM3.84303 13.1422H9.22034C9.35841 13.1422 9.47034 13.0303 9.47034 12.8922C9.47034 12.7541 9.35841 12.6422 9.22034 12.6422H3.84303C3.70497 12.6422 3.59303 12.7541 3.59303 12.8922C3.59303 13.0303 3.70497 13.1422 3.84303 13.1422ZM3.84303 11.6225H9.22034C9.35841 11.6225 9.47034 11.5106 9.47034 11.3725C9.47034 11.2344 9.35841 11.1225 9.22034 11.1225H3.84303C3.70497 11.1225 3.59303 11.2344 3.59303 11.3725C3.59303 11.5106 3.70497 11.6225 3.84303 11.6225ZM6.28172 4.64841C6.02163 4.8686 5.80109 5.13435 5.63275 5.43319C5.56372 5.55573 5.50347 5.68385 5.45288 5.81673H6.28169L6.28172 4.64841ZM5.31347 6.31673C5.28322 6.48285 5.26741 6.65394 5.26741 6.82866V6.83941C5.26741 7.01413 5.28322 7.18523 5.31347 7.35138H6.28172V6.31676H5.31347V6.31673ZM5.45291 7.85135C5.5035 7.98419 5.56372 8.11232 5.63275 8.23485C5.80109 8.53366 6.02163 8.79945 6.28172 9.01963V7.85135H5.45291ZM5.61222 9.06107C5.45422 8.88282 5.31481 8.68779 5.19719 8.47898C5.08575 8.28116 4.99378 8.07107 4.92391 7.85135H4.34756C4.46719 8.10779 4.63069 8.33966 4.82834 8.53735C5.05091 8.75985 5.31678 8.93898 5.61222 9.06107ZM4.80659 7.35135C4.78081 7.18435 4.76741 7.01338 4.76741 6.83938V6.82863C4.76741 6.65466 4.78081 6.4837 4.80659 6.3167H4.17859C4.14212 6.48332 4.12291 6.65641 4.12291 6.83401C4.12291 7.0116 4.14212 7.18469 4.17862 7.35135H4.80659ZM4.92394 5.81673C4.99381 5.59698 5.08578 5.38688 5.19722 5.18907C5.31484 4.98029 5.45422 4.78523 5.61222 4.60701C5.31678 4.7291 5.05091 4.90823 4.82841 5.13073C4.63072 5.32841 4.46725 5.56029 4.34759 5.81676H4.92394V5.81673ZM6.78172 7.35135H7.71078C7.74103 7.18519 7.75684 7.0141 7.75684 6.83938V6.82863C7.75684 6.65394 7.74103 6.48282 7.71081 6.3167H6.78172V7.35135ZM8.21766 7.35135H8.88484C8.92131 7.18469 8.94053 7.0116 8.94053 6.83401C8.94053 6.65641 8.92131 6.48332 8.88484 6.3167H8.21763C8.24341 6.4837 8.25681 6.65466 8.25681 6.82863V6.83938C8.25684 7.01338 8.24344 7.18435 8.21766 7.35135ZM8.71581 7.85135H8.10031C8.03044 8.07107 7.93847 8.28116 7.82703 8.47901C7.70406 8.69732 7.55728 8.90057 7.39031 9.08532C7.71016 8.96326 7.99731 8.77504 8.23503 8.53735C8.43269 8.33966 8.59619 8.10779 8.71581 7.85135ZM7.57134 7.85135H6.78169V8.98585C7.02478 8.77248 7.23166 8.51857 7.39147 8.23488C7.46053 8.11232 7.52075 7.98419 7.57134 7.85135ZM6.78172 5.81673H7.57137C7.52078 5.68388 7.46053 5.55576 7.3915 5.43319C7.23169 5.14948 7.02481 4.8956 6.78172 4.68223V5.81673ZM8.10031 5.81673H8.71581C8.59616 5.56026 8.43269 5.32838 8.235 5.13069C7.99731 4.89301 7.71016 4.70476 7.39028 4.58273C7.55725 4.76748 7.704 4.97076 7.827 5.18907C7.93847 5.38688 8.03044 5.59698 8.10031 5.81673Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span>
                                        <?= Yii::t('app', 'Виза') ?>: <?= $modelTour->getVisaArrayForDropdown($modelTour->visa) ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->tourCore->transfer->title) { ?>
                                    <div class="search__option-item search__option-item-transport">
                                        <span>
                                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.25 3.0625H5.92156L5.17563 1.94469C5.13603 1.88464 5.08209 1.83539 5.0187 1.8014C4.9553 1.76741 4.88443 1.74975 4.8125 1.75H1.75C1.63407 1.75034 1.52299 1.79655 1.44102 1.87852C1.35904 1.96049 1.31284 2.07158 1.3125 2.1875V3.13907C1.05651 3.22893 0.834783 3.39615 0.678018 3.61758C0.521252 3.83901 0.437202 4.1037 0.437501 4.375V9.84375C0.437779 10.1918 0.576149 10.5254 0.82223 10.7715C1.06831 11.0176 1.40199 11.156 1.75 11.1563H2.25094C2.34525 11.4723 2.53904 11.7494 2.80349 11.9465C3.06795 12.1436 3.38895 12.25 3.71875 12.25C4.04855 12.25 4.36955 12.1436 4.63401 11.9465C4.89846 11.7494 5.09225 11.4723 5.18656 11.1563H8.37594C8.47025 11.4723 8.66404 11.7494 8.92849 11.9465C9.19295 12.1436 9.51395 12.25 9.84375 12.25C10.1736 12.25 10.4946 12.1436 10.759 11.9465C11.0235 11.7494 11.2173 11.4723 11.3116 11.1563H12.25C12.598 11.156 12.9317 11.0176 13.1778 10.7715C13.4239 10.5254 13.5622 10.1918 13.5625 9.84375V4.375C13.5622 4.02699 13.4239 3.69331 13.1778 3.44723C12.9317 3.20115 12.598 3.06278 12.25 3.0625ZM2.1875 2.625H4.57844L4.86938 3.0625H2.1875V2.625ZM1.3125 5.6875V4.8125H12.6875V5.6875H10.7188V7.35875L11.4603 7.65625H12.6875V8.53125H11.375C11.3196 8.53104 11.2648 8.52066 11.2131 8.50063L10.1959 8.09375H1.3125V7.21875H3.28125V5.6875H1.3125ZM3.71875 11.375C3.58896 11.375 3.46208 11.3365 3.35416 11.2644C3.24624 11.1923 3.16212 11.0898 3.11245 10.9699C3.06278 10.85 3.04979 10.718 3.07511 10.5907C3.10043 10.4634 3.16293 10.3465 3.25471 10.2547C3.34649 10.1629 3.46342 10.1004 3.59072 10.0751C3.71802 10.0498 3.84997 10.0628 3.96989 10.1125C4.0898 10.1621 4.19229 10.2462 4.2644 10.3542C4.33651 10.4621 4.375 10.589 4.375 10.7188C4.37449 10.8926 4.30519 11.0593 4.18223 11.1822C4.05927 11.3052 3.89264 11.3745 3.71875 11.375ZM9.84375 11.375C9.71396 11.375 9.58708 11.3365 9.47916 11.2644C9.37124 11.1923 9.28713 11.0898 9.23746 10.9699C9.18779 10.85 9.17479 10.718 9.20011 10.5907C9.22543 10.4634 9.28793 10.3465 9.37971 10.2547C9.47149 10.1629 9.58842 10.1004 9.71572 10.0751C9.84302 10.0498 9.97497 10.0628 10.0949 10.1125C10.2148 10.1621 10.3173 10.2462 10.3894 10.3542C10.4615 10.4621 10.5 10.589 10.5 10.7188C10.4995 10.8926 10.4302 11.0593 10.3072 11.1822C10.1843 11.3052 10.0176 11.3745 9.84375 11.375ZM12.25 9.84375C12.134 9.84375 12.0227 9.79766 11.9406 9.71561C11.8586 9.63356 11.8125 9.52228 11.8125 9.40625C11.8125 9.29022 11.8586 9.17894 11.9406 9.09689C12.0227 9.01485 12.134 8.96875 12.25 8.96875H12.6875V9.84375H12.25Z" fill="var(--svg-color)"/>
                                                <path d="M7.4375 5.6875H9.84375V7.21875H7.4375V5.6875Z" fill="var(--svg-color)"/>
                                                <path d="M4.15625 5.6875H6.5625V7.21875H4.15625V5.6875Z" fill="var(--svg-color)"/>
                                            </svg>
                                        </span>
                                        <?= $modelTour->tourCore->transfer->title ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->guide_name) { ?>
                                    <div class="search__option-item search__option-item-guide">
                                        <span>
                                            <svg height="14" width="14" version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                 viewBox="0 0 512 512"  xml:space="preserve">
                                                <style type="text/css">
                                                    .st0{fill:var(--svg-color);}
                                                </style>
                                                <g>
                                                    <path class="st0" d="M159.131,169.721c5.635,58.338,43.367,96.867,96.871,96.867c53.502,0,91.23-38.53,96.867-96.867l7.988-63.029
                                                        C365.812,44.768,315.281,0,256.002,0c-59.281,0-109.812,44.768-104.86,106.692L159.131,169.721z"/>
                                                    <path class="st0" d="M463.213,422.569l-3.824-24.35c-3.203-20.417-16.035-38.042-34.475-47.361l-80.473-40.693
                                                        c-2.519-1.274-4.57-3.194-6.289-5.338c-23.297,24.632-51.6,39.12-82.15,39.12c-30.549,0-58.856-14.488-82.152-39.12
                                                        c-1.719,2.144-3.77,4.064-6.289,5.338l-80.472,40.693c-18.442,9.319-31.272,26.944-34.475,47.361l-3.826,24.35
                                                        c-1.363,8.692,0.436,21.448,8.222,27.825C67.42,458.907,105.875,512,256.002,512c150.125,0,188.578-53.093,198.988-61.606
                                                        C462.779,444.017,464.576,431.261,463.213,422.569z"/>
                                                </g>
                                            </svg>
                                        </span>
                                        <?= Yii::t('app', 'Гид') ?>: <?= $modelTour->guide_name ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->second_guide_name) { ?>
                                    <div class="search__option-item search__option-item-guide">
                                        <span>
                                            <svg height="14" width="14" version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                 viewBox="0 0 512 512"  xml:space="preserve">
                                                <style type="text/css">
                                                    .st0{fill:var(--svg-color);}
                                                </style>
                                                <g>
                                                    <path class="st0" d="M159.131,169.721c5.635,58.338,43.367,96.867,96.871,96.867c53.502,0,91.23-38.53,96.867-96.867l7.988-63.029
                                                        C365.812,44.768,315.281,0,256.002,0c-59.281,0-109.812,44.768-104.86,106.692L159.131,169.721z"/>
                                                    <path class="st0" d="M463.213,422.569l-3.824-24.35c-3.203-20.417-16.035-38.042-34.475-47.361l-80.473-40.693
                                                        c-2.519-1.274-4.57-3.194-6.289-5.338c-23.297,24.632-51.6,39.12-82.15,39.12c-30.549,0-58.856-14.488-82.152-39.12
                                                        c-1.719,2.144-3.77,4.064-6.289,5.338l-80.472,40.693c-18.442,9.319-31.272,26.944-34.475,47.361l-3.826,24.35
                                                        c-1.363,8.692,0.436,21.448,8.222,27.825C67.42,458.907,105.875,512,256.002,512c150.125,0,188.578-53.093,198.988-61.606
                                                        C462.779,444.017,464.576,431.261,463.213,422.569z"/>
                                                </g>
                                            </svg>
                                        </span>
                                        <?= Yii::t('app', 'Гид') ?>: <?= $modelTour->second_guide_name ?>
                                    </div>
                                <?php } ?>
                                <?php if ($modelTour->insurance) { ?>
                                    <div class="search__option-item search__option-item-insurance">
                                        <span>
                                            <svg fill="var(--svg-color)" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                 width="14" height="14" viewBox="0 0 256 190" enable-background="new 0 0 256 190" xml:space="preserve">
                                                <path d="M48.12,27.903C48.12,13.564,59.592,2,74.023,2c14.339,0,25.903,11.564,25.903,25.903
                                                    C99.834,42.335,88.27,53.806,74.023,53.806C59.684,53.806,48.12,42.242,48.12,27.903z M191,139h-47V97c0-20.461-17.881-37-38-37H43
                                                    C20.912,60,1.99,79.14,2,98v77c-0.026,8.533,6.001,12.989,12,13c6.014,0.011,12-4.445,12-13v-75h8v88h78v-88h8l0.081,50.37
                                                    c-0.053,8.729,5.342,12.446,10.919,12.63h60C207.363,163,207.363,139,191,139z M254,17.792v63.167c0,0-0.563,29.22-47.375,47.375
                                                    c-46.812-18.155-47.375-47.375-47.375-47.375V17.792L206.61,2.01V2l0.015,0.005L206.64,2v0.01L254,17.792z M235.854,48.753
                                                    l-8.365-8.389l-26.994,26.915l-14.721-14.726l-8.379,8.379l23.09,23.085L235.854,48.753z"/>
                                            </svg>
                                        </span>
                                        <?= $modelTour->getInsuranceArrayForDropdown($modelTour->insurance) ?>
                                    </div>
                                <?php } ?>
                                <a href="#" class="btn__open-more-tours-options" data-id="<?= $modelTour->id ?>"><?= Yii::t('app', 'Показать еще') ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="search__contant-row">
                        <?= $this->render('_item-hotels', compact('modelTour', 'tourBaskets')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .show-agent-sale-price,
    .show-subagent-sale-price {
        display: block;
        margin: 0 auto;
        background: transparent;
        color: var(--red-color);
        cursor: pointer;
    }

    .show-agent-sale-price:hover,
    .show-subagent-sale-price:hover {
        text-decoration: underline;
    }

    .show-agent-sale-price__content {
        display: none;
    }

    .functionBox .search .search__union .search__block .search__items .search__item .search__discaunt {
        background: var(--red-color);
        opacity: 0.8;
        position: relative;
        top: 0;
        left: -30px;
    }

    .functionBox .search .search__union .search__block .search__items .search__item .hotels__results {
        z-index: 45;
    }

    @media (min-width: 1024.1px) {
        .functionBox .search .search__union .search__block .search__items .search__unnion_buttom.has_tour_logo {
            margin-bottom: -30px !important;
        }

        .functionBox .search .search__union .search__block .search__items .search__unnion_buttom.has_tour_not_logo {
            margin-bottom: initial !important;
        }
    }

    .search__image img {
        width: 200px;
        height: 100%;
        object-fit: cover;
        border-radius: 25px;
    }

    .search__block-information {
        display: flex;
        gap: 15px;
        overflow: hidden;
    }

    .description__short-body {
        font-size: 16px;
        width: 100%;
        height: 115px;
        font-weight: 400;
        overflow: hidden;
    }

    .block-plains {
        height: auto;
        margin: 0;
    }

    .block-plains:last-child::after {
        background: none;
    }

    .departure-arrival {
        width: 100%;
        padding: 0.75rem 0;
    }

    .departure-arrival__body {
        grid-template-columns: initial;
    }

    .item-plane__city {
        width: 70px;
        word-break: break-word;
    }

    .item-plane {
        justify-content: space-between;
        gap: 0.875rem;
    }

    .first-block-plains__line {
        margin: 17px 0;
    }

    .description-short {
        white-space: pre-line;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
    }

    .block-description-button {
        display: inline-block;
        padding: 10px 20px;
        background: var(--red-color);
        opacity: 0.8;
        color: #fff;
        border-radius: 10px;
    }

    .block-description-button:hover {
        text-decoration: underline;
    }

    .description-short {
        font-size: 14px;
        line-height: 17px;
        font-weight: 500;
    }

    .search__image img {
        width: 400px;
        height: 145px;
        object-fit: cover;
        border-radius: 10px;
    }

    .block-description-button {
        display: inline-block;
        padding: 0;
        background: transparent;
        color: #fff;
        border-radius: 10px;
        color: var(--red-color) !important;
        margin-top: 4px;
        font-weight: 500;
        font-size: 11px;
    }

    .search_tor_item_tour_image_sidebar {
        width: 100%;
        object-fit: contain;
        border: 0px solid #4bef37;
    }

    .search__block_item-transfer {
        width: max-content;
    }

    .search_tour-transfer-img {
        margin: 10px 0 0 0;
    }

    .search_tour-transfer-img img {
        width: 50px;
        height: 50px;
    }
    @media (max-width: 1024px) {
        .item-plane {
            justify-content: center;
        }
    }
</style>

<?php
$languageMessageSource = Yii::$app->i18n->getMessageSource('app');
$reflection = new ReflectionMethod($languageMessageSource, 'loadMessages');
$reflection->setAccessible(true);
$translations = $reflection->invoke($languageMessageSource, 'app', $_SESSION['lang'] . '-' . strtoupper($_SESSION['lang']));
$jsTranslations = json_encode($translations);
?>

<script>
    var translations = <?php echo $jsTranslations; ?>;
    var currentCurrency = '<?php echo $_SESSION["currency"]; ?>';
    localStorage.setItem('currentCurrency', currentCurrency);

    var settingsInstallment = <?= json_encode($valuesWithKeysForModule); ?>;

    document.addEventListener("DOMContentLoaded", function() {
        let numberOnly = processRadioValue();
        let maxAllowedValue = numberOnly;
        const adultsInput = document.querySelector('.items-dropdown__quantity input[name="TourForm[number_of_adults]"]');
        const childrenInput = document.querySelector('.items-dropdown__quantity input[name="TourForm[number_of_children]"]');
        const countPeoplesButton = document.querySelector('.search-form__button.peoples');

        function updateNumberOnly() {
            numberOnly = processRadioValue();
            maxAllowedValue = numberOnly;
        }

        function processRadioValue() {
            let testValue = document.querySelector('.search__option-item-placement').textContent;
            let test2 = testValue.match(/\d+/);
            const numberOnly = parseInt(test2[0]);
            return numberOnly;
        }

        function updateRenderedQuantities(adultsValue, childrenValue) {
            const adultsRender = document.querySelector('span[data-quantity-render="adults"]');
            const childrenRender = document.querySelector('span[data-quantity-render="childrens"]');
            adultsRender.textContent = adultsValue;
            childrenRender.textContent = childrenValue;
        }

        function updatePlusButtonsState(adultsValue, childrenValue) {
            const buttonPlus = document.querySelectorAll('.quantity__button_plus');
            const buttonPlusAdults = buttonPlus[0];
            const buttonPlusChildrens = buttonPlus[1];
            const totalValue = adultsValue + childrenValue;
            const shouldDisable = totalValue >= maxAllowedValue;

            buttonPlusAdults.disabled = shouldDisable;
            buttonPlusChildrens.disabled = shouldDisable;
        }

        function updateMinusButtonsState(adultsValue, childrenValue) {
            const buttonPlus = document.querySelectorAll('.quantity__button_plus');
            const buttonPlusAdults = buttonPlus[0];
            const buttonPlusChildrens = buttonPlus[1];
            const totalValue = adultsValue + childrenValue;

            if (totalValue < maxAllowedValue) {
                buttonPlusAdults.disabled = false;
                buttonPlusChildrens.disabled = false;
            }
        }

        const buttonPlus = document.querySelectorAll('.quantity__button_plus');
        const buttonPlusAdults = buttonPlus[0];
        const buttonPlusChildrens = buttonPlus[1];
        const buttonMinus = document.querySelectorAll('.quantity__button_minus');
        const buttonMinusAdults = buttonMinus[0];
        const buttonMinusChildrens = buttonMinus[1];

        const adultsRender = document.querySelector('span[data-quantity-render="adults"]');
        const childrenRender = document.querySelector('span[data-quantity-render="childrens"]');

        buttonPlusAdults.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (adultsRenderValue + 1 + childrenRenderValue <= maxAllowedValue) {
                updateRenderedQuantities(adultsRenderValue + 1, childrenRenderValue);
                updatePlusButtonsState(adultsRenderValue + 1, childrenRenderValue);
            } else {
                adultsInput.value = adultsRenderValue - 1;
                childrenInput.value = childrenRenderValue;
            }
        });

        buttonPlusChildrens.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (adultsRenderValue + childrenRenderValue + 1 <= maxAllowedValue) {
                updateRenderedQuantities(adultsRenderValue, childrenRenderValue + 1);
                updatePlusButtonsState(adultsRenderValue, childrenRenderValue + 1);
            } else {
                adultsInput.value = adultsRenderValue;
                childrenInput.value = childrenRenderValue - 1;
            }
        });

        buttonMinusAdults.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (adultsRenderValue !== 0) {
                if (adultsRenderValue - 1 + childrenRenderValue < maxAllowedValue) {
                    updateRenderedQuantities(adultsRenderValue - 1, childrenRenderValue);
                    updateMinusButtonsState(adultsRenderValue - 1, childrenRenderValue);
                }
            }

        });

        buttonMinusChildrens.addEventListener("click", function() {
            const adultsRenderValue = parseInt(adultsRender.textContent, 10);
            const childrenRenderValue = parseInt(childrenRender.textContent, 10);

            if (childrenRenderValue !== 0) {
                if (adultsRenderValue + childrenRenderValue - 1 < maxAllowedValue) {
                    updateRenderedQuantities(adultsRenderValue, childrenRenderValue - 1);
                    updateMinusButtonsState(adultsRenderValue, childrenRenderValue - 1);
                }
            }

        });

        countPeoplesButton.addEventListener("click", function() {
            updateNumberOnly();

            buttonPlusAdults.disabled = false;
            buttonPlusChildrens.disabled = false;
        });
    });

    let hasShow = 0;
    $('.show-agent-sale-price').on('click', function () {
        let translateShowPriceAgent = translations['Цена для агента'];
        let translateHidePriceAgent = translations['Скрыть цену для агента'];
        $('.show-agent-sale-price__content').toggle();

        if (hasShow) {
            $(this).html(translateShowPriceAgent);
            hasShow = 0;
        } else {
            $(this).html(translateHidePriceAgent);
            hasShow = 1;
        }
    });
</script>
