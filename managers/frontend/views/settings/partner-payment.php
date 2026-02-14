<?php

use \managers\frontend\models\PartnerPaymentSettings;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\UserMeta;
use common\widgets\RepeatTextField;

/* @var PartnerPaymentSettings $model */
/* @var PartnerPaymentSettings $partnerWidgetPaymentSettings */
/* @var $modelsUserMeta UserMeta[] */
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Настройки</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container">
    <div class="main-body">
        <div class="row">
            <div class="col-lg-12">
                <?php $form = ActiveForm::begin(['id' => 'partner-payment-form']); ?>
                    <div class="card">
                        <div class="card-body" style="padding: 25px 25px;">
                            <div class="row mb-3 d-none">
                                <div class="col-sm-3" style="margin-bottom: 14px;">
                                    <h6 class="mb-0">Оплата моим партнерам</h6>
                                </div>
                                <div class="col-sm-9" style="margin-bottom: 14px;">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" class="btn btn-light btn-fix-price <?= $model->type == $model::TYPE_FIX ? 'btn-active' : '' ?>" style="width: 180px;">Фиксированная</button>
                                        <button type="button" class="btn btn-light btn-percent-price <?= $model->type == $model::TYPE_PERCENT ? 'btn-active' : '' ?>" style="width: 180px; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">Процент</button>

                                        <?= $form->field($model, 'value', [
                                            'labelOptions' => ['class' => 'form-label'],
                                            'options' => ['class' => 'field-value'],
                                        ])->textInput([
                                            'autofocus' => true,
                                        ])->label(false) ?>
                                    </div>
                                    <?= $form->field($model, 'type', ['options' => ['class' => 'my-class']])->radioList([
                                        $model::TYPE_FIX => 'Фиксированная',
                                        $model::TYPE_PERCENT => 'Процент',
                                    ], [
                                        'item' => function ($index, $label, $name, $checked, $value) {
                                            return '
                                                <label class="btn btn-default' . ($checked ? ' active' : '') . '">' .
                                                    Html::radio($name, $checked, ['value' => $value, 'class' => 'field-radio-' . $value ]) .
                                                '</label>
                                            ';
                                        },
                                        'class' => 'btn-group',
                                        'data-toggle' => 'buttons',
                                        'template' => "{input}\n{error}",
                                    ])->label(false) ?>
                                </div>
                            </div>

                            <?php if (Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isTopManager()) { ?>
                                <div class="row mb-3">
                                    <div class="col-sm-3" style="margin-bottom: 14px;">
                                        <h6 class="mb-0">Сумма комиссии для партнера при оплате через виджет</h6>
                                    </div>
                                    <div class="col-sm-9" style="margin-bottom: 14px;">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <?= $form->field($partnerWidgetPaymentSettings, 'value', [
                                                'labelOptions' => ['class' => 'form-label'],
                                            ])->textInput([
                                                'autofocus' => true,
                                                'name' => 'PartnerWidgetPaymentSettings[value]',
                                            ])->label(false) ?>

                                            <?= $form->field($partnerWidgetPaymentSettings, 'type', [
                                                'labelOptions' => ['class' => 'form-label'],
                                            ])->textInput([
                                                'autofocus' => true,
                                                'value' => $partnerWidgetPaymentSettings::TYPE_WIDGET,
                                                'name' => 'PartnerWidgetPaymentSettings[type]',
                                            ])->label(false) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Условия сотрудничества</h6>
                                </div>
                                <div class="col-sm-9">
                                    <?= RepeatTextField::widget([
                                            'form' => $form,
                                            'models' => $modelsUserMeta,
                                            'labelField' => 'meta_value',
                                            'fieldsHidden' => ['meta_value', 'id'],
                                    ]) ?>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 40px;">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-9">
                                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-light px-4']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$js = "
    $('.btn-fix-price').on('click', function() {        
        $('.field-radio-".$model::TYPE_FIX."').click();
        $('.btn-fix-price, .btn-percent-price').removeClass('btn-active');
        $(this).addClass('btn-active');
    });    
    $('.btn-percent-price').on('click', function() {
        $('.field-radio-".$model::TYPE_PERCENT."').click();
        $('.btn-fix-price, .btn-percent-price').removeClass('btn-active');
        $(this).addClass('btn-active');
    });
";
$this->registerJs($js);
?>


<style>
    .btn-active {
        color: #000;
        background-color: #f9fafb;
        border-color: #f9fafb;
    }
    #partnerpaymentsettings-type {
        display: none;
    }
    .field-value {
        width: 200px;
        margin-left: 10px;
    }
    .field-value .help-block {
        position: absolute;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>
