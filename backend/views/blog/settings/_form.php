<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogSettings */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="blog-settings-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title_page')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'author')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'desc')->textInput(['maxlength' => true]) ?>

    <div class="row">
        <div class="col-lg-2">
            <?= $form->field($model, 'imageFile')->fileInput() ?>
        </div>
        <div class="col-lg-6">
            <?php if ($model->getAvatar()) { ?>
                <img src="<?= $model->getAvatar() ?>" width="90">
            <?php } ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
