<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\MainPageContent */

?>
<div class="main-page-content-form">

    <?php $form = ActiveForm::begin([
        'id' => 'pages-content',
        'action' => ['/all-settings/main-page-content'],
    ]); ?>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Первый блок</h4>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-lg-4">
                    <?= $form->field($model, 'main_title_first_part')->textInput() ?>
                </div>
                <div class="col-lg-4">
                    <?= $form->field($model, 'main_title_second_part')->textInput() ?>
                </div>
                <div class="col-lg-4">
                    <?= $form->field($model, 'main_title_third_part')->textInput() ?>
                </div>
            </div>
            <?= $form->field($model, "main_banner_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getBannerImage() ?? '',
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
            <?= $form->field($model, 'slider_title')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item1_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item1_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getFirstItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item2_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item2_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSecondItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item3_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item3_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getThirdItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item4_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item4_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getFourItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item5_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item5_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getFiveItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item6_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item6_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSixItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item7_after_slider')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item7_image_after_slider")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSevenItemImageAfterSlider() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Третий блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'video_title')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'video_description')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'video_link')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "video_background_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getVideoBackgroundImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item1_title_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item1_description_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item1_image_after_video")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getFirstItemImageAfterVideo() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item2_title_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item2_description_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item2_image_after_video")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSecondItemImageAfterVideo() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'item3_title_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item3_description_after_video')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "item3_image_after_video")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getThirdItemImageAfterVideo() ?? '',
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
            <?= $form->field($model, 'title_faq')->textArea(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Пятый блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'title_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item1_title_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item1_price_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item2_title_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item2_price_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item3_title_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'item3_price_free')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'five_block_desc')->textArea(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Шестой блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'title_before_airplane')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'description_before_airplane')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, "six_block_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSixBlockImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Седьмой блок</h4>
        </div>
        <div class="panel-body">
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
            <?= $form->field($model, "seven_block_first_item_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSevenBlockFirstItemImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'airplane_item2_title')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'airplane_item2_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'preset' => 'base',
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                ]),
            ]) ?>
            <?= $form->field($model, "seven_block_second_item_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSevenBlockSecondItemImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
            <?= $form->field($model, 'airplane_item3_title')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'airplane_item3_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'preset' => 'base',
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                ]),
            ]) ?>
            <?= $form->field($model, "seven_block_third_item_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getSevenBlockThirdItemImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Восьмой блок</h4>
        </div>
        <div class="panel-body">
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
            <?= $form->field($model, "eight_block_image")->widget(FileInput::classname(), [
                'options' => ['accept' => 'image/*', 'multiple' => false],
                'pluginOptions' => [
                    'initialPreview' => $model->getEightBlockImage() ?? '',
                    'initialPreviewAsData'=>true,
                    'showUpload' => false,
                ]
            ]); ?>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Девятый блок</h4>
        </div>
        <div class="panel-body">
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
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Десятый блок</h4>
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'title_create_account')->textArea(['maxlength' => true]) ?>
            <?= $form->field($model, 'description_create_account')->textArea(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>