<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $modelOrderFile common\models\OrderFile */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelOrderFile, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($modelOrderFile, 'desc')->textarea() ?>
            <?= $form->field($modelOrderFile, 'file')->fileInput(['accept' => 'image/*'])->label(false) ?>
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>