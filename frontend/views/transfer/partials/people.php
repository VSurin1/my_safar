<?php
use kartik\form\ActiveForm;
use frontend\models\form\TransferForm;

/* @var $model TransferForm */
/* @var $form ActiveForm */
?>

<div id="place-dropdown" class="dropdown custom-select form-select filed<?= (($model->hasErrors('number_of_adults') || $model->hasErrors('number_of_children')) ? ' has-error' : '') ?>">
    <button class="dropdown-toggle custom-select__btn" type="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">В: <span
            id="number_of_adults-label"><?= $model->number_of_adults ?></span> /
        д:
        <span id="number_of_children-label"><?= $model->number_of_children ?></span> /
        м:
        <span id="number_of_baby-label"><?= $model->number_of_baby ?></span>
    </button>
    <div class="help-block invalid-feedback">Значение «Взр. / детей»
        некорректно.
    </div>
    <div class="dropdown-menu" id="place-input">
        <div id="number_of_adults-container"
             class="dropdown-item<?= ($model->hasErrors('number_of_adults') ? ' has-error' : '') ?>">
            <div class="d-flex justify-content-between align-items-center">
                <span class="number-input-span">Взрослых</span>
                <div class="items-search-form__numbers-spinner m-0">
                    <?= $form->field($model, 'number_of_adults', [
                        'showHints' => false,
                        'template' => "{label}\n{input}\n{hint}",
                        'options' => [
                            'class' => 'd-flex justify-content-end'
                        ],
                        'selectors' => [
                            'container' => '#number_of_adults-container',
                        ],
                    ])->textInput([
                        'type' => 'number',
                        'min' => 1,
                        'max' => 49
                    ])->label(false) ?>
                </div>
            </div>
            <div class="help-block invalid-feedback"><?= $model->getFirstError('number_of_adults') ?></div>
        </div>
        <div id="number_of_children-container"
             class="dropdown-item<?= ($model->hasErrors('number_of_children') ? ' has-error' : '') ?>">
            <div class="d-flex justify-content-between align-items-center">
                <span class="number-input-span">Детей (2-12 лет)</span>
                <div class="items-search-form__numbers-spinner m-0">
                    <?= $form->field($model, 'number_of_children', [
                        'showHints' => false,
                        'template' => "{label}\n{input}\n{hint}",
                        'options' => [
                            'class' => 'd-flex justify-content-end'
                        ],
                        'selectors' => [
                            'container' => '#number_of_children-container',
                        ],
                    ])->textInput([
                        'type' => 'number',
                        'min' => 0,
                    ])->label(false) ?>
                </div>
            </div>
            <div class="help-block invalid-feedback"><?= $model->getFirstError('number_of_children') ?></div>
        </div>
        <div id="number_of_baby-container"
             class="dropdown-item<?= ($model->hasErrors('number_of_baby') ? ' has-error' : '') ?>">
            <div class="d-flex justify-content-between align-items-center">
                <span class="number-input-span">Младенец (0-2 лет)</span>
                <div class="items-search-form__numbers-spinner m-0">
                    <?= $form->field($model, 'number_of_baby', [
                        'showHints' => false,
                        'template' => "{label}\n{input}\n{hint}",
                        'options' => [
                            'class' => 'd-flex justify-content-end'
                        ],
                        'selectors' => [
                            'container' => '#number_of_baby-container',
                        ],
                    ])->textInput([
                        'type' => 'number',
                        'min' => 0,
                    ])->label(false) ?>
                </div>
            </div>
            <div class="help-block invalid-feedback"><?= $model->getFirstError('number_of_baby') ?></div>
        </div>
    </div>
</div>