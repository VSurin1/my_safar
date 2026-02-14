<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use common\models\avia\AviaTicketOrderFiles;

/* @var $modelAviaTicketOrderFiles AviaTicketOrderFiles */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelAviaTicketOrderFiles, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($modelAviaTicketOrderFiles, 'desc')->textarea() ?>
            <?= $form->field($modelAviaTicketOrderFiles, 'file')->fileInput(['accept' => 'image/*'])->label(false) ?>
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>