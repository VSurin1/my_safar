<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use common\models\Contacts;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\Contacts */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="contacts-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'id' => 'contacts-form',
        'action' => $model->isNewRecord ? Url::to(['/all-settings/contacts-create']) : Url::to(['/all-settings/contacts-update', 'id' => $model->id]),
    ]); ?>

    <?= $form->field($model, 'value')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'link')->textInput(['maxlength' => true]) ?>

    <div class="d-flex">
        <div>
            <?= Html::img($model->backendImageLink, ['style' => 'height: 50px'])?>
        </div>
        <div>
            <?= $form->field($model, 'imageFile')->fileInput() ?>
        </div>
    </div>

    <?= $form->field($model, "type")->widget(Select2::class, [
        'data' => Contacts::getArrayTypesForDropdown(),
        'theme' => Select2::THEME_KRAJEE_BS3,
        'options' => ['placeholder' => ''],
    ])->label('Выберите тип') ?>

    <div class="checkbox">
        <div class="badge"><?= $model->getAttributeLabel('active_icon') ?></div>
        <label class="toggler-wrapper style-1">
            <input
                type="checkbox"
                <?= $model->active_icon ? 'checked' : '' ?>
                name="<?= $model->formName() ?>[active_icon]"
                value="1"
            />

            <div class="toggler-slider">
                <div class="toggler-knob"></div>
            </div>
        </label>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
