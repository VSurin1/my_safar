<?php

use backend\assets\DiscountAsset;
use common\models\Discount;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\bootstrap\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use timurmelnikov\widgets\LoadingOverlayPjax;

/* @var $this yii\web\View */
/* @var $model common\models\Discount */
/* @var $form yii\widgets\ActiveForm */
DiscountAsset::register($this);
?>

<div class="discount-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-lg-2">
            <?= $form->field($model, 'class')->widget(Select2::class, [
                'data' => Discount::getClasses(),
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
                'options' => [
                    'placeholder' => 'Выберите тип',
                    'data' => [
                        'url' => Url::to(['discount/get-form'], true),
                        'id' => $model->id,
                    ],
                ],
            ]) ?>
        </div>
        <div class="col-lg-2">
            <?= $form->field($model, 'start_date')->widget(DatePicker::class, [
                'type' => DatePicker::TYPE_INPUT,
                'convertFormat' => true,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'php:Y-m-d',
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
            ]) ?>
        </div>
        <div class="col-lg-2">
            <?= $form->field($model, 'end_date')->widget(DatePicker::class, [
                'type' => DatePicker::TYPE_INPUT,
                'convertFormat' => true,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'php:Y-m-d',
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
            ]) ?>
        </div>
        <div class="col-lg-2">
            <?= $form->field($model, 'type')->widget(Select2::class, [
                'data' => Discount::getTypes(),
                'theme' => Select2::THEME_DEFAULT,
                'hideSearch' => true,
            ]) ?>
        </div>
        <div class="col-lg-2">
            <div id="discount-percent-block"><?= $form->field($model, 'discount_percent')->textInput(['type' => 'number']) ?></div>
            <div id="discount-sum-block"><?= $form->field($model, 'discount_sum')->textInput(['type' => 'number']) ?></div>
        </div>
    </div>

    <?php LoadingOverlayPjax::begin(['id' => 'sub-form', 'timeout' => 3000]); ?>
    <?php
    if ($model->class) {
        echo $this->render('subforms/' . Discount::getFormViewNames()[$model->class], ['model' => $model, 'form' => $form]);
    }
    ?>
    <?php LoadingOverlayPjax::end(); ?>

    <?php
    /*

    <?= $form->field($model, 'condition[startId]')->textInput() ?>

    <?= $form->field($model, 'condition[endId]')->textInput() ?>

    */
    ?>

    <? /*= $form->field($model, 'condition')->textInput() */ ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
