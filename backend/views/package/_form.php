<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use common\models\RBAC;

/* @var $this yii\web\View */
/* @var $model common\models\Package */
/* @var $form yii\widgets\ActiveForm */
/* @var $packageCountry common\models\PackageCountry */
?>

<div class="package-form">

    <?php $form = ActiveForm::begin(['id' => 'package-form']); ?>

    <?= $form->field($model, 'name')->textInput() ?>

    <?= $form->field($model, 'price_adult')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price_adult_sale')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price_child')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price_child_sale')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price_baby')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price_baby_sale')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nutrition')->hiddenInput(['value' => $model->nutrition ?? '-----'])->label(false) ?>

    <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
        Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
        <label class="control-label" for="package-flight">Доход агента</label>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>">
                <a class="nav-link <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>" data-toggle="tab" data-key="percent" href="#link-1" role="tab">Процент</a>
            </li>
            <li class="nav-item <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>">
                <a class="nav-link <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>" data-toggle="tab" data-key="fix" href="#link-2" role="tab">Фиксированная стоимость</a>
            </li>
        </ul>
        <div class="tab-content mb-5">
            <div class="tab-pane <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>" id="link-1" role="tabpanel">
                <?= $form->field($model, 'agent_percent_price')->textInput(['maxlength' => true])->label(false) ?>
            </div>
            <div class="tab-pane <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>" id="link-2" role="tabpanel">
                <?= $form->field($model, 'agent_fix_price')->textInput(['maxlength' => true])->label(false) ?>
            </div>
        </div>
    <?php } ?>

<!--    --><?php //= $this->render('_form_country', ['packageCountry' => $packageCountry, 'form' => $form]) ?>

    <?= $form->field($model, 'desc')->widget(CKEditor::class, [
        'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
            'preset' => 'base',
        ]),
    ]) ?>

    <?= $form->field($model, 'ticket_desc')->hiddenInput(['value' => '-'])->label(false) ?>

    <div class="form-group">
        <?= $form->field($model, 'agent_type_price')->hiddenInput()->label(false) ?>
        <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
