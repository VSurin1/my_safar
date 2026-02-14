<?php

use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use common\models\modules\ModuleCurrencies;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\modules\ToggleModuleForm */
/* @var $moduleState string */
/* @var $moduleId int */
$moduleState = ModulesState::getState($moduleId);

$currencies = [
    'USD' => 'USD',
    'RUB' => 'RUB',
    'KGS' => 'KGS',
    'KZT' => 'KZT',
    'UZS' => 'UZS',
];

$modelModuleCurrencies = ModuleCurrencies::find()->indexBy('currency')->all();
$defaultCheckedCurrency = 'USD';
?>

<div class="module-body">
    <ul class="nav nav-pills nav-module-content" role="tablist">
        <li class="nav-item active in">
            <a class="nav-link" data-toggle="pill"
               href="#main-information" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill"
               href="#tab-currencies" role="tab">Валюты</a>
        </li>
    </ul>

    <div class="tab-content box-content">
        <div class="tab-pane fade active in" id="main-information" role="tabpanel">
            <div class="module-additional-info nav-module-content">
                <h4>Модуль валют включен</h4>
                <p>Редактирование осуществляется через административную панель</p> <br>

                <div class="nav">
                    <div class="nav-item active">
                        <a class="nav-link" href="/exchange-rate">Редактировать</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="tab-currencies" role="tabpanel">
            <div class="module-currencies">
                <h4>Выберите валюты, которые будут доступны на сайте.</h4>

                <?php $form = ActiveForm::begin([
                    'id' => 'module-currencies-form',
                    'options' => ['class' => 'form-horizontal'],
                    'action' => '/all-settings/save-module-currencies',
                ]);

                foreach ($currencies as $currency => $label) {
                    $currencyModel = isset($modelModuleCurrencies[$currency]) ? $modelModuleCurrencies[$currency] : new ModuleCurrencies(['currency' => $currency]);

                    if ($currency == $defaultCheckedCurrency) {
                        $currencyModel->enable = 1;
                    }

                    echo $form->field($currencyModel, "[$currency]enable")->checkbox([
                        'label' => $label,
                        'value' => 1,
                        'uncheck' => 0,
                        'disabled' => $currency == $defaultCheckedCurrency,
                    ])->label(false);

                    if ($currency == $defaultCheckedCurrency) {
                        echo Html::hiddenInput("ModuleCurrencies[$currency][enable]", 1);
                    }
                } ?>

                <div class="form-group">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success', 'id' => 'currency-settings-submit']); ?>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
//$form = ActiveForm::begin([
//    'id' => 'toggle-form-' . $moduleId,
//    'action' => ['/all-settings/toggle-module', 'moduleId' => $moduleId],
//    'options' => [
//        'class' => 'ajax-toggle-form',
//    ]
//]);
//?>
<!--<div class="alert alert-success alert-dismissible"-->
<!--     style="color:#000;background: transparent;padding-right: 20px;">-->
<!--    --><?php //if ($moduleState == 0): ?>
<!--        <h5 style=" color: #000; "><i class="icon fas fa-check"></i> Модуль выключен</h5>-->
<!--        Вы можете активировать его в любое время-->
<!--    --><?php //elseif ($moduleState == 1): ?>
<!--        <h5 style=" color: #000; "><i class="icon fas fa-check"></i> Модуль включен</h5>-->
<!--    --><?php //endif; ?>
<!---->
<!--    <div class="btn-group btn-group-toggle" data-toggle="buttons"-->
<!--         style=" position: relative; margin-left: auto; display: block; text-align: right; ">-->
<!--        --><?php
//        echo $form->field($model, 'options')->radioList([
//            '0' => 'Выключено',
//            '1' => 'Включено',
//        ], [
//            'item' => function ($index, $label, $name, $checked, $value) use ($moduleState) {
//                $activeClass = ($moduleState == $value) ? 'active' : '';
//                return "<label class='btn bg-olive $activeClass'>" . Html::radio($name, $checked, [
//                        'value' => $value,
//                        'class' => 'toggle-module-radio-btn',
//                    ]) . $label . "</label>";
//            }
//        ])->label(false);
//
//        ?>
<!--    </div>-->
<!--</div>-->
<?php //ActiveForm::end(); ?>

<style>
    .btn input[type="radio"] {
        position: absolute;
        clip: rect(0, 0, 0, 0);
        pointer-events: none;
    }
    #module-settings-form .form-group,
    #module-currencies-form .form-group {
        margin-left: 0;
        margin-right: 0;
    }
</style>

<?php
$this->registerJs(<<<JS
    $('#module-settings-form').on('beforeSubmit', function(e) {
        e.preventDefault();
        var form = $(this);
    
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(data) {
                if (data.success) {
                    showFlashMessage('success', data.message);
                } else {
                    showFlashMessage('danger', data.message);
                }
            },
            error: function() {
                alert('An error occurred');
            }
        });
        return false;
    });

    $('#module-currencies-form').on('beforeSubmit', function(e) {
        e.preventDefault();
        var form = $(this);
    
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(data) {
                if (data.success) {
                    showFlashMessage('success', data.message);
                } else {
                    showFlashMessage('danger', data.message);
                }
            },
            error: function() {
                alert('An error occurred');
            }
        });
        return false;
    });

    function showFlashMessage(type, message) {
        var flashMessage = $('<div class="alert alert-' + type + '" role="alert">' + message + '</div>');
        $('#flash-message').html(flashMessage).fadeIn('slow');

        setTimeout(function () {
            flashMessage.fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }
JS
);
?>
