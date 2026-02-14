<?php

use \common\models\OrderTourist;
use common\models\UserDetail;
use kartik\form\ActiveForm;
use kartik\date\DatePicker;
use kartik\select2\Select2;

/* @var $modelOrderTourist OrderTourist[] */
/* @var $form ActiveForm */
?>

<div class="tab-content mt-3 mb-5">
    <p class="cart__label_hr">Данные туристов (заполнять латиницей)</p>
    <?php foreach ($modelOrderTourist as $key => $model) { ?>
        <div class="row cart--tab_label">
            <div class="col-12">
                <p>Турист <?= $key + 1 ?></p>
            </div>
        </div>
        <div class="row">
            <div class="col-1">
                <?= $form->field($model, "[$key]gender")->widget(Select2::class, [
                    'theme' => Select2::THEME_DEFAULT,
                    'data' => UserDetail::getGenders(),
                    'options' => ['placeholder' => ''],
                ]); ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]first_name", [
                    'template' => "{label}\n{hint}\n{input}\n{error}\n"
                ]) ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]email", [
                    'template' => "{label}\n{hint}\n{input}\n{error}\n"
                ]) ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]date_of_birth", [
                    'template' => "{label}\n{hint}\n{input}\n{error}\n"
                ])->widget(DatePicker::class, [
                    'type' => DatePicker::TYPE_INPUT,
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'php:d.m.Y',
                    ],
                    'options' => [
                        'placeholder' => 'дд.мм.гггг',
                        'autocomplete' => 'off',
                    ],
                ]) ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]passport_number")->label('Серия, паспорт') ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]passport_validity_period", [
                    'template' => "{label}\n{hint}\n{input}\n{error}\n"
                ])->widget(DatePicker::class, [
                    'type' => DatePicker::TYPE_INPUT,
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'php:d.m.Y',
                    ],
                    'options' => [
                        'placeholder' => 'дд.мм.гггг',
                        'autocomplete' => 'off',
                    ],
                ])->label('Действителен до') ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]nationality")->widget(Select2::class, [
                    'theme' => Select2::THEME_DEFAULT,
                    'data' => \common\models\Country::getArrayForDropdown(),
                    'options' => ['placeholder' => ''],
                ]); ?>
            </div>
            <div class="col">
                <?= $form->field($model, "[$key]imageFile")->fileInput()->label('Фото паспорта') ?>
            </div>
        </div>

        <div class="tab-hidden-block-<?= $key ?>">
            <?= $form->field($model, "[$key]comment")->hiddenInput()->label(false) ?>
            <?= $form->field($model, "[$key]order_id")->hiddenInput(['value' => '1'])->label(false) ?>
            <?= $form->field($model, "[$key]passport_scan")->hiddenInput(['value' => '-'])->label(false) ?>
        </div>
    <?php } ?>
</div>
