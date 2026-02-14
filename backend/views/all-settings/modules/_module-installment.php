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
    ['key' => 'installment_fix_price', 'value' => '', 'label' => 'Фиксированная сумма в USD, которая будет добавляться к рассрочке.'],
    ['key' => 'first_financing_period', 'value' => '', 'label' => 'Первый срок финансирования(сколько месяцев).'],
    ['key' => 'first_percentage', 'value' => '', 'label' => 'Наценка первого срока финансирования(в процентах).'],
    ['key' => 'second_financing_period', 'value' => '', 'label' => 'Второй срок финансирования(сколько месяцев).'],
    ['key' => 'second_percentage', 'value' => '', 'label' => 'Наценка второго срока финансирования(в процентах).'],
    ['key' => 'third_financing_period', 'value' => '', 'label' => 'Третий срок финансирования(сколько месяцев).'],
    ['key' => 'third_percentage', 'value' => '', 'label' => 'Наценка третьего срока финансирования(в процентах).'],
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

<?php if ($moduleState == 1): ?>
    <div class="module-body">
        <ul class="nav nav-pills nav-module-content" role="tablist">
            <li class="nav-item active">
                <a class="nav-link" data-toggle="pill"
                   href="#main-information" role="tab"
                   aria-selected="false">Основная информация</a>
            </li>
            <?php if (!empty($mergedSettings)) { ?>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill"
                       href="#edit-information" role="tab"
                       aria-selected="true">Данные для редактирования</a>
                </li>
            <?php } ?>
        </ul>

        <div class="tab-content box-content">
            <div class="tab-pane fade active in" id="main-information" role="tabpanel">
                <div id="module-info-<?= $moduleId ?>" class="module-info">
                    <div class="module-additional-info">
                        <h4>Модуль рассрочки включен и готов к редактированию</h4>
                        <p>Чтобы начать редактирование, перейдите по нужной вам ссылке ниже.</p>
                        <a href="/installment/index" class="btn btn-success module-info-button">Заказы</a>
                        <a href="/installment/settings" class="btn btn-success module-info-button">Настройки</a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="edit-information" role="tabpanel">
                <?php if (!empty($mergedSettings)) { ?>
                    <div class="module-additional-info">
                        <h4>Данные которые нужно заполнить для этого модуля</h4>
                        <p>Все поля обязательные к заполнению, иначе рассрочка не будет работать.</p>
                        <p style="color: red;"><b>Шаг для сроков финансирования равен 3. Учитывайте это или форма рассчета рассрочки не будет работать.</b></p>

                        <?php $form = ActiveForm::begin([
                            'id' => 'module-settings-form',
                            'options' => ['class' => 'form-horizontal'],
                            'action' => ['/all-settings/save-module-settings', 'moduleId' => $moduleId, 'moduleState' => $moduleState],
                        ]);

                        foreach ($mergedSettings as $key => $setting) {
                            echo $form->field($setting, 'value')->textInput([
                                'value' => $setting->value,
                                'name' => "ModuleSettings[{$setting->key}]",
                                'id' => "setting-{$setting->key}",
                            ])->label($labels[$key]);
                        } ?>

                        <div class="form-group">
                            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']); ?>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
$form = ActiveForm::begin([
    'id' => 'toggle-form-' . $moduleId,
    'action' => ['/all-settings/toggle-module', 'moduleId' => $moduleId],
    'options' => [
        'class' => 'ajax-toggle-form',
    ]]);
?>
<div class="alert alert-success alert-dismissible"
     style="color:#000;background: transparent;padding-right: 20px;">
    <?php if ($moduleState == 0): ?>
        <h5 style=" color: #000; "><i class="icon fas fa-check"></i> Модуль выключен</h5>
        Вы можете активировать его в любое время
    <?php elseif ($moduleState == 1): ?>
        <h5 style=" color: #000; "><i class="icon fas fa-check"></i> Модуль включен</h5>
    <?php endif; ?>

    <div class="btn-group btn-group-toggle" data-toggle="buttons"
         style=" position: relative; margin-left: auto; display: block; text-align: right; ">
        <?php
        echo $form->field($model, 'options')->radioList([
            '0' => 'Выключено',
            '1' => 'Включено',
        ], [
            'item' => function ($index, $label, $name, $checked, $value) use ($moduleState) {
                $activeClass = ($moduleState == $value) ? 'active' : '';
                return "<label class='btn bg-olive $activeClass'>" . Html::radio($name, $checked, [
                        'value' => $value,
                        'class' => 'toggle-module-radio-btn',
                    ]) . $label . "</label>";
            }
        ])->label(false);

        ?>
    </div>
</div>
<?php ActiveForm::end(); ?>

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