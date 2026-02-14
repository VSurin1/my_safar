<?php

use kartik\form\ActiveForm;
use common\models\user\UserDocs;

/* @var $orderId int */
/* @var $orderType string */

/* @var $modelUserDocs UserDocs */

?>

<div class="modal d-flex" id="modal-form-<?= $orderType . '-' . $orderId ?>">
    <div class="modal-dialog modal-lg"  style="width: 600px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?= Yii::t('app', 'Добавить документ') ?></h4>
                <button type="button" class="btn-close btn-close-modal-documents-form" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data', 'id' => 'user-docs__form'],
                    'fieldConfig' => [
                        'errorOptions' => [
                            'tag' => 'span',
                            'class' => 'form-control-error-text',
                        ]
                    ],
                ]); ?>
                <div class="card-body" style="margin-left: auto;display: block;margin-top: -12px;">
                    <div class="form-group">
                        <div class="mb-3 m-form__group">
                            <label class="form-label"><?= Yii::t('app', 'Название документа') ?></label>
                            <div class="input-group">
                                <?= $form->field($modelUserDocs, 'file_name', [
                                    'addon' => ['prepend' => ['content'=>'<i
                                        class="icofont icofont-pencil-alt-5"></i>']]
                                ])->textInput(['options' => ['class' => 'form-control']])->label(false) ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="mb-3 m-form__group">
                            <label class="form-label"><?= Yii::t('app', 'Описание документа') ?></label>
                            <div class="input-group">
                                <?= $form->field($modelUserDocs, 'file_desc', [
                                    'addon' => ['prepend' => ['content'=>'<i
                                        class="icofont icofont-pencil-alt-5"></i>']]
                                ])->textInput(['options' => ['class' => 'form-control']])->label(false) ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputFile"><?= Yii::t('app', 'Загрузка документа') ?></label>
                        <div class="input-group">
                            <div class="custom-file">
                                <?= $form->field($modelUserDocs, 'userFile')->fileInput(['accept' => 'image/*'])->label(false) ?>

                                <label class="custom-file-label" for="userdocs-userfile"></label>
                            </div>
                            <div class="input-group-append">
                            </div>
                        </div>
                    </div>
                </div>

                <?= $form->field($modelUserDocs, 'user_id')->hiddenInput()->label(false) ?>
                <?= $form->field($modelUserDocs, 'user_created_id')->hiddenInput()->label(false) ?>
                <?= $form->field($modelUserDocs, 'type')->hiddenInput()->label(false) ?>
                <?= $form->field($modelUserDocs, 'file')->hiddenInput()->label(false) ?>
                <?= $form->field($modelUserDocs, 'order_id')->hiddenInput(['value' => $orderId])->label(false) ?>
                <?= $form->field($modelUserDocs, 'order_type')->hiddenInput(['value' => $orderType])->label(false) ?>

                <button type="submit" class="btn btn-success"
                        style="margin-left: auto;display: block;margin-top: -12px;margin-bottom: 15px;"><?= Yii::t('app', 'Добавить') ?></button>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('userdocs-userfile').addEventListener('change', function(event) {
        var fileName = event.target.files[0].name;
        var label = document.querySelector('label[for="userdocs-userfile"]');
        label.textContent = fileName;
    });
</script>

<style>

    .field-userdocs-file_name, .field-userdocs-file_desc {
        width:100%;
    }

    .field-userdocs-userfile input[type='file'] {
        position: absolute;
        top: 20%;
        z-index: 2;
    }

    .field-userdocs-userfile .form-control-error-text {
        padding: 72px 0 0 0;
    }
    .custom-file-label {
        z-index: 3;
    }

    .custom-file-label::after {
        cursor: pointer;
    }
</style>
