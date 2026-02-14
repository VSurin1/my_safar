<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\AgentPageContent */

$this->title = 'Страница агентам';
?>
<div class="agent-page-content-index">

    <div class="agent-page-content-form">

        <?php $form = ActiveForm::begin([
            'id' => 'pages-content',
            'action' => ['/all-settings/agent-page-content']
        ]); ?>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Первый блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'first_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_first_tab_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_first_tab_text')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'first_block_second_tab_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_second_tab_text')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'first_block_third_tab_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_third_tab_text')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'first_block_first_mark_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_second_mark_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_third_mark_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_four_mark_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_text_button')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_title_near_microphone')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_text_near_microphone')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'first_block_link_near_microphone')->textInput() ?>
                <?= $form->field($model, "first_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFirstBlockMainImage() ?? '',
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
                <?= $form->field($model, 'second_block_main_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "second_block_first_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSecondBlockFirstCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'second_block_first_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_first_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "second_block_second_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSecondBlockSecondCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'second_block_second_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_second_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "second_block_third_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSecondBlockThirdCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'second_block_third_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'second_block_third_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Третий блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'third_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_main_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'third_block_first_mark_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_first_mark_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'third_block_second_mark_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_second_mark_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'third_block_third_mark_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_third_mark_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, 'third_block_button_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_title_image')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'third_block_desc_image')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "third_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getThirdBlockMainImage() ?? '',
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
                <?= $form->field($model, 'four_block_main_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "four_block_video_background_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFourBlockVideoBackgroundImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'four_block_video_link')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_first_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_first_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_second_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_second_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_third_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_third_card_desc')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_four_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'four_block_four_card_desc')->textArea(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Пятый блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'five_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'five_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'five_block_button_text')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, "five_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFiveBlockMainImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Шестой блок</h4>
            </div>
            <div class="panel-body">
                <?= $form->field($model, 'six_block_text_after_stars')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_main_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "six_block_first_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSixBlockFirstCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'six_block_first_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_first_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "six_block_second_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSixBlockSecondCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'six_block_second_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_second_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "six_block_third_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSixBlockThirdCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'six_block_third_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_third_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "six_block_four_card_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSixBlockFourCardImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'six_block_four_card_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'six_block_four_card_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
                <?= $form->field($model, "six_block_image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getSixBlockMainImage() ?? '',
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
                <?= $form->field($model, 'seven_block_title_with_arrow')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'seven_block_main_title')->textArea(['maxlength' => true]) ?>
                <?= $form->field($model, 'seven_block_main_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>