<?php

use kartik\select2\Select2;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\CityType;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\City */
/* @var $form yii\widgets\ActiveForm */
/* @var $countries array */
/* @var $cityType common\models\CityType[] */
?>

<div class="city-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'country_id')->widget(Select2::class, [
        'theme' => Select2::THEME_DEFAULT,
        'data' => $countries,
        'options' => ['placeholder' => 'Выберите страну...'],
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'letter')->textInput(['maxlength' => true]) ?>

    <?php if (!empty($cityType)) { ?>
        <?= $form->field($cityType[0], 'type')->widget(Select2::class, [
            'data' => CityType::getAllType(),
            'theme' => Select2::THEME_DEFAULT,
            'options' => [
                'value' => ArrayHelper::getColumn($cityType, 'type'),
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
