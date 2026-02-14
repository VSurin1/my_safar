<?php

use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use yii\helpers\Html;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\modules\ToggleModuleForm */
/* @var $moduleState string */
/* @var $moduleId int */
$moduleState = ModulesState::getState($moduleId);

$defaultSettings = [
    ['key' => 'host', 'value' => '', 'label' => 'Host'],
    ['key' => 'username', 'value' => '', 'label' => 'Username'],
    ['key' => 'password', 'value' => '', 'label' => 'Password'],
    ['key' => 'port', 'value' => '', 'label' => 'Port'],
    ['key' => 'encryption', 'value' => '', 'label' => 'Encryption'],
];

$mergedSettings = [];
$labels = [];

foreach ($defaultSettings as $defaultSetting) {
    $key = $defaultSetting['key'];
    $labels[$key] = $defaultSetting['label'];
    $mergedSettings[$key] = $existingSettings[$key] ?? new ModuleSettings([
        'module_id' => 3,
        'key' => $key,
        'value' => $defaultSetting['value']
    ]);
}
?>

<?php if ($moduleState == 1 && !empty($mergedSettings)) { ?>
    <div class="module-additional-info">
        <h4>Данные которые нужно заполнить для этого модуля</h4>
        <p>Заполните данные своего SMTP сервера, иначе рассылка не будет работать.</p>

        <?php $form = ActiveForm::begin([
            'id' => 'module-settings-form',
            'options' => ['class' => 'form-horizontal'],
            'action' => ['/all-settings/save-module-settings', 'moduleId' => $moduleId, 'moduleState' => $moduleState],
        ]);

        foreach ($mergedSettings as $key => $setting) {
            if ($key !== 'encryption') {
                echo $form->field($setting, 'value')->textInput([
                    'value' => $setting->value,
                    'name' => "ModuleSettings[{$setting->key}]",
                    'id' => "setting-{$setting->key}",
                ])->label($labels[$key]);
            }
        }

        if (isset($mergedSettings['encryption'])) {
            $encryptionSetting = $mergedSettings['encryption'];
            echo $form->field($encryptionSetting, 'value')->radioList([
                'no' => 'No encryption',
                'tls' => 'TLS encryption',
                'ssl' => 'SSL encryption',
            ],
                [
                    'name' => "ModuleSettings[{$encryptionSetting->key}]",
                    'itemOptions' => [
                        'labelOptions' => ['class' => 'radio-inline']
                    ]
                ])->label($labels['encryption']);
        } ?>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']); ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
<?php } ?>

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
    #module-settings-form .form-group {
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
