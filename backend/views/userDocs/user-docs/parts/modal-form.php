<?php

use common\models\user\UserDocs;
use yii\widgets\ActiveForm;

/* @var $type int */
/* @var $typeForm string */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelUserDocs UserDocs */

$modelUserDocs->type = $type;

$action = 'user-docs/create';
if ($typeForm == 'update') {
    $action = 'user-docs/update/?id=' . $modelUserDocs->id;
}
?>

<div class="modal fade" id="modal-form-<?= $typeForm . $type ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Добавление документа</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <?php $form = ActiveForm::begin(['action' => $action, 'options' => ['enctype' => 'multipart/form-data']]); ?>
                    <div class="card-body" style="margin-left: auto;display: block;margin-top: -12px;">
                        <div class="form-group">
                            <?= $form->field($modelUserDocs, 'file_name')->textInput() ?>
                        </div>
                        <div class="form-group">
                            <?= $form->field($modelUserDocs, 'file_desc')->textInput() ?>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Загрузка документа</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <?= $form->field($modelUserDocs, 'userFile', ['options' => ['class' => 'custom-file-input']])->fileInput(['accept' => 'image/*'])->label(false) ?>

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

                    <button type="submit" class="btn btn-success"
                            style="margin-left: auto;display: block;margin-top: -12px;margin-bottom: 15px;">Добавить документ</button>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>