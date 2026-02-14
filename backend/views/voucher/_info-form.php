<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $voucherInfo \common\models\voucher\VoucherInfo */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="voucher-info-form">

    <ul class="nav nav-tabs">
        <li class="nav-item active">
            <a class="nav-link" data-toggle="pill"
               href="#tour-info" role="tab" aria-controls="tour-info-tab"
               aria-selected="false">Тур</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill"
               href="#transfer-info" role="tab" aria-controls="transfer-info-tab"
               aria-selected="false">Трансфер</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill"
               href="#visa-info" role="tab" aria-controls="visa-info-tab"
               aria-selected="false">Виза</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill"
               href="#hotel-info" role="tab" aria-controls="hotel-info-tab"
               aria-selected="false">Отель</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill"
               href="#avia-info" role="tab" aria-controls="avia-info-tab"
               aria-selected="false">Авиабилеты</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade active in" id="tour-info" role="tabpanel"
             aria-labelledby="tour-info-tab" style="padding: 20px 0 0 0;">
            <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($voucherInfo, 'voucher_first_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'voucher_second_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'voucher_third_title')->textInput(['maxlength' => true]) ?>

                <p style="color: red;"><b>Если вы выбрали в туре перелет самолетом, заполните для ваучера этот заголовок.</b></p>

                <?= $form->field($voucherInfo, 'voucher_four_title')->textInput(['maxlength' => true]) ?>

                <p style="color: red;"><b>Если вы выбрали в туре переезд автобусом, заполните для ваучера этот заголовок.</b></p>

                <?= $form->field($voucherInfo, 'voucher_four_title_bus')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'voucher_five_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'voucher_six_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'voucher_seven_title')->textInput(['maxlength' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="tab-pane fade" id="transfer-info" role="tabpanel"
             aria-labelledby="transfer-info-tab" style="padding: 20px 0 0 0;">
            <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($voucherInfo, 'transfer_first_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'transfer_second_title')->textInput(['maxlength' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="tab-pane fade" id="visa-info" role="tabpanel"
             aria-labelledby="visa-info-tab" style="padding: 20px 0 0 0;">
            <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($voucherInfo, 'visa_first_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'visa_second_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'visa_third_title')->textInput(['maxlength' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="tab-pane fade" id="hotel-info" role="tabpanel"
             aria-labelledby="hotel-info-tab" style="padding: 20px 0 0 0;">
            <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($voucherInfo, 'hotel_first_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'hotel_second_title')->textInput(['maxlength' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="tab-pane fade" id="avia-info" role="tabpanel"
             aria-labelledby="avia-info-tab" style="padding: 20px 0 0 0;">
            <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($voucherInfo, 'avia_first_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_second_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_third_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_four_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_five_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_six_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_seven_title')->textInput(['maxlength' => true]) ?>

                <?= $form->field($voucherInfo, 'avia_ticket_message')->textInput(['maxlength' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>
