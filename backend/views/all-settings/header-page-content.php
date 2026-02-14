<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model common\models\HeaderContent */

$this->title = 'Header контент';
?>
<div class="header-content-index">

    <div class="header-content-form">

        <?php $form = ActiveForm::begin([
            'id' => 'pages-content',
            'action' => ['/all-settings/header-content']
        ]); ?>

        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, "header_logo")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getHeaderLogo() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>

                <?= $form->field($model, "mobile_header_logo")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getMobileHeaderLogo() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>