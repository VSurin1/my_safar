<?php

use common\models\guide\Guide;
use yii\helpers\Url;
use kartik\file\FileInput;
use kartik\select2\Select2;
use wbraganca\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'leader_group')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, "leader_group_photo")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => true],
                    'pluginOptions' => [
                        'initialPreview' => $model->getLeaderGroupPhoto() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                        'allowedFileExtensions' =>  ['jpg', 'png','jpeg'],
                    ]
                ]); ?>

                <?= $form->field($model, 'galleryFiles[]')->widget(\kartik\file\FileInput::class, [
                    'options' => ['accept' => 'image/*', 'multiple' => true],
                    'pluginOptions' => [
                        'initialPreview' => $model->getGalleryUrls(),
                        'initialPreviewAsData' => true,
                        'overwriteInitial' => false,
                        'showUpload' => false,
                        'showRemove' => false,
                        'allowedFileExtensions' => ['jpg', 'jpeg', 'png'],
                        'initialPreviewConfig' => array_map(function ($file) use ($model) {
                            return [
                                'caption' => $file,
                                'url' => Url::to(['guide/delete-gallery-image', 'id' => $model->id, 'file' => basename($file)]),
                                'key' => basename($file),
                            ];
                        }, $model->getGalleryUrls()),
                    ]
                ]); ?>

                <?= $form->field($model, 'leader_group_rating')->textInput(['type' => 'text', 'maxlength' => true]) ?>

                <?= $form->field($model, 'leader_group_work_experience')->textInput(['type' => 'number', 'maxlength' => true]) ?>

                <?= $form->field($model, 'number_of_trips')->textInput(['type' => 'number', 'maxlength' => true]) ?>

<!--                --><?php //= $form->field($model, 'manager_phone')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'guide_phone')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'languages')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'position')->textInput(['maxlength' => true]) ?>

                <?= $form->field($model, 'social_telegram_link', [
                    'addon' => [
                        'prepend' => ['content' => 'https://t.me/@']
                    ],
                ])->textInput(['maxlength' => true, 'placeholder' => 'Добавьте свой username']) ?>

                <?= $form->field($model, 'whatsapp', [
                    'addon' => [
                        'prepend' => ['content' => 'https://wa.me/']
                    ],
                ])->textInput(['maxlength' => true, 'placeholder' => 'Добавьте свой номер']) ?>

                <?= $form->field($model, 'status')->widget(Select2::class, [
                    'data' => Guide::getStatuses(),
                    'theme' => Select2::THEME_DEFAULT,
                    'hideSearch' => true
                    ]) ?>

                <?= $form->field($model, 'verified')->widget(Select2::class, [
                    'data' => Guide::getVerified(),
                    'theme' => Select2::THEME_DEFAULT,
                    'hideSearch' => true,
                ]) ?>

                <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
            </div>
        </div>
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'leader_group_desc')->textInput()->widget(CKEditor::class, [
                    'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                        'preset' => 'full',
                        'toolbar' => [
                            ['Italic', 'Bold', 'Underline'],
                        ],
                    ]),
                ]) ?>

                <?php DynamicFormWidget::begin([
                    'widgetContainer' => 'form_wrapper_voucher_info',
                    'widgetBody' => '.guide-item-body',
                    'widgetItem' => '.guide-item',
                    'min' => 0,
                    'insertButton' => '.add-guide-item',
                    'deleteButton' => '.remove-guide-item',
                    'model' => $modelGuideItems[0],
                    'formId' => 'guide-form',
                    'formFields' => [
                        'title',
                    ],
                ]); ?>


                <div class="panel-heading hidden">
                    Преимущества
                    <div class="pull-right">
                        <div class="btn btn-xs btn-success add-guide-item">+</div>
                    </div>
                </div>
                <div class="panel-body guide-item-body hidden">
                <?php foreach ($modelGuideItems as $i => $item): ?>
                    <div class="col-lg-6 guide-item">
                        <?= $form->field($item, "[{$i}]title")->textInput(['maxlength' => true])->label('Значение') ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]guide_id")->hiddenInput(['class' => 'guide_items_info_guide_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-guide-item']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>


                <?php DynamicFormWidget::end() ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading"> Социальные сети</div>
            <div class="panel-body">
                <?= $form->field($model, 'social_facebook_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_instagram_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_x_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_linkedin_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_dribbble_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_website_link')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
    </div>
</div>

<style>
    .s2-togall-button.s2-togall-select,
    .s2-togall-button.s2-togall-unselect,
    #select2-tourcorecityfrom-city_id-results li:first-child,
    #select2-tourcorecityto-city_id-results li:first-child {
        display: none;
    }
</style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        function updateStatusFieldAvailability() {
            var verifiedValue = $("#<?= \yii\helpers\Html::getInputId($model, 'verified') ?>").val();
            var statusField = $("#<?= \yii\helpers\Html::getInputId($model, 'status') ?>");
            statusField.prop("disabled", verifiedValue !== "1");
        }

        // Перевірка доступності поля статусу при завантаженні сторінки
        updateStatusFieldAvailability();

        // Перевірка доступності поля статусу при зміні поля верифікації
        $("#<?= \yii\helpers\Html::getInputId($model, 'verified') ?>").on("change", function () {
            updateStatusFieldAvailability();
        });
    });
</script>

<?php
$js = <<<JS
    // fix bug
    $('body').on('depdrop:change', '.remove-disabled', function() {
        $(this).removeAttr('disabled');
    });

    $(".form_wrapper_voucher_info").on("afterInsert", function(e, item) {        
        $(this).find(".guide_items_info_guide_id").val("$model->id");       
    });
JS;

$this->registerJs($js);


$js = <<<JS
    // fix bug
    $('body').on('depdrop:change', '.remove-disabled', function() {
        $(this).removeAttr('disabled');
    });

    $(".form_wrapper_voucher_info").on("afterInsert", function(e, item) {        
        $(this).find(".guide_items_info_guide_id").val("$model->id");       
    });
JS;

$this->registerJs($js);

