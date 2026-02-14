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

                                            <?= $form->field($model, 'icon')->textInput(['maxlength' => true]) ?>

                                            <?= $form->field($model, 'capacity')->textInput(['type' => 'number', 'maxlength' => true]) ?>


                                        </div>
                                    </div>
                                </div>
                            </div>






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
    </style>