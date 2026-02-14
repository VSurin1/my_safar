<?php

use kartik\select2\Select2;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\CountryType;

/* @var $this yii\web\View */
/* @var $model common\models\Country */
/* @var $form yii\widgets\ActiveForm */
/* @var $languages [] */
/* @var $exchangeRates [] */
/* @var $countryType common\models\CountryType[] */
?>

<div class="country-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'language_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $languages,
        'options' => ['placeholder' => 'Выберите язык...'],
        'pluginOptions' => [
            'allowClear' => true,
        ]
    ]); ?>

    <?php if (!empty($countryType)) { ?>
        <?= $form->field($countryType[0], 'type')->widget(Select2::class, [
            'data' => CountryType::getAllType(),
            'theme' => Select2::THEME_DEFAULT,
            'options' => [
                'value' => ArrayHelper::getColumn($countryType, 'type'),
                'placeholder' => 'Выбирите...',
                'multiple' => true
            ],
        ])->label('Места вывода') ?>
    <?php } ?>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
