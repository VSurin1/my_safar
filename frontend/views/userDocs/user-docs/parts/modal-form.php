<?php

use common\models\user\UserDocs;
use kartik\form\ActiveForm;
use frontend\helpers\ActiveField;
use frontend\assets\UserDocs\UserDocumentAsset;

/* @var $type int */
/* @var $typeForm string */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelUserDocs UserDocs */

//UserDocumentAsset::register($this);

$modelUserDocs->type = $type;

$action = 'create/';
if ($typeForm == 'update') {
    $action = 'update/?id=' . $modelUserDocs->id;
}
?>

<div class="modal fade" id="modal-form-<?= $typeForm . $type ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Добавить документ</h4>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <?php $form = ActiveForm::begin([
                    'action' => $action, 
                    'options' => ['enctype' => 'multipart/form-data'],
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
                                <label class="form-label">Название документа</label>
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
                                <label class="form-label">Описание документа</label>
                                <div class="input-group">
                                  <?= $form->field($modelUserDocs, 'file_desc', [
                                        'addon' => ['prepend' => ['content'=>'<i
                                        class="icofont icofont-pencil-alt-5"></i>']]
                                    ])->textInput(['options' => ['class' => 'form-control']])->label(false) ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Загрузка документа</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <?= $form->field($modelUserDocs, 'userFile')->fileInput(['accept' => 'image/*'])->label(false) ?>

                                    <label class="custom-file-label" for="exampleInputFile"></label>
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
                    <?= $form->field($modelUserDocs, 'order_id')->hiddenInput()->label(false) ?>
                    <?= $form->field($modelUserDocs, 'order_type')->hiddenInput()->label(false) ?>

                    <button type="submit" class="btn btn-success"
                            style="margin-left: auto;display: block;margin-top: -12px;margin-bottom: 15px;">Добавить</button>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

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

</style>