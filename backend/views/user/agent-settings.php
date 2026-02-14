<?php
/**
 * @var $this View
 * @var $model AgentSettings
 */

use backend\models\AgentSettings;
use kartik\form\ActiveForm;
use yii\bootstrap4\Html;
use yii\web\View;

$this->title = 'Изминение процента по умолчанию для агентов';
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $form = ActiveForm::begin(['id' => 'manager-settings-form']); ?>

<?= $form->field($model, 'default_agent_percentage')->textInput(['type' => 'number', 'maxlength' => true]) ?>

<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>