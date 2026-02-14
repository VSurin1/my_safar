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
$existingSettings  = ModuleSettings::findAll(['module_id' => $moduleId]);

$defaultSettings = [
    2 => [
        ['key' => 'gpt', 'value' => ''],
    ],
    3 => [
        ['key' => 'host', 'value' => ''],
        ['key' => 'username', 'value' => ''],
        ['key' => 'password', 'value' => ''],
        ['key' => 'port', 'value' => ''],
        ['key' => 'encryption', 'value' => ''],
    ],
];

$existingSettingsAssoc = [];
foreach ($existingSettings as $setting) {
    $existingSettingsAssoc[$setting->key] = $setting;
}

$mergedSettings = [];
foreach ($defaultSettings[$moduleId] as $defaultSetting) {
    $key = $defaultSetting['key'];
    $mergedSettings[$key] = $existingSettingsAssoc[$key] ?? new ModuleSettings([
        'module_id' => $moduleId,
        'key' => $key,
        'value' => $defaultSetting['value'],
    ]);
}
?>

<div id="module-info-<?= $moduleId ?>" class="module-info">
    <?php if ($moduleState == 1): ?>
        <?php if ($moduleId == 1): ?>
            <div class="module-additional-info">
                <h4>Модуль рассрочки включен и готов к редактированию</h4>
                <p>Чтобы начать редактирование, перейдите по нужной вам ссылке ниже.</p>
                <a href="/installment/index" class="btn btn-success module-info-button">Заказы</a>
                <a href="/installment/settings" class="btn btn-success module-info-button">Настройки</a>
            </div>
        <?php elseif ($moduleId == 2): ?>
            <div class="module-additional-info">
                <h4>Модуль переводов включен и готов к редактированию</h4>
                <p>Чтобы начать редактирование, перейдите по ссылке ниже.</p>
                <a href="/translations" class="btn btn-success module-info-button">Переводы</a>
            </div>
        <?php elseif ($moduleId == 4): ?>
            <div class="module-additional-info">
                <h4>Модуль валют включен</h4>
                <p>На данный момент курсы валют автоматически подтягиваются с Национального банка Кыргызской Республики.</p>
            </div>
        <?php elseif ($moduleId == 7): ?>
            <div class="module-additional-info">
                <h4>Модуль дополнительных услуг включен и готов к редактированию</h4>
                <p>Чтобы начать редактирование, перейдите по ссылке ниже.</p>
                <a href="/service/additional-service/index" class="btn btn-success module-info-button">Дополнительные услуги</a>
            </div>
        <?php elseif ($moduleId == 8): ?>
            <div class="module-additional-info">
                <h4>Модуль блога включен и готов к редактированию</h4>
                <p>Чтобы начать редактирование, перейдите по нужной вам ссылке ниже.</p>
                <a href="/blog/articles" class="btn btn-success module-info-button">Статьи</a>
                <a href="/blog/settings" class="btn btn-success module-info-button">Настройки</a>
                <a href="/blog/categories" class="btn btn-success module-info-button">Категории</a>
                <a href="/blog/tags" class="btn btn-success module-info-button">Теги</a>
            </div>
        <?php elseif ($moduleId == 9): ?>
            <div class="module-additional-info">
                <h4>Модуль бонусов включен и готов к редактированию</h4>
                <p>Чтобы начать редактирование, перейдите по нужной вам ссылке ниже.</p>
                <a href="/user/referral" class="btn btn-success module-info-button">Бонусы для рефералов</a>
                <a href="/agent/bonus" class="btn btn-success module-info-button">Уникальные бонусы</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<hr>

<?php
    $form = ActiveForm::begin([
        'id' => 'toggle-form-' . $moduleId,
        'action' => ['/all-settings/toggle-module', 'moduleId' => $moduleId],
        'options' => [
            'class' => 'ajax-toggle-form',
    ]]);

    if ($moduleState == 1) {
        if (!empty($mergedSettings)) {
            echo '<div class="module-additional-info">';
            echo '<h4>Данные которые нужно заполнить для этого модуля</h4>';
        }
        foreach ($mergedSettings as $key => $setting) {
            echo $form->field($setting, "[$setting->id]value")->textInput([
                'value' => $setting->value,
                'name' => "ModuleSettings[{$setting->key}]",
                'id' => "setting-{$setting->key}",
            ])->label($setting->key);
        }
        echo '</div>';
    }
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
</style>
