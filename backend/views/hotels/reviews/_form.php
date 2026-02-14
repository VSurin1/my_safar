<?php

use common\models\Hotel;
use kartik\file\FileInput;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use common\models\UserDetail;
use kartik\rating\StarRating;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;

/* @var $this yii\web\View */
/* @var $model common\models\Reviews */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="reviews-form">
    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'hotel_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => Hotel::getArrayForDropdown(),
        'options' => ['placeholder' => 'Выберете отель...', 'id' => 'hotel_id'],
    ]); ?>


    <?= $form->field($model, 'client_name')->textInput(['maxlength' => true])   ?>


    <?=
    FileInput::widget([
        'model' => $model,
        'attribute' => 'client_photo',
        'name' => 'client_photo',
        'options' => [
            'multiple' => false,
            'accept' => 'image/*'
        ],
        'pluginOptions' => [
            'initialPreview' => $model->client_photo ?? '',
            'showCaption' => false,
            'showRemove' => false,
            'showUpload' => false,
            'browseClass' => 'btn btn-primary btn-block',
            'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
            'browseLabel' =>  'Загрузить фото клиента',
            'allowedFileExtensions' => ['jpg','jpeg','gif','png'],
            'overwriteInitial' => false
        ],
    ]);
    ?>


    <?= $form->field($model, 'rate')->widget(StarRating::class, [
        'pluginOptions' => [
            'theme' => 'krajee-svg',
            'step' => 1,
            'showClear' => false,
        ]
    ]); ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
        ]),
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
