<?php
/* @var $this View */
/* @var $dataProvider ArrayDataProvider */

/* @var $model HotelForm */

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

var_dump($model->getTopFourRooms()); die;
?>

<main>
    <div class="slider">
        <div id="slider" class="flexslider">
            <ul class="slides">
                <?php foreach ($model->getTopFourRooms() as $room) { ?>
                    <li>
                        <img src="<?= $room->getImage() ?>" alt="">
                        <div class="meta">
                            <h3><?= $room->title ?></h3>
                            <div class="info">
                                <p>в отеле <span><b><?= $model->title ?></b></span></p>
                            </div>
                            <a href="./rooms/<?= $room->slug ?>" class="btn_1 outline white">Смотреть комнату</a>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div id="carousel_slider_wp">
            <div id="carousel_slider" class="flexslider">
                <ul class="slides">
                <?php foreach ($model->getTopFourRooms() as $room) { ?>
                    <li style="width: 280px;
    margin-right: 40px;
    float: left;
    display: block;">
                        <img src="<?= $room->getImage() ?>" alt="">
                        <div class="caption">
                            <h3><?= $room->title ?><span><?= $room->priceFormat ?> / Ночь</span></h3>
<!--                            <small>2 Guests - 25m<sup>2</sup></small>-->
                        </div>
                    </li>
                <?php } ?>
                </ul>
            </div>
        </div>
    </div>
    <!-- /slider -->

    <div class="pattern_2">
        <div class="container margin_120_95" id="first_section">
            <div class="row justify-content-between flex-lg-row-reverse align-items-center">
                <div class="col-lg-5">
                    <div class="parallax_wrapper">
                        <img src="<?= $model->getAboutBigImage() ?>" alt="" class="img-fluid rounded-img">
                        <div data-cue="slideInUp" class="img_over"><span data-jarallax-element="-30"><img
                                        src="<?= $model->getAboutSmallImage() ?>" alt="" class="rounded-img"></span></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="intro">
                        <div class="title">
                            <small>Об отеле</small>
                            <h2>
                               <?= $model->title ?>
                            </h2>
                        </div>
                        <p class="lead">
                            <?= $model->about_big_desc ?>
                        </p>
                        <p>
                            <?= $model->about_small_desc ?>
                        </p>
                        <p><em> <a href="<?= $model->link ?>
                                   target="_blank"><?= $model->address_string ?> </a> </em></p>
                    </div>
                </div>
            </div>
            <!-- /Row -->
        </div>
    </div>
    <!-- /Pattern  -->


    <div class="bg_white">
        <div class="container margin_120_95">
            <div>
                <div class="row justify-content-between">
                    <div class="col-lg-5 fixed_title">
                        <div class="title">
                            <small>Основные возможности</small>
                            <h2> <?= $model->title ?> </h2>
                            <p> <?= $model->main_features_desc ?></p>
                        </div>
                        <div class="list_ok">
                            <ul>
                                <?php  foreach ($model->topParams as $topParam) {  ?>
                                    <li data-cue="slideInUp" data-delay="200">
                                        <h5><?= $topParam->param->title ?></h5>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 ">
                        <?php

                           foreach ($model->imageLinks as $imageLink) {
                               ?>
                               <div data-cue="fadeIn" data-delay="500">
                                   <figure><img src="<?= $imageLink ?>" alt="" class="img-fluid rounded-img">
                                   </figure>
                               </div>
                               <?php
                           }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- /container-->
    </div>


    <div class="marquee">
        <div class="track">
            <div class="content">&nbsp;Relax Enjoy Luxury Holiday Travel Discover Experience Relax Enjoy Luxury
                Holiday Travel Discover Experience Relax Enjoy Luxury Holiday Travel Discover Experience Relax Enjoy
                Luxury Holiday Travel Discover Experience</div>
        </div>
    </div>
    <!-- /marquee-->

    <div class="bg_white">
        <div class="container margin_120_95">
             <?php if($model->existRestaurant()) { ?>
            <div class="row justify-content-between d-flex align-items-center add_bottom_90">
                <div class="col-lg-6">
                    <div class="pinned-image rounded_container pinned-image--small mb-4">
                        <div class="pinned-image__container">
                            <img src="<?= $model->hotelRestaurant->getImage() ?>" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="title">
                        <small><?= $model->title ?></small>
                        <h3><?= $model->hotelRestaurant->title ?></h3>
                        <?= $model->hotelRestaurant->description ?>
                    </div>
                </div>
            </div>
            <?php } ?>
            <!-- /row-->

             <?php if($model->existSpa()) { ?>
            <div class="row justify-content-between d-flex align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="pinned-image rounded_container pinned-image--small mb-4">
                        <div class="pinned-image__container">
                            <img src="<?= $model->hotelSpa->getImage() ?>" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 order-lg-1">
                    <div class="title">
                        <small><?= $model->title ?></small>
                        <h3><?= $model->hotelSpa->title ?></h3>
                        <?= $model->hotelSpa->description ?>

                    </div>
                </div>
            </div>
           <?php } ?>
            <!-- /row-->
        </div>
        <!-- /container-->
    </div>
    <!-- /bg_white -->

    <div class="items-first_section">
        <div class="bg_white" id="first_section">
            <div class="container margin_70_95">
                <div class="row justify-content-between" style="row-gap: 50px;">
                    <?php foreach ($model->hotelNear as $nearby) { ?>
                        <div class="col-lg-4">
                            <div class="title">
                                <h5><?= $nearby->title ?></h5>
                            </div>
                            <div class="room_facilities_list">
                                <ul data-cues=".justify-content-between">
                                    <?php foreach ($nearby->items as $nearbyItem) { ?>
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
                                            </svg><span
                                                    style=" width: 80%; font-size: 13px; line-height: 20px; "> <?= $nearbyItem->title ?>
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

    <div class="container margin_120_95">
        <div class="title mb-2">
            <small data-cue="slideInUp">Доступные</small>
            <h2 data-cue="slideInUp" data-delay="200">Номера в отеле - "<?= $model->title ?>"</h2>
        </div>
        <div class="owl-carousel owl-theme carousel_item_3 rounded-img">
            <?php foreach ($model->hotelRooms as $room) { ?>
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
        <!-- /carousel-->
        <p class="text-end"><a href="./rooms" class="btn_1 outline mt-2" data-cue="slideInUp"
                               data-delay="150">Смотреть все комнаты</a></p>
    </div>

    <div class="parallax_section_1 jarallax" data-jarallax data-speed="0.2">
        <img class="jarallax-img kenburns-2" src="img/hero_home_1.jpg" alt="">
        <div class="wrapper opacity-mask d-flex align-items-center justify-content-center text-center"
             data-opacity-mask="rgba(0, 0, 0, 0.5)">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="title white">
                            <small class="mb-1">Отзывы</small>
                            <h2>Что говорят клиенты?</h2>
                        </div>
                        <div class="carousel_testimonials owl-carousel owl-theme nav-dots-orizontal">
                            <?php foreach ($model->hotelReviews as $review) { ?>
                                <div>
                                    <div class="box_overlay">
                                        <div class="pic">
                                            <figure><img src="img/testimonial_1.jpg" alt="" class="img-circle">
                                            </figure>
                                            <h4><?= $review->client_name ?><small><?= $model->created_at ?></small></h4>
                                        </div>
                                        <div class="comment">
                                            <?= $review->desc ?>
                                        </div>
                                    </div>
                                    <!-- End box_overlay -->
                                </div>
                            <?php } ?>

                        </div>
                        <!-- End carousel_testimonials -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<a href="#rooms" class="btn_1 btn_1_global outline mt-2" data-cue="slideInUp" data-delay="150">Забронировать
    номер</a>

<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>


<?php
$this->registerJsFile("@web/hotels-assets/js/common_scripts.js");
$this->registerJsFile("@web/hotels-assets/js/common_functions.js");
$this->registerJsFile("@web/hotels-assets/js/jquery.flexslider.min.js");
$this->registerJsFile("@web/js/template_first/lib/select2.min.js");
$this->registerJsFile("@web/js/lib/slick.min.js");

$this->registerJsFile("@web/hotels-assets/js/slider_func.js");
$this->registerJsFile("@web/js/template_first/main.js");
$this->registerJsFile("@web/js/form.js");

?>