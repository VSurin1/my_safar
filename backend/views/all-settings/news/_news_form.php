<?php

use kartik\file\FileInput;
use mihaildev\elfinder\ElFinder;
use mihaildev\ckeditor\CKEditor;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\helpers\Url;


/* @var $this yii\web\View */
/* @var $model common\models\News */
/* @var $form yii\widgets\ActiveForm */

?>

<?php $form = ActiveForm::begin([
    'id' => 'news-form',
    'action' => $model->isNewRecord ? Url::to(['/all-settings/news-create', 'type' => 1]) : Url::to(['/all-settings/news-update', 'id' => $model->id]),
]); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>

                <?= $form->field($model, 'small_desc')->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'base',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>


                <?= $form->field($model, "image")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getImage() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>

                <?php if(isset($type)) {
                    echo $form->field($model, 'type')->hiddenInput(['value' => $type])->label(false);
                } ?>

                <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
            </div>

            <div class="form-group">
                <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Сохранить'), ['class' => 'btn btn-success ml-3']) ?>
            </div>
        </div>

    </div>
    <?php ActiveForm::end(); ?>

