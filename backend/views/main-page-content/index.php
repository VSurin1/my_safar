<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;

/* @var $this yii\web\View */
/* @var $model common\models\MainPageContent */

$this->title = 'Главная страница';
?>
<div class="main-page-content-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="main-page-content-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'slider_title')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item1_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item2_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item3_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item4_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item5_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item6_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item7_after_slider')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'video_title')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'video_description')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item1_title_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item1_description_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item2_title_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item2_description_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item3_title_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item3_description_after_video')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'title_faq')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'title_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item1_title_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item1_price_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item2_title_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item2_price_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item3_title_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'item3_price_free')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'title_before_airplane')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'description_before_airplane')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'title_after_airplane')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'description_after_airplane')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'airplane_item1_title')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'airplane_item1_description')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>
    <?= $form->field($model, 'airplane_item2_title')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'airplane_item2_description')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>
    <?= $form->field($model, 'airplane_item3_title')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'airplane_item3_description')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>
    <?= $form->field($model, 'title_economy')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>
    <?= $form->field($model, 'description_economy')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
            'toolbar' => [
                ['Italic', 'Bold', 'Underline'],
            ],
        ]),
    ]) ?>
    <?= $form->field($model, 'title_after_economy')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'description_after_economy')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item1')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item1')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item1')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item2')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item2')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item3')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item3')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item3')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message4_item3')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item4')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item4')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item4')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item5')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item5')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item5')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item6')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item6')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item6')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message1_item7')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message2_item7')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'message3_item7')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'title_create_account')->textArea(['maxlength' => true]) ?>
    <?= $form->field($model, 'description_create_account')->textArea(['maxlength' => true]) ?>
    

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>