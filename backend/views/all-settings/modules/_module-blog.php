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
?>

<?php if ($moduleState == 1): ?>
    <div id="module-info-<?= $moduleId ?>" class="module-info">
        <div class="module-additional-info">
            <h4>Модуль блога включен и готов к редактированию</h4>
            <p>Чтобы начать редактирование, перейдите по нужной вам ссылке ниже.</p>
            <a href="/blog/articles" class="btn btn-success module-info-button">Статьи</a>
            <a href="/blog/settings" class="btn btn-success module-info-button">Настройки</a>
            <a href="/blog/categories" class="btn btn-success module-info-button">Категории</a>
            <a href="/blog/tags" class="btn btn-success module-info-button">Теги</a>
        </div>
    </div>
<?php endif; ?>

<?php
$form = ActiveForm::begin([
    'id' => 'toggle-form-' . $moduleId,
    'action' => ['/all-settings/toggle-module', 'moduleId' => $moduleId],
    'options' => [
        'class' => 'ajax-toggle-form',
    ]
]);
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
    .module-info {
        margin-bottom: 20px;
    }
</style>
