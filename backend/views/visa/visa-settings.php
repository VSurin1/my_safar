<?php
/**
 * @var $this View
 * @var $model VisaSettings
 */

use backend\models\VisaSettings;
use kartik\form\ActiveForm;
use yii\bootstrap4\Html;
use yii\web\View;
$this->title = 'Изминение цены визы';
$this->params['breadcrumbs'][] = ['label' => 'Визы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $form = ActiveForm::begin(['id' => 'visa-settings-form']); ?>

<?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>

<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>