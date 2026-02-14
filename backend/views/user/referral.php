<?php

use pheme\settings\models\BaseSetting;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model BaseSetting */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Бонусы';
?>

<div class="user-form">
    <div class="container-fluid">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-lg-3">
                <?= $form->field($model, 'value')->textInput(['type' => 'number', 'maxlength' => true])->label('Сумма бонуса за привлечение клиента') ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                </div>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
