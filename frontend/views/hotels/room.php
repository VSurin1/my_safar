<?php

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */
/* @var $model HotelForm */

use yii\data\ArrayDataProvider;
use frontend\models\form\HotelForm;
use yii\web\View;

$this->title = 'Бронирование отелей по всему Миру – быстрый поиск гостиниц для отдыха в Бишкеке, цены';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile("@web/hotels-assets/css/popups.css");
$this->registerCssFile("@web/css/template_first/popup.css");
$this->registerCssFile("@web/hotels-assets/css/vendors.min.css");
$this->registerCssFile("@web/hotels-assets/css/flex_slider.css");
$this->registerCssFile("@web/hotels-assets/css/custom.css");
$this->registerCssFile("@web/hotels-assets/css/bootstrap.min.css", ['depends' => [\frontend\assets\HeaderAsset::class]]);
$this->registerCssFile("@web/hotels-assets/css/style.css", ['depends' => [\frontend\assets\HeaderAsset::class]]);

$this->registerCssFile('https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.min.css', ['position' => View::POS_HEAD]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js', ['position' => View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js', ['position' => View::POS_END]);

$this->registerJs('
    (function ($) {
        "use strict";

    function initializeIntlTelInput(id, options) {
        $("#" + id).on("input", function () {
            var sanitizedValue = $(this).val().replace(/\D/g, "");
            $(this).val(sanitizedValue);
        }).intlTelInput(options);
    }

    function validate() {
        var number = $("#phone_booking").intlTelInput("getNumber");
        var iso = $("#phone_booking").intlTelInput("getSelectedCountryData").iso2;
        var exampleNumber = intlTelInputUtils.getExampleNumber(iso, 0, 0);

        if (number === "") {
            number = exampleNumber;
        }

        var formattedNumber = intlTelInputUtils.formatNumber(number, iso, intlTelInputUtils.numberFormat.NATIONAL);
        var isValidNumber = intlTelInputUtils.isValidNumber(number, iso);
        var validationError = intlTelInputUtils.getValidationError(number, iso);

        return number;
    }

    function setPlaceholderAndMaxLength(inputField, countryData) {
        var exampleNumber = intlTelInputUtils.getExampleNumber(countryData.iso2, true, intlTelInputUtils.numberType.MOBILE);
        var exampleNumberFormatted = intlTelInputUtils.formatNumber(exampleNumber, countryData.iso2, intlTelInputUtils.numberFormat.NATIONAL);
        
        var formattedWithoutLeadingZero = exampleNumberFormatted.replace(/^0+/, "");
        inputField.attr("placeholder", formattedWithoutLeadingZero);
        inputField.attr("maxlength", exampleNumber.replace(/\D/g, "").length);
    }

    $(document).ready(function () {
        var inputField = $("#phone_booking");

        initializeIntlTelInput("phone_booking", {
            "initialCountry": "KG",
            "preferredCountries": [],
            "separateDialCode": true,
        });

        var selectedCountry = inputField.intlTelInput("getSelectedCountryData");
        setPlaceholderAndMaxLength(inputField, selectedCountry);

        inputField.on("countrychange", function (e) {
            var newCountryData = inputField.intlTelInput("getSelectedCountryData");
            setPlaceholderAndMaxLength(inputField, newCountryData);
        });

        $("#bookingform").on("submit", function (event) {
            var number = validate();
            inputField.val(number);
            if ($("#checkbox__personal-data").is(":checked")) {
                $(".block__personal-error").text("");
                return true;
            } else {
                $(".block__personal-error").text("Это поле обязательное");
                return false;
            }
        });
    });
    })(jQuery);
', View::POS_END);

$allRooms = \common\models\HotelRoom::find()->where(['hotel_id' => $model->hotel_id])->all();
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
                        <small><?= Yii::t('app', 'Самое популярное') ?>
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
                                        fill: #4a4a4a;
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
                                <img src="<?= $imageLink ?>">
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a class="btn_1 outline" data-fslightbox="gallery_1" data-type="image"
                       href="<?= $model->imageLinks[0] ?>"><?= Yii::t('app', 'Смотреть в полном режиме') ?></a>


                    <?php for ($i = 1; $i < count($model->imageLinks); $i++) { ?>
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
                                                        style=" fill: #4a4a4a; "></path>
                                                <path d="M12,10H11a1,1,0,0,0,0,2h1v6a1,1,0,0,0,2,0V12A2,2,0,0,0,12,10Z"
                                                      style=" fill: #4a4a4a; "></path>
                                                <circle cx="12" cy="6.5" r="1.5" style="fill: #4a4a4a;"></circle>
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
                    <h2><?= Yii::t('app', 'Отзывы') ?></h2>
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
                                    <span class="rating"><?= $review->rate ?><small>/5</small> <strong><?= Yii::t('app', 'Rating average') ?></strong></span>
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
                   style="animation-name: slideInUp;animation-duration: 600ms;animation-timing-function: ease;animation-delay: 150ms;animation-direction: normal;animation-fill-mode: both;display: flex;width: 173px;margin-left: auto;padding: 12px 5px;"><?= Yii::t('app', 'Смотреть еще') ?></a>
            </div>
        </div>
    </div>
    <!-- /reviews -->
    <?php  if(count($model->adviceItems) > 0) { ?>
    <div class="bg_white" id="first_section">
        <div class="container margin_120_95">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="title">
                        <small><?= Yii::t('app', 'Советы') ?></small>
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
                                                style=" fill: #4a4a4a; "></path>
                                        <path
                                                d="M23,8.979a1,1,0,0,0-1,1V15H18a3,3,0,0,0-3,3v4H5a3,3,0,0,1-3-3V5A3,3,0,0,1,5,2h9.042a1,1,0,0,0,0-2H5A5.006,5.006,0,0,0,0,5V19a5.006,5.006,0,0,0,5,5H16.343a4.968,4.968,0,0,0,3.536-1.464l2.656-2.658A4.968,4.968,0,0,0,24,16.343V9.979A1,1,0,0,0,23,8.979ZM18.465,21.122a2.975,2.975,0,0,1-1.465.8V18a1,1,0,0,1,1-1h3.925a3.016,3.016,0,0,1-.8,1.464Z"
                                                style=" fill: #4a4a4a; "></path>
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
    <?php } ?>

    <div class="container margin_120_100">
        <hr class="more_margin">
        <div class="row justify-content-between margin_60_0">
            <div class="col-lg-4">
                <div class="title">
                    <small><?= Yii::t('app', 'Популярные') ?></small>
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
                                    <a class="collapsed" data-bs-toggle="collapse" href="#a<?= $item->id ?>"
                                       aria-expanded="false">
                                        <i class="indicator bi-plus-lg"></i><?= $item->title ?>
                                    </a>
                                </h5>
                            </div>
                            <div id="a<?= $item->id ?>" class="collapse" role="tabpanel" data-bs-parent="#faq">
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



?>

<script>
    var monthTranslations = {
        'янв.': 1,
        'февр.': 2,
        'марта': 3,
        'апр.': 4,
        'мая': 5,
        'июня': 6,
        'июля': 7,
        'авг.': 8,
        'сент.': 9,
        'окт.': 10,
        'нояб.': 11,
        'дек.': 12
    };

    var monthTranslationsToMonthNumber = {
        'янв.': 1,
        'февр.': 2,
        'марта': 3,
        'апр.': 4,
        'мая': 5,
        'июня': 6,
        'июля': 7,
        'авг.': 8,
        'сент.': 9,
        'окт.': 10,
        'нояб.': 11,
        'дек.': 12
    };

    function getDayName(date) {
        var daysOfWeek = ["Вс", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"];
        return daysOfWeek[date.getDay()];
    }

    document.addEventListener("DOMContentLoaded", function () {
        loadNightsCount();
        function parseDateRange(dateRangeString) {
            // Step 2: Split the original value into two date strings
            var dateStrings = dateRangeString.split("-");

            if (dateStrings.length == 2) {
                var currentDate = new Date();

                // Step 3: Create Date objects from the date strings
                var startDateString = dateStrings[0].trim();
                var endDateString = dateStrings[1].trim();

                var dateFrom = currentDate.getFullYear() + '-' + parseInt(monthTranslations[startDateString.split(' ')[2]]) + '-' + parseInt(startDateString.split(' ')[1]);
                var dateTo = currentDate.getFullYear() + '-' + parseInt(monthTranslations[endDateString.split(' ')[2]]) + '-' + parseInt(endDateString.split(' ')[1]);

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

                fetch(`/hotels/prepare-order-price/?${queryParams}`, {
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

                    if (data.isFree) {
                        $('.daterangepicker-error').addClass('d-none');
                    } else {
                        $('.daterangepicker-error').removeClass('d-none');
                    }
                })
                    .catch(function(error) {
                        // Handle error if the request fails
                        console.error("Error:", error);
                    });
            }
            loadNightsCount();
        }
        // Function to retrieve form values from localStorage and populate the forms
        function populateFormValues(formId) {

            const storedFormValues = localStorage.getItem('search-form');
            if (storedFormValues) {
                const form = document.getElementById(formId);
                const formValues = JSON.parse(storedFormValues);

                parseDateRange(formValues.daterange);

                var currentDate = new Date();
                let dataRangeArr = formValues.daterange.split("-");
                $('.hotel_room_date_from').html(dataRangeArr[0] + ' ' + currentDate.getFullYear());
                $('.hotel_room_date_to').html(dataRangeArr[1] + ' ' + currentDate.getFullYear());

                $("#daterange").val(formValues.daterange);
            }
        }

        // Populate the forms when the page loads
        populateFormValues("bookingform");


        // Загружаем календарь
        function loadDataPicker(formId) {
            let storedFormValues = localStorage.getItem('search-form');
            if (storedFormValues) {
                const form = document.getElementById(formId);
                const formValues = JSON.parse(storedFormValues);

                parseDateRange(formValues.dates);
                loadNightsCount();
                var dateRangeString = formValues.daterange;

                var dateParts = dateRangeString.split('-').map(function(part) {
                    return part.trim();
                });

                var startDateString = dateParts[0];
                var endDateString = dateParts[1];

                var currentDate = new Date();

                let dataFromInput = parseInt($('#date_from').val().split('-')[1]) - 1;
                let dataToInput = parseInt($('#date_to').val().split('-')[1]) - 1;

                var startDate = new Date(currentDate.getFullYear(), dataFromInput, parseInt(startDateString.split(' ')[1]));
                var endDate = new Date(currentDate.getFullYear(), dataToInput, parseInt(endDateString.split(' ')[1]));

                var formattedStartDate = (startDate.getMonth() + 1) + "-" + startDate.getDate() + "-" + String(startDate.getFullYear()).slice(-2) + " " + getDayName(startDate);
                var formattedEndDate = (endDate.getMonth() + 1) + "-" + endDate.getDate() + "-" + String(endDate.getFullYear()).slice(-2) + " " + getDayName(endDate);
            }

            var picker = $('#date_booking').daterangepicker({
                parentEl: '#daterangepicker-embedded-container',
                autoUpdateInput: false,
                autoApply :true,
                alwaysShowCalendars:true,
                startDate: formattedStartDate,
                endDate: formattedEndDate,
            });
            // range update listener
            picker.on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('MM-DD-YY') + ' to ' + picker.endDate.format('MM-DD-YY'));

                var originalDateStart = new Date(picker.startDate.format('ddd, MMMM D'));
                var originalDateEnd = new Date(picker.endDate.format('ddd, MMMM D'));

                var daysOfWeek = ['вс', 'пн', 'вт', 'ср', 'чт', 'пт', 'сб'];
                var months = ['янв.', 'февр.', 'марта', 'апр.', 'мая', 'июня', 'июля', 'авг.', 'сент.', 'окт.', 'нояб.', 'дек.'];

                var dayOfWeek = daysOfWeek[originalDateStart.getDay()];
                var dayOfMonth = originalDateStart.getDate();
                var monthName = months[originalDateStart.getMonth()];

                var dayOfWeek2 = daysOfWeek[originalDateEnd.getDay()];
                var dayOfMonth2 = originalDateEnd.getDate();
                var monthName2 = months[originalDateEnd.getMonth()];

                var formattedDateStart = dayOfWeek + ' ' + dayOfMonth + ' ' + monthName;
                var formattedDateEnd= dayOfWeek2 + ' ' + dayOfMonth2 + ' ' + monthName2;

                let storedFormValues = localStorage.getItem('search-form');
                let formValues = JSON.parse(storedFormValues);

                formValues.daterange = formattedDateStart + ' - ' + formattedDateEnd;
                localStorage.setItem('search-form', JSON.stringify(formValues));

                populateFormValues("bookingform");
            });
            // prevent hide after range selection
            picker.data('daterangepicker').hide = function () {};
            // show picker on load
            picker.data('daterangepicker').show();
        }

        loadDataPicker('bookingform');
    })

    document.addEventListener("DOMContentLoaded", function () {
        //Checking the inputs in the form
        const allInputsForm = document.querySelectorAll('.booking_wrapper .form-control');

        document.getElementById('bookingform').addEventListener('submit', function(event) {

            allInputsForm.forEach((input) => {
                const inputError = input.nextElementSibling;

                if (input.value.trim() === '') {
                    event.preventDefault();

                    inputError.textContent = 'Поле обязательное';
                } else {
                    inputError.textContent = '';
                }
            });
        });
    });
</script>


<script>
   function loadNightsCount()
   {

       let storedFormValues = localStorage.getItem('search-form');
       const formValues = JSON.parse(storedFormValues);

       var dateStrings = formValues.daterange.split("-");
       console.log('test');
       console.log(dateStrings);
       if (dateStrings.length == 2) {
           var currentDate = new Date();

           var startDateString = dateStrings[0].trim();
           var endDateString = dateStrings[1].trim();

           var dateFrom = currentDate.getFullYear() + '-' + parseInt(monthTranslations[startDateString.split(' ')[2]]) + '-' + parseInt(startDateString.split(' ')[1]);
           var dateTo = currentDate.getFullYear() + '-' + parseInt(monthTranslations[endDateString.split(' ')[2]]) + '-' + parseInt(endDateString.split(' ')[1]);

           // Конвертуємо дати в об'єкти Date
           var startDate = new Date(dateFrom);
           var endDate = new Date(dateTo);

           // Розраховуємо різницю між датами в мілісекундах
           var timeDiff = endDate - startDate;

           // Перетворюємо різницю в дні
           var nightsCount = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
           console.log('test');
           console.log(nightsCount);
           // Отримуємо елемент для вставки кількості ночей
           var nightsCountElement = document.getElementById("nightsCount");

           // Визначаємо форму слова "ночь" в залежності від кількості ночей
           var nightWordForm = getNounForm(nightsCount, ["ночь", "ночи", "ночей"]);

           // Вставляємо кількість ночей разом із відмінюванням у спан
           nightsCountElement.textContent = nightsCount + " " + nightWordForm;
       }
   }

    // Функція для відмінювання російського слова в залежності від числа
    function getNounForm(count, forms) {
        count = Math.abs(count);
        var lastDigit = count % 10;
        var secondLastDigit = (count / 10) % 10;

        if (lastDigit === 1 && secondLastDigit !== 1) {
            return forms[0];  // Форма для одного
        } else if (lastDigit >= 2 && lastDigit <= 4 && (secondLastDigit !== 1 || secondLastDigit === 0)) {
            return forms[1];  // Форма для 2-4
        } else {
            return forms[2];  // Форма для 5 і більше
        }
    }

</script>


<style>
    .daterangepicker {
        position: absolute;
        color: inherit;
        background-color: #fff;
        border-radius: 4px;
        border: 1px solid #ddd;
        width: 100%;
        max-width: none;
        padding: 0;
        margin-top: 7px;
        top: 100px;
        left: 20px;
        z-index: 3001;
        display: none;
        font-family: "Montserrat",Helvetica,sans-serif;
        font-size: 15px;
        line-height: 1em;
    }
    .embedded-daterangepicker .daterangepicker {
        position: relative!important;
        top: auto!important;
        left: auto!important;
        float: left;
        margin-top: 0;
        box-shadow: none;
        border: 1px solid #ededed!important;
        visibility: visible;
        opacity: 1;
        width: auto !important;
    }
    .cancelBtn {
        display: none;
    }
    .owl-carousel .owl-item img {
        height: 80vh;
        object-fit: cover;
    }
    #reviews {
        display: none;
    }
    .form-group input::placeholder {
        opacity: 0.5;
    }
    .page-room h1 {
        color: #fff !important;
    }
</style>
