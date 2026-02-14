<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use common\models\visa\VisaViewInfo;
use common\models\visa\VisaViewInfoPopup;
use common\models\RBAC;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaView */
/* @var $modelVisaViewCountry common\models\visa\VisaViewCountry */
/* @var $form yii\widgets\ActiveForm */
/* @var $visaViewInfoAdvantages VisaViewInfo[] */
/* @var $visaViewInfoExtra VisaViewInfo[] */
/* @var $visaViewInfoPopup VisaViewInfoPopup[] */
?>

<div class="visa-view-form">
    <?php $form = ActiveForm::begin(['id' => 'visa-view-form']); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($modelVisaViewCountry, 'visa_country_id[]')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $model->allCountries,
        'options' => [
            'placeholder' => 'Выберите страны...',
            'value' => $model->selectedCountries,
        ],
        'pluginOptions' => [
            'allowClear' => true,
            'multiple' => true
        ],
    ]); ?>

    <?= $form->field($model, 'price')->textInput(['type' => 'number', 'maxlength' => true]) ?>

    <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
        <label class="control-label">Доход агента</label>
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

    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item active">
                    <a class="nav-link active" data-toggle="tab" href="#link-3" role="tab">Информация по визе</a>
                </li>
<!--                <li class="nav-item ">-->
<!--                    <a class="nav-link " data-toggle="tab" href="#link-4" role="tab">Дополнительно</a>-->
<!--                </li>-->
<!--                <li class="nav-item ">-->
<!--                    <a class="nav-link " data-toggle="tab" href="#link-5" role="tab">Информация по визе</a>-->
<!--                </li>-->
            </ul>
            <div class="panel panel-default">
                <div class="tab-content mt-3 mb-5">
                    <div class="tab-pane fade  active in" id="link-3" role="tabpanel">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 p-3">
                                    <?= $this->render('_form-advantages', compact('form', 'model', 'visaViewInfoAdvantages')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
<!--                    <div class="tab-pane fade in" id="link-4" role="tabpanel">-->
<!--                        <div class="container-fluid">-->
<!--                            <div class="row">-->
<!--                                <div class="col-12 p-3">-->
<!--                                    --><?php //= $this->render('_form-extra', compact('form', 'model', 'visaViewInfoExtra')) ?>
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="tab-pane fade in" id="link-5" role="tabpanel">-->
<!--                        <div class="container-fluid">-->
<!--                            <div class="row">-->
<!--                                <div class="col-12 p-3">-->
<!--                                    --><?php //= $this->render('_form-popup', compact('form', 'model', 'visaViewInfoPopup')) ?>
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <?= $form->field($model, 'agent_type_price')->hiddenInput()->label(false) ?>
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
