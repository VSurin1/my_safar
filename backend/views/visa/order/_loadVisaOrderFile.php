<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $modelVisaOrderFile common\models\visa\VisaOrderFile */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelVisaOrderFile, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($modelVisaOrderFile, 'desc')->textarea() ?>
            <?= $form->field($modelVisaOrderFile, 'file')->fileInput(['accept' => 'image/*'])->label(false) ?>
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>