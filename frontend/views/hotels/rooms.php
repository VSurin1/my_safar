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


?>

<main>

    <div class="hero medium-height jarallax medium-list" data-jarallax data-speed="0.2">
        <img class="jarallax-img" src="/hotels-assets/img/rooms/4.jpg" alt="">
        <div class="wrapper opacity-mask d-flex align-items-center justify-content-center text-center animate_hero" data-opacity-mask="rgba(0, 0, 0, 0.5)">
            <div class="container">
                <small class="slide-animated one"><?= $model->title ?></small>
                <h1 class="slide-animated two">Доступные комнаты</h1>
            </div>
        </div>
    </div>
    <!-- /Background Img Parallax -->
    <?php if(count($model->hotelRooms) > 0) { ?>
    <div class="container margin_120_95 pb-0" id="first_section">
        <?php foreach ($model->hotelRooms as $room) { ?>
            <div class="row_list_version_1">
                <div class="pinned-image rounded_container pinned-image--medium">
                    <div class="pinned-image__container">
                        <img src="<?= $room->getImage() ?>" alt="">
                    </div>
                </div>
                <!-- /pinned-image -->
                <div class="row justify-content-start">
                    <div class="col-lg-8">
                        <div class="box_item_info" data-jarallax-element="-30">
                            <small><?= $room->priceFormat ?>/ночь</small>
                            <h2><?= $room->title ?></h2>
                            <p>в отеле <?= $model->title ?></p>
                            <div class="facilities clearfix">
                                <ul>
                                    <li>
                                        <i class="customicon-double-bed"></i> <?= $room->getBedsCountFormatted() ?>
                                    </li>
                                   <li>
                                        <i class="customicon-wifi"></i> <?php echo $room->isFreeWifi() ? 'Free Wifi' : 'No Wifi'  ?>
                                     </li>
                                    <li>
                                        <i class="bi bi-arrows-move"></i> <?= $room->room_size ?>  кв. м
                                    </li>
                                </ul>
                            </div>
                            <div class="box_item_footer d-flex align-items-center justify-content-between">
                                <a href="./<?= $room->slug ?>" class="btn_4 learn-more">
                                    <span class="circle">
                                        <span class="icon arrow"></span>
                                    </span>
                                    <span class="button-text">Подробнее</span>
                                </a>
                            </div>
                            <!-- /box_item_footer -->
                        </div>
                        <!-- /box_item_info -->
                    </div>
                    <!-- /col -->
                </div>
                <!-- /row -->
            </div>
        <?php } ?>
    </div>
    <?php } ?>
    <!-- /container -->

</main>

<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
<!-- /back to top -->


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
