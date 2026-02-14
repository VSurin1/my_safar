<?php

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

    <?= $form->field($model, 'user_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => UserDetail::getArrayForDropdown(),
        'options' => ['placeholder' => 'Выберете клиента...', 'id' => 'user_id'],
    ]); ?>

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
