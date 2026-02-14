<?php

use yii\data\ArrayDataProvider;
use yii\web\View;
use frontend\models\form\HotelForm;
use common\models\service\AdditionalService;

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */
/* @var $model common\models\Hotel */
/* @var $filterFromSession array */
/* @var $hotelForm HotelForm */
/* @var $modelAdditional AdditionalService */

$this->title = 'Бронирование отелей по всему Миру – быстрый поиск гостиниц для отдыха в Бишкеке, цены';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile("@web/hotels-assets/css/popups.css");
$this->registerCssFile("@web/css/template_first/popup.css");
$this->registerCssFile("@web/hotels-assets/css/vendors.min.css");
$this->registerCssFile("@web/hotels-assets/css/flex_slider.css");
$this->registerCssFile("@web/hotels-assets/css/custom.css");
$this->registerCssFile("@web/hotels-assets/css/bootstrap.min.css", ['depends' => [\frontend\assets\HeaderAsset::class]]);
$this->registerCssFile("@web/hotels-assets/css/style.css", ['depends' => [\frontend\assets\HeaderAsset::class]]);
?>

<main>
    <form method="get" action="/hotels/order/" id="bookingform" autocomplete="off" data-hotel_id="<?= $model->id ?>" style="display:none;">
        <div class="form-calendar">
            <?= $this->render('_booking-form', [
                'modelHotel' => $model,
                'filterFromSession' => $filterFromSession,
                'hotelForm' => $hotelForm,
                'modelAdditional' => $modelAdditional,
            ]); ?>
        </div>
    </form>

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
                            <small><?= Yii::t('app', 'Об отеле') ?></small>
                            <h2>
                               <?= $model->title ?>
                            </h2>
                        </div>
                        <div class="lead big-desc">
                            <?= $model->about_small_desc ?>
                        </div>
                        <p>
                            <?= $model->about_big_desc ?>
                        </p>
                        <p><em> <a style=" color: #000;" href="<?= $model->link ?>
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
                            <small><?= Yii::t('app', 'Основные возможности') ?></small>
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
                            <div class="title" style="min-height: 4px">
                                <h5><?= $nearby->title ?></h5>
                            </div>
                            <div class="room_facilities_list">
                                <ul data-cues=".justify-content-between">
                                    <?php foreach ($nearby->items as $nearbyItem) { ?>
                                        <li data-cue="slideInLeft" data-show="true"
                                            style="animation-name: slideInLeft; animation-duration: 600ms; animation-timing-function: ease; animation-delay: 0ms; animation-direction: normal; animation-fill-mode: both; min-height: 71px">
                                            <svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24"
                                                 width="512" height="512"
                                                 style="visibility: visible;width: 14px;height: 14px;margin-right: 5px;">
                                                <path
                                                        d="M12,0A12,12,0,1,0,24,12,12.013,12.013,0,0,0,12,0Zm0,22A10,10,0,1,1,22,12,10.011,10.011,0,0,1,12,22Z"
                                                        style=" fill: #4a4a4a; "></path>
                                                <path d="M12,10H11a1,1,0,0,0,0,2h1v6a1,1,0,0,0,2,0V12A2,2,0,0,0,12,10Z"
                                                      style=" fill: #4a4a4a; "></path>
                                                <circle cx="12" cy="6.5" r="1.5" style="fill: #4a4a4a;"></circle>
                                            </svg>
                                            <div class="item-near-div" style=" width: 80%; font-size: 13px; line-height: 20px; "> <?= $nearbyItem->title ?>
                                             </div>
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
</main>

<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>

<style>
.form-control:disabled {
    background-color: #fff;
    opacity: 1;
}
</style>

<?php $currentLang = $_SESSION['lang']; ?>

<script>
    var currentLang = '<?= $currentLang ?>';
    
    document.addEventListener("DOMContentLoaded", function() {
    const storedItem = localStorage.getItem("search-form");

    if (!storedItem) {

        function formatDate(date) {
            const options = { weekday: 'short', day: 'numeric', month: 'short' };
            const formattedDate = new Intl.DateTimeFormat('ru-RU', options).format(date);

            return formattedDate.replace(/,\s+/g, ' ');
        }

        const currentDate = new Date();
        const formattedDate = formatDate(currentDate);
        

        const initialFormValues = {
            city: "",
            dates: "",
            daterange: `${formattedDate} - ${formattedDate}`,
            adults: "",
            childrens: "",
            babies: ""
        };

        localStorage.setItem("search-form", JSON.stringify(initialFormValues));
    }

});
</script>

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