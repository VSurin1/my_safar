<?php
/**
 * @var $this View
 * @var $model VisaSettings
 */

use backend\models\VisaSettings;
use kartik\form\ActiveForm;
use yii\bootstrap4\Html;
use yii\web\View;

$this->title = 'Ссылки на соц. сети';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $form = ActiveForm::begin(['id' => 'social-settings-form']); ?>

<?= $form->field($model, 'facebook')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'twitter')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'instagram')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'google_plus')->textInput(['maxlength' => true]) ?>

<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>