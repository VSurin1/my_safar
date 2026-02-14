<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $voucherLogo \common\models\voucher\VoucherLogo */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="voucher-logo-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($voucherLogo, 'phone')->textInput(['maxlength' => true, 'placeholder' => 'Телефон']) ?>
        </div>
        <div class="col-lg-12">
            <?= $form->field($voucherLogo, 'logoFile')->fileInput() ?>
        </div>
        <div class="col-lg-6" style="margin-bottom: 10px;">
            <?php if ($voucherLogo->logo) { ?>
                <img src="<?= $voucherLogo->getVoucherLogo() ?>" style="height: 50px">
            <?php } ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
