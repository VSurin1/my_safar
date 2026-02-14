<?php

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogArticleContent */
/* @var $form yii\widgets\ActiveForm */
/* @var $name string */
/* @var $label string */
?>

<div class="row d-flex align-center">
    <div class="col-lg-2">
        <?= $form->field($model, 'imageFile')->fileInput(['name' => $name.'[imageFile]', 'id' => $name.'[imageFile]'])->label($label) ?>
    </div>
    <div class="col-lg-1">
        <?php if ($model->getImageLink()) { ?>
            <img src="<?= $model->getImageLink() ?>" width="90">
        <?php } ?>
    </div>
    <div class="col-lg-offset-8 col-lg-1 checkbox-field">
        <?= $form->field($model, 'enabled')->checkbox(['name' => $name.'[enabled]',  'id' => $name.'[enabled]']) ?>
    </div>
</div>

<style>
    .d-flex {
        display: flex;
    }
    .align-center {
        align-items: center;
    }
    .checkbox-field .form-group{
        margin-bottom: 0;
        padding-top: 23px;
    }
</style>