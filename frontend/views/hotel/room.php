<?php

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */

/* @var $model HotelForm */

use common\helpers\ParamsHelper;
use common\models\CityType;
use frontend\assets\HotelAsset;
use frontend\widgets\Loader;
use sjaakp\loadmore\LoadMorePager;
use yii\bootstrap4\Html;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use common\models\City;
use common\models\Country;
use kartik\date\DatePicker;
use kartik\depdrop\DepDrop;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use frontend\models\form\HotelForm;
use yii\web\View;
use yii\widgets\ListView;


$this->title = 'Бронирование отелей по всему Миру – быстрый поиск гостиниц для отдыха в Бишкеке, цены';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile("@web/hotels-assets/css/custom.css");
$this->registerCssFile("@web/hotels-assets/css/flex_slider.css");
$this->registerCssFile("@web/hotels-assets/css/vendors.min.css");
$this->registerCssFile("@web/hotels-assets/css/style.css");
$this->registerCssFile("@web/hotels-assets/css/bootstrap.min.css");
$this->registerCssFile("@web/hotels-assets/css/popups.css");
$this->registerCssFile("@web/css/template_first/popup.css");


?>


<main style="margin-top:70px">

    <div class="hero full-height jarallax page-room" data-jarallax data-speed="0.2">
        <img class="jarallax-img kenburns page-room-img" src="<?= $model->getImage() ?>" alt="">
        <div class="wrapper opacity-mask d-flex align-items-center  text-center animate_hero"
             data-opacity-mask="rgba(0, 0, 0, 0.5)">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <small class="slide-animated one"><?= $model->hotel->title ?></small>
                        <h1 class="slide-animated two"><?= $model->title ?></h1>
                        <p class="slide-animated three"><?= $model->slogan ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Background Img Parallax -->

    <div class="bg_white" id="first_section">
        <div class="container margin_120_95">
            <div class="row justify-content-between">
                <div class="col-lg-4">
                    <div class="title">
                        <small>Самое популярное
                        </small>
                        <h2> <?= $model->about_title ?></h2>
                        </h2>
                    </div>
                    <?= $model->about_description ?>

                </div>
                <div class="col-lg-6">
                    <div class="room_facilities_list">
                        <ul data-cues="slideInLeft" class="slideInLeft-room">
                            <?php foreach ($model->aboutParams as $param) { ?>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                         version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 507.506 507.506"
                                         style="visibility: visible;width: 21px;height: 24px;margin-right: 10px;"
                                         xml:space="preserve" width="512" height="512">
                                        <g>
                                            <path
                                                    d="M163.865,436.934c-14.406,0.006-28.222-5.72-38.4-15.915L9.369,304.966c-12.492-12.496-12.492-32.752,0-45.248l0,0   c12.496-12.492,32.752-12.492,45.248,0l109.248,109.248L452.889,79.942c12.496-12.492,32.752-12.492,45.248,0l0,0   c12.492,12.496,12.492,32.752,0,45.248L202.265,421.019C192.087,431.214,178.271,436.94,163.865,436.934z"
                                                    style="
                                        fill: #2a5563;
                                    "></path>
                                        </g>
                                    </svg>
                                    <span style=" width: 85%; ">
                                        <?= $param->param->title ?>
                                    </span>
                                </li>
                            <?php } ?>


                        </ul>
                    </div>
                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>
    <!-- /bg_white -->

    <?php if ($model->imageLinks) { ?>
        <div class="bg_white add_bottom_120">
            <div class="container-fluid p-lg-0">
                <div data-cues="zoomIn">
                    <div class="owl-carousel owl-theme carousel_item_centered kenburns rounded-img">

                        <?php foreach ($model->imageLinks as $imageLink) { ?>
                            <div class="item">
                                <img src="<?= $imageLink ?>" alt="">
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a class="btn_1 outline" data-fslightbox="gallery_1" data-type="image"
                       href="img/rooms/opt_5.jpg">Смотреть в полном режиме</a>


                    <?php for ($i = 1; $i <= count($model->imageLinks); $i++) { ?>
                        <a class="btn_1 outline" data-fslightbox="gallery_<?= 1 ?>" data-type="image"
                           href="<?= $model->imageLinks[$i] ?>" style="display: none"></a>
                    <?php } ?>

                </div>
            </div>
        </div>
    <?php } ?>
    <!-- /bg_white -->

    <div class="items-first_section">
        <div class="bg_white" id="first_section">
            <div class="container margin_70_95">
                <div class="row justify-content-between" style="row-gap: 50px;">
                    <?php foreach ($model->near as $nearby) { ?>
                        <div class="col-lg-4">
                            <div class="title">
                                <h5><?= $nearby->title ?></h5>
                                </h5>
                            </div>
                            <div class="room_facilities_list">
                                <ul data-cues="slideInLeft">
                                    <?php foreach ($nearby->items as $item) { ?>
                                        <li data-cue="slideInLeft" data-show="true"
                                            style="animation-name: slideInLeft; animation-duration: 600ms; animation-timing-function: ease; animation-delay: 0ms; animation-direction: normal; animation-fill-mode: both;">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24"
                                                 width="512" height="512"
                                                 style="visibility: visible;width: 14px;height: 14px;margin-right: 5px;">
                                                <path
                                                        d="M12,0A12,12,0,1,0,24,12,12.013,12.013,0,0,0,12,0Zm0,22A10,10,0,1,1,22,12,10.011,10.011,0,0,1,12,22Z"
                                                        style=" fill: #2575bf; "></path>
                                                <path d="M12,10H11a1,1,0,0,0,0,2h1v6a1,1,0,0,0,2,0V12A2,2,0,0,0,12,10Z"
                                                      style=" fill: #2575bf; "></path>
                                                <circle cx="12" cy="6.5" r="1.5"></circle>
                                            </svg>
                                            <span style=" width: 80%; font-size: 13px; line-height: 20px; "> <?= $item->title ?>
                                        </span>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <!-- /row -->
            </div>
            <!-- /container -->
        </div>


    </div>

    <div class="container margin_120_95" id="reviews">
        <div class="row justify-content-between">
            <div class="col-lg-4 order-lg-2 fixed_title reviews_sum_details">
                <div class="title">
                    <small><?= $model->hotel->title ?></small>
                    <h2>Отзывы</h2>
                </div>
                <?= $model->reviews_description ?>
            </div>
            <div class="col-lg-7 order-lg-1">
                <?php foreach ($model->hotel->hotelReviews as $review) { ?>
                    <div class="review_card">
                        <div class="row">
                            <div class="col-md-2 user_info">
                                <figure><img src="img/avatar4.jpg" alt=""></figure>
                                <h5><?= $review->client_name ?></h5>
                            </div>
                            <div class="col-md-10 review_content">
                                <div class="clearfix mb-3">
                                    <span class="rating"><?= $review->rate ?><small>/5</small> <strong>Rating average</strong></span>
                                    <em><?= $review->created_at ?></em>
                                </div>
                                <?= $review->desc ?>
                            </div>
                        </div>
                        <!-- /row -->
                    </div>
                <?php } ?>

                <!-- /review_card -->
                <a href="#" class="btn_1 outline mt-2" data-cue="slideInUp" data-delay="150" data-show="true"
                   style="animation-name: slideInUp;animation-duration: 600ms;animation-timing-function: ease;animation-delay: 150ms;animation-direction: normal;animation-fill-mode: both;display: flex;width: 173px;margin-left: auto;padding: 12px 5px;">Смотреть
                    еще</a>
            </div>
        </div>
    </div>
    <!-- /reviews -->
    <div class="bg_white" id="first_section">
        <div class="container margin_120_95">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="title">
                        <small>Советы</small>
                        <h2><?= $model->advice_title ?>
                        </h2>
                        <?= $model->advice_description ?>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="room_facilities_list room_facilities_list-unic">
                        <ul data-cues="slideInLeft">
                            <?php foreach ($model->adviceItems as $item) { ?>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24"
                                         width="512" height="512"
                                         style="visibility: visible;width: 32px;height: 38px;margin-right: 16px;">
                                        <path
                                                d="M18.656.93,6.464,13.122A4.966,4.966,0,0,0,5,16.657V18a1,1,0,0,0,1,1H7.343a4.966,4.966,0,0,0,3.535-1.464L23.07,5.344a3.125,3.125,0,0,0,0-4.414A3.194,3.194,0,0,0,18.656.93Zm3,3L9.464,16.122A3.02,3.02,0,0,1,7.343,17H7v-.343a3.02,3.02,0,0,1,.878-2.121L20.07,2.344a1.148,1.148,0,0,1,1.586,0A1.123,1.123,0,0,1,21.656,3.93Z"
                                                style=" fill: #2575bf; "></path>
                                        <path
                                                d="M23,8.979a1,1,0,0,0-1,1V15H18a3,3,0,0,0-3,3v4H5a3,3,0,0,1-3-3V5A3,3,0,0,1,5,2h9.042a1,1,0,0,0,0-2H5A5.006,5.006,0,0,0,0,5V19a5.006,5.006,0,0,0,5,5H16.343a4.968,4.968,0,0,0,3.536-1.464l2.656-2.658A4.968,4.968,0,0,0,24,16.343V9.979A1,1,0,0,0,23,8.979ZM18.465,21.122a2.975,2.975,0,0,1-1.465.8V18a1,1,0,0,1,1-1h3.925a3.016,3.016,0,0,1-.8,1.464Z"
                                                style=" fill: #2575bf; "></path>
                                    </svg>
                                    <span> <?= $item->title ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>

    <div class="container margin_120_95" id="booking_section">
        <div class="row justify-content-between">
            <div class="col-xl-6">
                <div data-cue="slideInUp">
                    <div class="title">
                        <small>Booking
                        </small>
                        <h3>Ваш выбор:
                        </h3>
                    </div>
                    <div class="hotel">
                        <div class="hotel__chose">
                            Ваш выбор отеля
                        </div>
                        <div class="hotel__photo">
                            <img src="/uploads/hotels-assets/<?= $model->hotel->id ?>/<?= $model->hotel->main_image ?>" alt="">
                        </div>
                        <div class="hotel__box">
                            <div class="hotel__block">
                                <div class="hotel__name">Отель</div>
                                <div class="hotel__star">
                                    <svg width="12" height="13" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.61721 1.26224C5.73202 0.883685 6.26799 0.883686 6.38279 1.26224L7.4855 4.89846C7.53663 5.06707 7.69208 5.18237 7.86828 5.18237H11.4924C11.8731 5.18237 12.0385 5.66411 11.7381 5.89801L8.75972 8.21647C8.6291 8.31816 8.5746 8.48979 8.62264 8.6482L9.7489 12.3621C9.86215 12.7355 9.42834 13.0335 9.12041 12.7938L6.24571 10.556C6.10121 10.4435 5.89879 10.4435 5.75429 10.556L2.87959 12.7938C2.57166 13.0335 2.13785 12.7355 2.2511 12.3621L3.37736 8.6482C3.4254 8.48979 3.3709 8.31816 3.24028 8.21647L0.261931 5.89801C-0.0385419 5.66411 0.126859 5.18237 0.507638 5.18237H4.13172C4.30792 5.18237 4.46337 5.06707 4.5145 4.89846L5.61721 1.26224Z"
                                                fill="#FDDC2C"/>
                                    </svg>
                                    <svg width="12" height="13" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.61721 1.26224C5.73202 0.883685 6.26799 0.883686 6.38279 1.26224L7.4855 4.89846C7.53663 5.06707 7.69208 5.18237 7.86828 5.18237H11.4924C11.8731 5.18237 12.0385 5.66411 11.7381 5.89801L8.75972 8.21647C8.6291 8.31816 8.5746 8.48979 8.62264 8.6482L9.7489 12.3621C9.86215 12.7355 9.42834 13.0335 9.12041 12.7938L6.24571 10.556C6.10121 10.4435 5.89879 10.4435 5.75429 10.556L2.87959 12.7938C2.57166 13.0335 2.13785 12.7355 2.2511 12.3621L3.37736 8.6482C3.4254 8.48979 3.3709 8.31816 3.24028 8.21647L0.261931 5.89801C-0.0385419 5.66411 0.126859 5.18237 0.507638 5.18237H4.13172C4.30792 5.18237 4.46337 5.06707 4.5145 4.89846L5.61721 1.26224Z"
                                                fill="#FDDC2C"/>
                                    </svg>
                                    <svg width="12" height="13" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.61721 1.26224C5.73202 0.883685 6.26799 0.883686 6.38279 1.26224L7.4855 4.89846C7.53663 5.06707 7.69208 5.18237 7.86828 5.18237H11.4924C11.8731 5.18237 12.0385 5.66411 11.7381 5.89801L8.75972 8.21647C8.6291 8.31816 8.5746 8.48979 8.62264 8.6482L9.7489 12.3621C9.86215 12.7355 9.42834 13.0335 9.12041 12.7938L6.24571 10.556C6.10121 10.4435 5.89879 10.4435 5.75429 10.556L2.87959 12.7938C2.57166 13.0335 2.13785 12.7355 2.2511 12.3621L3.37736 8.6482C3.4254 8.48979 3.3709 8.31816 3.24028 8.21647L0.261931 5.89801C-0.0385419 5.66411 0.126859 5.18237 0.507638 5.18237H4.13172C4.30792 5.18237 4.46337 5.06707 4.5145 4.89846L5.61721 1.26224Z"
                                                fill="#FDDC2C"/>
                                    </svg>
                                    <svg width="12" height="13" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.61721 1.26224C5.73202 0.883685 6.26799 0.883686 6.38279 1.26224L7.4855 4.89846C7.53663 5.06707 7.69208 5.18237 7.86828 5.18237H11.4924C11.8731 5.18237 12.0385 5.66411 11.7381 5.89801L8.75972 8.21647C8.6291 8.31816 8.5746 8.48979 8.62264 8.6482L9.7489 12.3621C9.86215 12.7355 9.42834 13.0335 9.12041 12.7938L6.24571 10.556C6.10121 10.4435 5.89879 10.4435 5.75429 10.556L2.87959 12.7938C2.57166 13.0335 2.13785 12.7355 2.2511 12.3621L3.37736 8.6482C3.4254 8.48979 3.3709 8.31816 3.24028 8.21647L0.261931 5.89801C-0.0385419 5.66411 0.126859 5.18237 0.507638 5.18237H4.13172C4.30792 5.18237 4.46337 5.06707 4.5145 4.89846L5.61721 1.26224Z"
                                                fill="#FDDC2C"/>
                                    </svg>
                                    <svg width="12" height="13" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M5.61721 1.26224C5.73202 0.883685 6.26799 0.883686 6.38279 1.26224L7.4855 4.89846C7.53663 5.06707 7.69208 5.18237 7.86828 5.18237H11.4924C11.8731 5.18237 12.0385 5.66411 11.7381 5.89801L8.75972 8.21647C8.6291 8.31816 8.5746 8.48979 8.62264 8.6482L9.7489 12.3621C9.86215 12.7355 9.42834 13.0335 9.12041 12.7938L6.24571 10.556C6.10121 10.4435 5.89879 10.4435 5.75429 10.556L2.87959 12.7938C2.57166 13.0335 2.13785 12.7355 2.2511 12.3621L3.37736 8.6482C3.4254 8.48979 3.3709 8.31816 3.24028 8.21647L0.261931 5.89801C-0.0385419 5.66411 0.126859 5.18237 0.507638 5.18237H4.13172C4.30792 5.18237 4.46337 5.06707 4.5145 4.89846L5.61721 1.26224Z"
                                                fill="#FDDC2C"/>
                                    </svg>
                                </div>
                            </div>
                            <h5 class="hotel__title">
                                <?= $model->hotel->title ?>
                            </h5>
                            <div class="hotel__adress">
                                <?= $model->hotel->address_string ?>
                            </div>
                            <div class="hotel__information">
                                Люкс с двойной кроватью
                            </div>
                            <div class="hotel__items">
                                <?php if ($model->hotel->hasParking()): ?>
                                <div class="hotel__item">
                                    <svg width="11" height="15" viewBox="0 0 11 15" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M0 15V0H5.92308C7.33333 0 8.53205 0.486111 9.51923 1.45833C10.5064 2.43056 11 3.61111 11 5C11 6.38889 10.5064 7.56944 9.51923 8.54167C8.53205 9.51389 7.33333 10 5.92308 10H3.38462V15H0ZM3.38462 6.66667H6.09231C6.55769 6.66667 6.95609 6.50347 7.2875 6.17708C7.61891 5.85069 7.78462 5.45833 7.78462 5C7.78462 4.54167 7.61891 4.14931 7.2875 3.82292C6.95609 3.49653 6.55769 3.33333 6.09231 3.33333H3.38462V6.66667Z"
                                                fill="#262626"/>
                                    </svg>
                                    <span>Паркинг</span>
                                </div>
                                <?php endif; ?>
                                <?php if ($model->hotel->existRestaurant()): ?>
                                <div class="hotel__item">
                                    <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M2.6 14V7.595C1.86333 7.43167 1.24583 7.105 0.7475 6.615C0.249167 6.125 0 5.55333 0 4.9V0H1.73333V4.9H2.6V0H4.33333V4.9H5.2V0H6.93333V4.9C6.93333 5.55333 6.68417 6.125 6.18583 6.615C5.6875 7.105 5.07 7.43167 4.33333 7.595V14H2.6ZM11.2667 14V8.4H8.66667V3.5C8.66667 2.53167 9.08917 1.70625 9.93417 1.02375C10.7792 0.34125 11.8011 0 13 0V14H11.2667Z"
                                                fill="#262626"/>
                                    </svg>
                                    <span>Ресторан</span>
                                </div>
                                <?php endif; ?>
                                <?php if ($model->hotel->hasParam(ParamsHelper::WIFI_KEY)): ?>
                                <div class="hotel__item">
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                                d="M7 13C6.26139 13 5.6291 12.7171 5.10312 12.1514C4.57714 11.5856 4.31415 10.9056 4.31415 10.1111C4.31415 9.31667 4.57714 8.63657 5.10312 8.07083C5.6291 7.50509 6.26139 7.22222 7 7.22222C7.73861 7.22222 8.3709 7.50509 8.89688 8.07083C9.42286 8.63657 9.68585 9.31667 9.68585 10.1111C9.68585 10.9056 9.42286 11.5856 8.89688 12.1514C8.3709 12.7171 7.73861 13 7 13ZM7 11.5556C7.3693 11.5556 7.68545 11.4141 7.94844 11.1313C8.21143 10.8484 8.34293 10.5083 8.34293 10.1111C8.34293 9.71389 8.21143 9.37384 7.94844 9.09097C7.68545 8.8081 7.3693 8.66667 7 8.66667C6.6307 8.66667 6.31455 8.8081 6.05156 9.09097C5.78857 9.37384 5.65707 9.71389 5.65707 10.1111C5.65707 10.5083 5.78857 10.8484 6.05156 11.1313C6.31455 11.4141 6.6307 11.5556 7 11.5556ZM0.990408 4.04444L0 3.05139C0.906475 2.10046 1.95843 1.35417 3.15588 0.8125C4.35332 0.270833 5.63469 0 7 0C8.36531 0 9.64668 0.270833 10.8441 0.8125C12.0416 1.35417 13.0935 2.10046 14 3.05139L13.0096 4.04444C12.215 3.23796 11.3086 2.60301 10.2902 2.13958C9.27178 1.67616 8.17506 1.44444 7 1.44444C5.82494 1.44444 4.72822 1.67616 3.70983 2.13958C2.69145 2.60301 1.78497 3.23796 0.990408 4.04444ZM10.5588 6.51806C10.0887 6.06065 9.55156 5.70255 8.94724 5.44375C8.34293 5.18495 7.69384 5.05556 7 5.05556C6.30616 5.05556 5.65987 5.18495 5.06115 5.44375C4.46243 5.70255 3.92246 6.06065 3.44125 6.51806L2.45084 5.525C3.05516 4.92315 3.7462 4.4537 4.52398 4.11667C5.30176 3.77963 6.1271 3.61111 7 3.61111C7.8729 3.61111 8.69544 3.77963 9.46763 4.11667C10.2398 4.4537 10.9281 4.92315 11.5324 5.525L10.5588 6.51806Z"
                                                fill="#262626"/>
                                    </svg>
                                    <span>Бесплатный WiFi</span>
                                </div>
                                <?php endif; ?>
                            </div>


                        </div>
                    </div>
                    <div class="my-room">
                        <div class="my-room__chose">
                            Ваш выбор комнаты
                        </div>
                        <div class="my-room__photo">
                            <img src="/uploads/hotels-assets/<?= $model->hotel->id ?>/rooms/<?=$model->id ?>/<?= $model->main_photo ?>" alt="">
                        </div>
                        <div class="my-room__box">
                            <div class="my-room__block">
                                <div class="my-room__name">Комната</div>
                            </div>
                            <h5 class="hotel__title">
                                Двухместный номер с 1 кроватью
                            </h5>
                            <div class="my-room__items">
                                <div class="my-room__item">
                                        <span>
                                            Заезд
                                        </span>
                                    Пн 25 июня 2022
                                    <div class="my-room__time">
                                        С 15:00
                                    </div>
                                </div>
                                <div class="my-room__item">
                                        <span>
                                            Выезд
                                        </span>
                                    Пн 25 июня 2022
                                    <div class="my-room__time">
                                        До 15:00
                                    </div>
                                </div>
                            </div>
                            <div class="my-room__information">
                                Срок пребывания - <span>1 ночь</span>
                            </div>
                            <div class="my-room__information">
                            </div>
                        </div>
                    </div>
                    <div class="booking-information">
                        <div class="information">
                                <span>
                                    К оплате
                                </span>
                            <div class="information__price">
                                $ <span>считаем...</span>
                            </div>
                        </div>
                    </div>
                    <a href="#rooms" class="other-request">
                        <span>Не подходит?</span> Вы можете посмотреть еще варианты в этом отеле.
                        <div>Кликнув сюда
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-xl-6">
                <div data-cue="slideInUp">
                    <div id="message-booking"></div>
                    <form method="get" action="/hotels-assets/order" id="bookingform"
                          autocomplete="off">

                        <div class="booking_wrapper">
                            <p id="daterangepicker-result" class="d-none"></p>
                            <input type="hidden" id="date_booking" name="date_booking">
                            <div id="daterangepicker-embedded-container"
                                 class="embedded-daterangepicker clearfix mb-4">
                                <div class="error"
                                     style="position: absolute;font-size: 9px;color: #8b0e0e;bottom: -16px;z-index: 11111;left: 1px;">
                                    На этот период бронирование невозможно
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <input type="text" name="first_name" id="first_name"
                                                   class="form-control" placeholder="Имя"
                                                <?php if (Yii::$app->user->identity) {
                                                    echo 'value="' . Yii::$app->user->identity->userDetail->first_name . '"';
                                                } ?>>
                                            <div class="error"
                                                 style="position: absolute; font-size: 9px; color: #24262d;">Период
                                                бронирования
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <input type="text" name="daterange" id="daterange"
                                                   class="form-control" placeholder=""
                                                   value="" disabled>
                                            <input type="hidden" id="date_from" name="date_from">
                                            <input type="hidden" id="date_to" name="date_to">
                                            <div class="error"
                                                 style="position: absolute; font-size: 9px; color: #24262d;">Период
                                                бронирования
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--                                <div class="col-lg-6">-->
                                <!--                                    <div class="row">-->
                                <!--                                        <div class="col-6">-->
                                <!--                                            <div class="qty-buttons mb-3 version_2">-->
                                <!--                                                <input type="button" value="+" class="qtyplus"-->
                                <!--                                                       name="adults_booking">-->
                                <!--                                                <input type="text" name="adults_booking" id="adults_booking"-->
                                <!--                                                       value="" class="qty form-control" placeholder="1">-->
                                <!--                                                <input type="button" value="-" class="qtyminus"-->
                                <!--                                                       name="adults_booking">-->
                                <!--                                                <div class="error"-->
                                <!--                                                     style="position: absolute; font-size: 9px; color: #8b0e0e; bottom: -15px; display: none;">-->
                                <!--                                                    Поле обязательное</div>-->
                                <!--                                                <div class="info"-->
                                <!--                                                     style="position: absolute; font-size: 9px; color: #24262d; bottom: -15px;">-->
                                <!--                                                    Взрослых</div>-->
                                <!--                                            </div>-->
                                <!--                                        </div>-->
                                <!--                                        <div class="col-6">-->
                                <!--                                            <div class="mb-3 qty-buttons mb-3 version_2">-->
                                <!--                                                <input type="button" value="+" class="qtyplus"-->
                                <!--                                                       name="childs_booking">-->
                                <!--                                                <input type="text" name="childs_booking" id="childs_booking"-->
                                <!--                                                       value="" class="qty form-control" placeholder="1">-->
                                <!--                                                <input type="button" value="-" class="qtyminus"-->
                                <!--                                                       name="childs_booking">-->
                                <!--                                                <div class="error"-->
                                <!--                                                     style="position: absolute; font-size: 9px; color: #8b0e0e; bottom: -15px; display: none;">-->
                                <!--                                                    Поле обязательное</div>-->
                                <!--                                                <div class="info"-->
                                <!--                                                     style="position: absolute; font-size: 9px; color: #24262d; bottom: -15px;">-->
                                <!--                                                    Детей</div>-->
                                <!--                                            </div>-->
                                <!--                                        </div>-->
                                <!--                                    </div>-->
                                <!--                                </div>-->
                            </div>
                            <!-- / row -->
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="last_name" id="last_name"
                                               class="form-control"
                                               placeholder="Фамилия" <?php if (Yii::$app->user->identity) {
                                            echo 'value="' . Yii::$app->user->identity->userDetail->last_name . '"';
                                        } ?>>
                                        <div class="error"
                                             style="position: absolute; font-size: 9px; color: #8b0e0e;">Поле
                                            обязательное
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="email" name="email_booking" id="email_booking"
                                               class="form-control"
                                               placeholder="Email" <?php if (Yii::$app->user->identity) {
                                            echo 'value="' . Yii::$app->user->identity->email . '"';
                                        } ?>>
                                        <div class="error"
                                             style="position: absolute; font-size: 9px; color: #8b0e0e;">Поле
                                            обязательное
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="middle_name" id="middle_name"
                                               class="form-control"
                                               placeholder="Отчество" <?php if (Yii::$app->user->identity) {
                                            echo 'value="' . Yii::$app->user->identity->userDetail->middle_name . '"';
                                        } ?>>
                                        <div class="error"
                                             style="position: absolute; font-size: 9px; color: #8b0e0e;">Поле
                                            обязательное
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="phone" name="phone_booking" id="phone_booking"
                                               class="form-control"
                                               placeholder="Номер телефона" <?php if (Yii::$app->user->identity) {
                                            echo 'value="' . Yii::$app->user->identity->userDetail->phone . '"';
                                        } ?>>
                                        <div class="error"
                                             style="position: absolute; font-size: 9px; color: #8b0e0e;">Поле
                                            обязательное
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- / row -->
                            <hr>
                            <!-- / row -->
                        </div>
                        <!-- / booking_wrapper -->
                        <p class="text-end mt-4">
                            <input name="room-id" value="<?= $model->id ?>" hidden>
                            <input class="btn_1 outline" type="submit" value="Забронировать" id="submit-booking"
                                   style="padding-left: 32px;padding-right: 32px;">
                        </p>

                    </form>
                </div>
                <!-- /data cue -->
            </div>
            <!-- /col -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->

    <div class="container margin_120_100">
        <hr class="more_margin">
        <div class="row justify-content-between margin_60_0">
            <div class="col-lg-4">
                <div class="title">
                    <small>Популярные</small>
                    <h3><?= $model->qa_title ?></h3>
                </div>
                <?= $model->qa_description ?>
            </div>
            <div class="col-lg-7">
                <div role="tablist" class="mb-5 accordion" id="faq">
                    <?php foreach ($model->qa as $item) { ?>
                        <div class="card">
                            <div class="card-header" role="tab">
                                <h5 class="mb-0">
                                    <a class="collapsed" data-bs-toggle="collapse" href="#collapseOne_product"
                                       aria-expanded="false">
                                        <i class="indicator bi-plus-lg"></i><?= $item->title ?>
                                    </a>
                                </h5>
                            </div>
                            <div id="collapseOne_product" class="collapse" role="tabpanel" data-bs-parent="#faq">
                                <div class="card-body">
                                    <?= $item->answer ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <!-- /accordion -->
            </div>
        </div>
    </div>
    <div class="container container-rooms">
        <div id="rooms"></div>
        <div class="title mb-2">
            <small data-cue="slideInUp">Еще варианты</small>
            <h2 data-cue="slideInUp" data-delay="200">В отеле - "<?= $model->hotel->title ?>"</h2>
        </div>
        <div class="owl-carousel owl-theme carousel_item_3 rounded-img">
            <?php foreach ($model->hotel->hotelRooms as $room) { ?>
                <div class="item" data-cues="slideInUp" data-delay="300">
                    <a href="rooms/<?= $room->slug ?>" class="box_cat_rooms">
                        <figure>
                            <div class="background-image" data-background="url(<?= $room->getImage() ?>)"></div>
                            <div class="info">
                                <small><?= $room->priceFormat ?>/ночь</small>
                                <h3><?= $room->title ?></h3>
                                <span>Смотреть комнату</span>
                            </div>
                        </figure>
                    </a>
                </div>
            <?php } ?>
        </div>
        <p class="text-end"><a href="../" class="btn_1 outline mt-2" data-cue="slideInUp"
                               data-delay="150">Смотреть все комнаты</a></p>
    </div>
    <!-- /carousel-->

</main>

<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
    </svg>
</div>
<!-- /back to top -->


<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js" defer></script>

<?php
$this->registerJsFile("@web/hotels-assets/js/common_scripts.js");
$this->registerJsFile("@web/hotels-assets/js/common_functions.js");
$this->registerJsFile("@web/hotels-assets/js/jquery.flexslider.min.js");
$this->registerJsFile("@web/js/template_first/lib/select2.min.js");
$this->registerJsFile("@web/js/lib/slick.min.js");

$this->registerJsFile("@web/hotels-assets/js/slider_func.js");
$this->registerJsFile("@web/js/template_first/main.js");
//$this->registerJsFile("@web/js/form.js");
$this->registerJsFile("@web/hotels-assets/js/datepicker_inline.js");


?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        function parseDateRange(dateRangeString) {
            // Step 2: Split the original value into two date strings
            var dateStrings = dateRangeString.split("-");
            if (dateStrings.length === 2) {
                // Step 3: Create Date objects from the date strings
                var dateFrom = dateStrings[0];
                var dateTo = dateStrings[1];

                // Step 4: Set the values of the input elements with formatted date strings
                var inputDateFrom = document.getElementById("date_from");
                var inputDateTo = document.getElementById("date_to");
                // Check if the elements exist before setting the values
                if (inputDateFrom && inputDateTo) {
                    console.log(dateStrings[0]);
                    inputDateFrom.value = dateFrom;
                    inputDateTo.value = dateTo;
                }


                // Assuming you have the id, dateFrom, and dateTo values in PHP and they are available in JavaScript
                var id = <?php echo json_encode($model->id); ?>;
                var formData = new FormData();
                formData.append("id", id);
                formData.append("dateFrom", dateFrom);
                formData.append("dateTo", dateTo);

                console.log('id', {
                    id: id,
                    dateFrom: dateFrom,
                    dateTo: dateTo
                });

                // Create the data object to send as query parameters
                var queryParams = `room_id=${encodeURIComponent(id)}&date_from=${encodeURIComponent(dateFrom)}&date_to=${encodeURIComponent(dateTo)}`;

                fetch(`/hotels-assets/prepare-order-price?${queryParams}`, {
                    method: "GET",
                }).then(function(response) {
                        // Check if the response status is not 200 (OK)
                        if (!response.ok) {
                            throw new Error("Network response was not OK");
                        }

                        return response.json();
                    }).then(function(data) {
                    // Handle the response from the server here (if needed)

                    var sumPrice = data.sumPrice;

                    // Update the content of the span element with the sumPrice value
                    var spanElement = document.querySelector(".information__price span");
                    spanElement.textContent = sumPrice;
                })
                    .catch(function(error) {
                        // Handle error if the request fails
                        console.error("Error:", error);
                    });
            }
        }
        // Function to retrieve form values from localStorage and populate the forms
        function populateFormValues(formId) {

            const storedFormValues = localStorage.getItem('search-form');
            console.log(storedFormValues);
            if (storedFormValues) {
                const form = document.getElementById(formId);
                const formValues = JSON.parse(storedFormValues);


                parseDateRange(formValues.dates);
                $("#daterange").val(formValues.daterange);
            }
        }

        // Populate the forms when the page loads
        populateFormValues("bookingform");
    })
</script>
