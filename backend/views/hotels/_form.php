<?php

use common\models\hotel\HotelNearItem;
use common\models\hotel\HotelTopParams;
use common\models\hotel\Param;
use common\models\HotelImage;
use kartik\date\DatePicker;
use kartik\rating\StarRating;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\widgets\ActiveForm;
use common\models\City;
use common\models\Country;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelHotelImage HotelImage[] */
/* @var $imageLinks string[] */


?>

    <div class="hotel-form">
        <?php $form = ActiveForm::begin(['id' => 'hotel-form']); ?>

        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item active">
                <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-6" role="tab">Галлерея</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-7" role="tab">Параметер отеля</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">Основные возможности</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">О нас</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-3" role="tab">Ресторан</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-4" role="tab">SPA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-5" role="tab">Наполнение</a>
            </li>


        </ul>


        <div class="tab-content mt-3 mb-5">
            <div class="tab-pane fade active in" id="link-0" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                                            <?= $form->field($model, 'country_id')->widget(Select2::class, [
                                                'theme' => Select2::THEME_DEFAULT,
                                                'data' => Country::getArrayForDropdown(),
                                                'options' => ['placeholder' => 'Выберете страну...', 'id' => 'country_id'],
                                            ]); ?>

                                            <?= $form->field($model, "city_id")->widget(DepDrop::class, [
                                                'type' => DepDrop::TYPE_SELECT2,
                                                'options' => [
                                                    'id' => 'city_id',
                                                    'placeholder' => 'Выберите город...'
                                                ],
                                                'data' => ($model->country_id ? City::getArrayForDropdownForCountry($model->country_id) : []),
                                                'select2Options' => [
                                                    'theme' => Select2::THEME_DEFAULT,
                                                ],
                                                'pluginOptions' => [
                                                    'depends' => ['country_id'],
                                                    'url' => Url::to(['city/sub']),
                                                    'placeholder' => 'Выберите город ...'
                                                ]
                                            ]) ?>

                                            <?= $form->field($model, 'link')->textInput(['maxlength' => true]) ?>

                                            <?= $form->field($model, 'address_string')->textInput(['maxlength' => true]) ?>

                                            <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

                                            <?= $form->field($model, 'settlement_time')->widget(\kartik\time\TimePicker::class, [
                                                'pluginOptions' => [
                                                    'autoclose' => true,
                                                    'startDate' => date('H:i'),
                                                    'showMeridian' => false,
                                                ],
                                                'options' => [
                                                    'placeholder' => 'Заезд',
                                                    'autocomplete' => 'off',
                                                ],
                                            ]) ?>


                                            <?= $form->field($model, 'eviction_time')->widget(\kartik\time\TimePicker::class, [
                                                'pluginOptions' => [
                                                    'autoclose' => true,
                                                    'startDate' => date('H:i'),
                                                    'showMeridian' => false,
                                                ],
                                                'options' => [
                                                    'placeholder' => 'Выезд',
                                                    'autocomplete' => 'off',
                                                ],
                                            ]) ?>

                                            <?= $form->field($model, 'prepayment')->checkbox()?>

                                            <?= $form->field($model, 'rate')->textInput(['type' => 'number', 'min' => 1, 'max' => 5]) ?>

                                            <?= $form->field($model, 'desc')->widget(CKEditor::class, [
                                                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                                                    'toolbar' => [
                                                        ['Italic', 'Bold', 'Underline'],
                                                    ],
                                                    'preset' => 'base',
                                                ]),
                                            ]) ?>

                                            <?=
                                            FileInput::widget([
                                                'model' => $model,
                                                'attribute' => 'main_image',
                                                'name' => 'main_image',
                                                'options' => [
                                                    'multiple' => false,
                                                    'accept' => 'image/*'
                                                ],
                                                'pluginOptions' => [
                                                    'initialPreview' => $model->getMainImage() ?? '',
                                                    'initialPreviewAsData' => true,
                                                    'showCaption' => false,
                                                    'showRemove' => false,
                                                    'showUpload' => false,
                                                    'browseClass' => 'btn btn-primary btn-block',
                                                    'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                    'browseLabel' =>  'Загрузить фото отеля',
                                                    'allowedFileExtensions' => ['jpg','jpeg','gif','png'],
                                                    'overwriteInitial' => false
                                                ],
                                            ]);
                                            ?>





                                        </div>
                                    </div>
                                </div>
                            </div>






                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-1" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-main-features', [
                                'model' => $model,
                                'form' => $form,
                                'hotelTopParams' => $hotelTopParams
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-6" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-gallery', [
                                'model' => $model,
                                'form' => $form,
                                'modelHotelImage' => $modelHotelImage,
                                'imageLinks' => $imageLinks
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-7" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-params', [
                                'model' => $model,
                                'form' => $form,
                                'hotelParams' => $hotelParams
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>




            <div class="tab-pane fade in" id="link-6" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-gallery', [
                                'model' => $model,
                                'form' => $form,
                                'modelHotelImage' => $modelHotelImage,
                                'imageLinks' => $imageLinks
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-2" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-about-form', [
                                'model' => $model,
                                'form' => $form,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-3" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-rest-form', [
                                'model' => $model,
                                'form' => $form,
                                'modelHotelRestaurant' => $modelHotelRestaurant,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-4" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-spa-form', [
                                'model' => $model,
                                'form' => $form,
                                'modelHotelSpa' => $modelHotelSpa,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade in" id="link-5" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('_hotel-near-form', [
                                'model' => $model,
                                'form' => $form,
                                'hotelPlacesNearby' => $hotelPlacesNearby,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="form-group">
            <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>


    <style>
        .file-thumbnail-footer, .fileinput-remove-button, .fileinput-upload-button {
            display: none;
        }
        .s2-select-label {
            display: none !important;
        }
    </style>

<?php
$js = '
    $(".form_wrapper_voucher_info").on("afterInsert", function(e, item) {
    console.log(item);
        $(this).find(".voucher_info_tour_core_id").val("' . $hotelPlacesNearby->id . '");
    });
';
$this->registerJs($js);

$js = '
    $(".form_wrapper_near_item").on("afterInsert", function(e, item) {
    console.log(item);
        $(this).find(".near_id").val("' . $hotelPlacesNearby->id . '");
    });
';
$this->registerJs($js);
?>
<!---->
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--<script>-->
<!--    $(document).ready(function() {-->
<!--        console.log('ready');-->
<!--        $("#hotel-form").on("submit", function(event) {-->
<!--           // event.preventDefault(); // Передайте цю строку, щоб уникнути перезавантаження сторінки-->
<!---->
<!--            console.log($('#hotelimage-imagefiles').val());-->
<!---->
<!--            if (!$('#hotelimage-imagefiles').val()) {-->
<!--                isValid = false;-->
<!--                $('#imageFiles-error').text('Значение не может быть пустым.');-->
<!--            } else {-->
<!--                isValid = true;-->
<!--                $('#imageFiles-error').text('');-->
<!--            }-->
<!---->
<!--            console.log(isValid);-->
<!---->
<!--            // Якщо форма не валідна, не надсилайте Ajax-запит-->
<!--            if (!isValid) {-->
<!--                return false;-->
<!--            }-->
<!---->
<!--            if(isValid) {-->
<!---->
<!--            }-->
<!--        });-->
<!--    });-->
<!--</script>-->
