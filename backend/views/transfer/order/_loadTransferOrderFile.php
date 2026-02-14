<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $modelTransferOrderFile common\models\transfer\TransferOrderFile */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelTransferOrderFile, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($modelTransferOrderFile, 'desc')->textarea() ?>
            <?= $form->field($modelTransferOrderFile, 'file')->fileInput(['accept' => 'image/*'])->label(false) ?>
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>