<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\AboutUsPageContent */

$this->title = 'Страница о нас';
?>
<div class="about-us-page-content-index">

    <div class="about-us-page-content-form">

        <?php $form = ActiveForm::begin([
            'id' => 'pages-content',
            'action' => ['/all-settings/about-us-page-content']
        ]); ?>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Первый блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'first_block_title_after_stars')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_main_text')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>

                <?= $form->field($model, 'first_block_first_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_first_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "first_block_first_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFirstCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'first_block_second_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_second_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "first_block_second_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSecondCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'first_block_third_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_third_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "first_block_third_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getThirdCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'first_block_four_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_four_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "first_block_four_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFourCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, "first_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFirstBlockImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Второй блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'second_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_main_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "second_block_video_background_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getVideoBackgroundImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'second_block_video_link')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_first_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_first_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_second_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_second_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_third_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_third_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_four_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_four_card_desc')->textArea(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Третий блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'third_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_button_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "third_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getThirdBlockImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Четвертый блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'four_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_main_desc')->textArea(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>