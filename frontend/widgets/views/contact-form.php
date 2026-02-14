<?php
/* @var $this View */
/* @var $model ContactForm */

use frontend\helpers\ActiveField;
use frontend\models\form\ContactForm;
use kartik\form\ActiveForm;
use yii\web\View;
?>
<?php $form = ActiveForm::begin(['options' => ['class' => 'contact-form']]); ?>
<div class="row">
    <div class="col-lg-5">
        <h3 class="contact-form__title">
            Свяжитесь с нами
        </h3>
        <?= $form->field($model, 'email') ?>
        <?= $form->field($model, 'name') ?>
        <?= $form->field($model, 'phone') ?>
    </div>
    <div class="col-lg-7">
        <?= $form->field($model, 'type')->radioList(ContactForm::getTypes(), [
            'class' => 'row',
            'item' => ActiveField::getFormatterForRadioList(['class' => 'col-lg-4']),
            'inline' => true,
        ])->label(false); ?>
        <?= $form->field($model, 'message')->textarea() ?>
        <button type="submit">Отправить</button>
    </div>
</div>
<?php ActiveForm::end(); ?>
