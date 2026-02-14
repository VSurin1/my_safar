<?php
use yii\helpers\Html;
use yii\helpers\Json;
/* @var $fieldName string */
/* @var $textNone string */
/* @var $inputType string */
/* @var $inputClass string */
/* @var $dateFormat string */
/* @var $options array */
/* @var $optionsCallback string */
$fieldName = Html::encode($fieldName);
// НЕ экранируем $textNone, чтобы разрешить HTML
$textNoneHtml = $textNone ?? '<span class="text-danger">Не указано</span>';
$inputType = Html::encode($inputType ?? 'text');
$inputClass = Html::encode($inputClass ?? 'form-control');
$dateFormat = Html::encode($dateFormat ?? 'd.m.Y');
$options = $options ?? [];
$optionsCallback = $optionsCallback ?? null;

// Если есть опции для select, добавляем их в JavaScript
if ($inputType === 'select' && !empty($options)) {
    $optionsJson = Json::encode($options);
    $this->registerJs("
        if (typeof window.selectOptionsRegistry === 'undefined') {
            window.selectOptionsRegistry = {};
        }
        window.selectOptionsRegistry['{$fieldName}'] = {$optionsJson};
    ");
}
?>
<template x-if="!isEditing('<?= $fieldName ?>')">
    <span @click="startEditing('<?= $fieldName ?>')" style="cursor: pointer;">
        <?php if ($inputType === 'date'): ?>
            <template x-if="formatDateForDisplay('<?= $fieldName ?>', '<?= $dateFormat ?>')">
                <span x-text="formatDateForDisplay('<?= $fieldName ?>', '<?= $dateFormat ?>')"></span>
            </template>
            <template x-if="!formatDateForDisplay('<?= $fieldName ?>', '<?= $dateFormat ?>')">
                <span><?= $textNoneHtml ?></span>
            </template>
        <?php elseif ($inputType === 'select'): ?>
            <template x-if="getSelectOptionText('<?= $fieldName ?>')">
                <span x-text="getSelectOptionText('<?= $fieldName ?>')"></span>
            </template>
            <template x-if="!getSelectOptionText('<?= $fieldName ?>')">
                <span><?= $textNoneHtml ?></span>
            </template>
        <?php else: ?>
            <template x-if="fields.<?= $fieldName ?>">
                <span x-text="fields.<?= $fieldName ?>"></span>
            </template>
            <template x-if="!fields.<?= $fieldName ?>">
                <span><?= $textNoneHtml ?></span>
            </template>
        <?php endif; ?>
    </span>
</template>
<template x-if="isEditing('<?= $fieldName ?>')">
    <div @click.outside="cancel('<?= $fieldName ?>')">
        <div class="d-flex flex-column gap-2">
            <div>
                <?php if ($inputType === 'select'): ?>
                    <select
                            x-model="tempFields.<?= $fieldName ?>"
                            class="<?= $inputClass ?>"
                            :class="{'is-invalid': hasFieldError('<?= $fieldName ?>')}"
                            x-init="$el.focus()"
                            @keydown.enter="save('<?= $fieldName ?>')"
                            @keydown.escape="cancel('<?= $fieldName ?>')"
                    >
                        <option value="">Выберите...</option>
                        <?php if ($optionsCallback): ?>
                            <template x-for="option in <?= $optionsCallback ?>('<?= $fieldName ?>')" :key="option.value">
                                <option :value="option.value" x-text="option.text"></option>
                            </template>
                        <?php else: ?>
                            <?php foreach ($options as $value => $text): ?>
                                <option value="<?= Html::encode($value) ?>"><?= Html::encode($text) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                <?php else: ?>
                    <input
                            type="<?= $inputType ?>"
                        <?php if ($inputType === 'date'): ?>
                            :value="formatDateForInput('<?= $fieldName ?>')"
                            @input="tempFields.<?= $fieldName ?> = $event.target.value"
                        <?php else: ?>
                            x-model="tempFields.<?= $fieldName ?>"
                        <?php endif; ?>
                            class="<?= $inputClass ?>"
                            :class="{'is-invalid': hasFieldError('<?= $fieldName ?>')}"
                            x-init="$el.focus()"
                            @keydown.enter="save('<?= $fieldName ?>')"
                            @keydown.escape="cancel('<?= $fieldName ?>')"
                    >
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button @click="save('<?= $fieldName ?>')" class="btn btn-primary btn-sm">Сохранить</button>
                <button @click="cancel('<?= $fieldName ?>')" class="btn btn-secondary btn-sm">Отмена</button>
            </div>
        </div>
        <div>
            <div x-show="hasFieldError('<?= $fieldName ?>')" class="text-danger small" x-text="getFieldError('<?= $fieldName ?>')"></div>
            <div x-show="errorMessage && !Object.keys(fieldErrors).length" class="text-danger small" x-text="errorMessage"></div>
        </div>
    </div>
</template>