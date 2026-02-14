<?php

use common\models\Nutrition;
use kartik\file\FileInput;
use kartik\select2\Select2;

use mihaildev\elfinder\ElFinder;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">

    <?php $form = ActiveForm::begin(['id' => 'room-form']); ?>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">Цена</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-9" role="tab">Вместительность</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">Об этом номере</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-3" role="tab">Советы</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-4" role="tab">Вопросы и ответы</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-5" role="tab">Наполнение</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-6" role="tab">Медиа Галерея</a>
        </li>
    </ul>

    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-0" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <div class="panel panel-default">
                            <div class="panel-body">
                              <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                              <?= $form->field($model, 'slogan')->textInput(['maxlength' => true]) ?>


                              <?=
                              FileInput::widget([
                                  'model' => $model,
                                  'attribute' => 'main_photo',
                                  'name' => 'main_photo',
                                  'options' => [
                                      'multiple' => false,
                                      'accept' => 'image/*'
                                  ],
                                  'pluginOptions' => [
                                      'initialPreview' => $model->getImage() ?? '',
                                      'initialPreviewAsData'=>true,
                                      'showCaption' => false,
                                      'showRemove' => false,
                                      'showUpload' => false,
                                      'browseClass' => 'btn btn-primary btn-block',
                                      'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                      'browseLabel' =>  'Выбрать фото комнаты',
                                      'allowedFileExtensions' => ['jpg','gif','png'],
                                      'overwriteInitial' => false
                                  ],
                              ]);
                              ?>




                            </div>
                        </div>







                        <div class="panel panel-default">
                            <div class="panel-body">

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
                        <?= $this->render('_room-price-form', [
                            'model' => $model,
                            'form' => $form,
                            'roomDaysRange' => $roomDaysRange,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade in" id="link-2" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-about-form', [
                            'model' => $model,
                            'form' => $form,
                            'aboutParams' => $aboutParams,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="tab-pane fade in" id="link-3" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-advice-form', [
                            'model' => $model,
                            'form' => $form,
                            'advice' => $advice,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="tab-pane fade in" id="link-4" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-qa-form', [
                            'model' => $model,
                            'form' => $form,
                            'roomQa' => $roomQa,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="tab-pane fade in" id="link-5" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-additional-items-form', [
                            'model' => $model,
                            'form' => $form,
                            'additionalItems' => $additionalItems,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade in" id="link-6" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-gallery-form', [
                            'model' => $model,
                            'form' => $form,
                            'roomImage' => $roomImage,
                            'imagLinks' => $imagLinks,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade in" id="link-7" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-reviews-form', [
                            'model' => $model,
                            'form' => $form
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade in" id="link-9" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_room-capacity-form', [
                            'model' => $model,
                            'form' => $form,
                            'modelBeds' => $modelBeds,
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
    .s2-select-label {
        display: none !important;
    }
</style>