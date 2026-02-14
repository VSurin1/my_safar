<?php

use common\models\Hotel;

/* @var $hotel Hotel */
/* @var $keyHotel int */
/* @var $key int */
?>

<div class="hotels__results" data-key="<?= $key ?>_<?= $keyHotel ?>_<?= $hotel->id ?>">
    <div class="results__close">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
             xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
            <path
                    d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
            </path>
        </svg>
    </div>
    <div class="results__photo">
        <?php if ($hotel->imageLinks) { ?>
            <div class="photo__mainPhoto">
                <img src="<?= $hotel->imageLinks[0] ?>" alt="hotel" loading="lazy">
            </div>
            <div class="photo__navigate">
                <?php foreach ($hotel->imageLinks as $key => $imageLink) { ?>
                    <img src="<?= $imageLink ?>" alt="hotel" loading="lazy">
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    <div class="results__box">
        <h2 class="results__title">
            <div><?= $hotel->title ?></div>
            <span class="results__stars">
                <?php for ($i = 0; $i < $hotel->rate; $i++) { ?>
                    <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                   <path
                           d="M8.5 0L10.4084 5.87336L16.584 5.87336L11.5878 9.50329L13.4962 15.3766L8.5 11.7467L3.50383 15.3766L5.41219 9.50329L0.416019 5.87336L6.59163 5.87336L8.5 0Z"
                           fill="#FFD954" />
                </svg>
                <?php } ?>
             </span>
        </h2>
        <div class="results__description">
            <?= $hotel->desc ?>
        </div>
        <div class="results__items">
            <div class="results__item">
                <span>Преимущества</span>
                <li>
                    <svg width="11" height="16" viewBox="0 0 11 16" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M11 8C11 6.30667 10.1819 4.79333 8.91 3.82L8.25 0H2.75L2.09688 3.82C0.818125 4.79333 0 6.3 0 8C0 9.7 0.818125 11.2067 2.09688 12.18L2.75 16H8.25L8.91 12.18C10.1819 11.2067 11 9.69333 11 8ZM1.375 8C1.375 5.79333 3.22438 4 5.5 4C7.77562 4 9.625 5.79333 9.625 8C9.625 10.2067 7.77562 12 5.5 12C3.22438 12 1.375 10.2067 1.375 8Z"
                                fill="#EB3223" />
                    </svg>
                    Удобное расположение
                </li>
                <li>
                    <svg width="11" height="14" viewBox="0 0 11 14" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M9.625 4.66667H8.9375V3.33333C8.9375 1.49333 7.3975 0 5.5 0C3.6025 0 2.0625 1.49333 2.0625 3.33333V4.66667H1.375C0.61875 4.66667 0 5.26667 0 6V12.6667C0 13.4 0.61875 14 1.375 14H9.625C10.3813 14 11 13.4 11 12.6667V6C11 5.26667 10.3813 4.66667 9.625 4.66667ZM5.5 10.6667C4.74375 10.6667 4.125 10.0667 4.125 9.33333C4.125 8.6 4.74375 8 5.5 8C6.25625 8 6.875 8.6 6.875 9.33333C6.875 10.0667 6.25625 10.6667 5.5 10.6667ZM7.63125 4.66667H3.36875V3.33333C3.36875 2.19333 4.32438 1.26667 5.5 1.26667C6.67562 1.26667 7.63125 2.19333 7.63125 3.33333V4.66667Z"
                                fill="#EB3223" />
                    </svg>
                    Надежный сервис
                </li>
                <li>
                    <svg width="13" height="15" viewBox="0 0 13 15" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M0 15H2.36364V6H0V15ZM13 6.75C13 5.925 12.4682 5.25 11.8182 5.25H8.08955L8.65091 1.8225L8.66864 1.5825C8.66864 1.275 8.56818 0.99 8.40864 0.7875L7.78227 0L3.89409 4.9425C3.67545 5.2125 3.54545 5.5875 3.54545 6V13.5C3.54545 14.325 4.07727 15 4.72727 15H10.0455C10.5359 15 10.9555 14.625 11.1327 14.085L12.9173 8.7975C12.9705 8.625 13 8.445 13 8.25V6.75Z"
                                fill="#EB3223" />
                    </svg>
                    Качественное обслуживание
                </li>
            </div>
            <div class="results__item">
                <span>Что входит</span>
                <li>
                    <svg width="11" height="13" viewBox="0 0 11 13" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M5.5 0L0 12.5142L0.520667 13L5.5 10.9474L10.4793 13L11 12.5142L5.5 0Z"
                                fill="#EB3223" />
                    </svg>
                    Обслуживание
                </li>
                <li>
                    <svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M8.5 6.75C9.65458 6.75 10.6746 7.14 11.5033 7.65C12.2683 8.13 12.75 9.21 12.75 10.38V12H4.25V10.39C4.25 9.21 4.73167 8.13 5.49667 7.66C6.32542 7.14 7.34542 6.75 8.5 6.75ZM2.83333 7C3.6125 7 4.25 6.1 4.25 5C4.25 3.9 3.6125 3 2.83333 3C2.05417 3 1.41667 3.9 1.41667 5C1.41667 6.1 2.05417 7 2.83333 7ZM3.63375 8.1C3.37167 8.04 3.10958 8 2.83333 8C2.13208 8 1.46625 8.21 0.864167 8.58C0.34 8.9 0 9.62 0 10.43V12H3.1875V10.39C3.1875 9.56 3.35042 8.78 3.63375 8.1ZM14.1667 7C14.9458 7 15.5833 6.1 15.5833 5C15.5833 3.9 14.9458 3 14.1667 3C13.3875 3 12.75 3.9 12.75 5C12.75 6.1 13.3875 7 14.1667 7ZM17 10.43C17 9.62 16.66 8.9 16.1358 8.58C15.5337 8.21 14.8679 8 14.1667 8C13.8904 8 13.6283 8.04 13.3663 8.1C13.6496 8.78 13.8125 9.56 13.8125 10.39V12H17V10.43ZM8.5 0C9.67583 0 10.625 1.34 10.625 3C10.625 4.66 9.67583 6 8.5 6C7.32417 6 6.375 4.66 6.375 3C6.375 1.34 7.32417 0 8.5 0Z"
                                fill="#EB3223" />
                    </svg>
                    Коммуникации
                </li>
            </div>
        </div>
        <a href="/hotels/<?= $hotel->slug ?>" target="_blank">
            <div class="results__button btn">Узнать подробнее</div>
        </a>
    </div>
</div>
