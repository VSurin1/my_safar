<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\widget\Widget */
/* @var $form yii\widgets\ActiveForm */
?>

<div id="step-1" class="widget-form tab-pane" role="tabpanel" aria-labelledby="step-1">
    <div class="row">
        <div class="col-lg-12">
            <?php $form = ActiveForm::begin(); ?>
                <div class="border border-3 p-4 rounded">
                    <div class="mb-3">
                        <?= $form->field($model, 'name', [
                            'labelOptions' => ['class' => 'form-label'],
                        ])->textInput(['placeholder' => 'Название виджета']) ?>
                    </div>

                    <div class="mb-3">
                        <div style="display: flex;align-items: center;justify-content: space-between;"></div>
                        <div style="display: flex; justify-content: space-between; width: 100%; align-items:center;">
                            <div style="width: 41%;">
                                <?= $form->field($model, 'type')->widget(Select2::class, [
                                        'data' => $model::getTypes(),
                                        'theme' => Select2::THEME_DEFAULT,
                                        'options' => ['placeholder' => '', 'class' => 'single-select'],
                                ])->label('Услуга для продажи через виджет') ?>
                            </div>
                            <div class="" style="width: 41%;">
                                <?= $form->field($model, 'site', [
                                    'labelOptions' => ['class' => 'form-label'],
                                ])->textInput(['placeholder' => 'Адрес сайта']) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?= Html::submitButton($model->isNewRecord ? 'Опубликовать' : 'Редактировать',
                        [
                            'class' => 'btn sw-btn-next',
                            'style' => 'background-color: #009688 !important; border: 1px solid #009688 !important; width: 150px; text-align: center !important; color: #ffffff; margin-top: 12px; margin-left: auto; display: block',
                        ]
                ) ?>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<style>
    .select2-container--default .select2-selection--single {
        background-color: #eee;
        border: 1px solid rgb(255 255 255 / 15%);
    }
    .select2-container .select2-selection--single {
        height: calc(1.5em + 0.75rem + 2px);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(1.5em + 0.75rem);
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        line-height: calc(1.5em + 0.75rem);
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(1.5em + 0.75rem + 2px);
    }
</style>