<?php

use partners\frontend\models\AgentPaymentSettings;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var AgentPaymentSettings $model */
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
                <?php $form = ActiveForm::begin(['id' => 'agent-payment-form']); ?>
                    <div class="card">
                        <div class="card-body" style="padding: 25px 25px;">
                            <div class="row mb-3">
                                <div class="col-sm-3" style="margin-bottom: 14px;">
                                    <h6 class="mb-0">Оплата моим агентам</h6>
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
    #agentpaymentsettings-type {
        display: none;
    }
    .field-value {
        width: 200px;
        margin-left: 10px;
    }
    .field-value .help-block {
        position: absolute;
        right: 45px;
    }
</style>
