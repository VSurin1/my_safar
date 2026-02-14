<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\HeaderContent */

$this->title = 'Footer контент';
?>
<div class="footer-content-index">

    <div class="footer-content-form">

        <?php $form = ActiveForm::begin([
            'id' => 'pages-content',
            'action' => ['/all-settings/footer-content']
        ]); ?>

        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, "footer_logo")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFooterLogo() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
                <?= $form->field($model, 'footer_phone_number')->textInput() ?>
                <?= $form->field($model, 'footer_email')->textInput() ?>
                <?= $form->field($model, 'footer_whatsapp_number')->textInput() ?>
                <?= $form->field($model, 'footer_facebook')->textInput() ?>
                <?= $form->field($model, 'footer_instagram')->textInput() ?>
                <?= $form->field($model, 'footer_whatsapp')->textInput() ?>
                <?= $form->field($model, 'footer_telegram')->textInput() ?>
                <?= $form->field($model, 'footer_youtube')->textInput() ?>

            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>