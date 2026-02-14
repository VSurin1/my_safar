<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $modelHotelOrderFile common\models\hotel\HotelOrderFile */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelHotelOrderFile, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($modelHotelOrderFile, 'desc')->textarea() ?>
            <?= $form->field($modelHotelOrderFile, 'file')->fileInput(['accept' => 'image/*'])->label(false) ?>
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>