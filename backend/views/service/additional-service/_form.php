<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\service\AdditionalService */
/* @var $form yii\widgets\ActiveForm */
/* @var $additionalServiceGallery \common\models\service\AdditionalServiceGallery[] */
?>

    <div class="additional-service-form">

        <?php $form = ActiveForm::begin(['id' => 'additional-service-form']); ?>

        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'desc')->textarea(['rows' => 5]) ?>

        <?= $form->field($model, 'sub_desc')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'type')->widget(Select2::class, [
            'data' => $model->getTypes(),
            'theme' => Select2::THEME_DEFAULT,
            'options' => [
                'class' => 'additional-service-form-type',
            ],
        ]) ?>

        <?= $form->field($model, 'price')
            ->textInput(['type' => 'number', 'maxlength' => true])
            ->label($model->type !== $model::TYPE_TRAIN ? 'Цена' : 'Цена (Эконом)')
        ?>

        <spna class='additional-service-form-price_business' style="<?= $model->type !== $model::TYPE_TRAIN ? 'display: none' : '' ?>">
            <?= $form->field($model, 'price_business')->textInput(['type' => 'number', 'maxlength' => true]) ?>
        </spna>

        <?= $form->field($model, 'enabled_in_tour')->checkbox() ?>

        <?= $form->field($model, 'enabled_in_transfer', [
            'options' => ['style' => 'display:none']
        ])->checkbox(['uncheck' => 0]) ?>

        <?= $form->field($model, 'enabled_in_visa', [
            'options' => ['style' => 'display:none']
        ])->checkbox(['uncheck' => 0]) ?>

        <?= $form->field($model, 'enabled_in_hotel', [
            'options' => ['style' => 'display:none']
        ])->checkbox(['uncheck' => 0]) ?>

        <?= $form->field($model, 'enabled_in_avia_ticket', [
            'options' => ['style' => 'display:none']
        ])->checkbox(['uncheck' => 0]) ?>

        <div class="container-fluid">
            <div class="row">
                <div class="col-12 p-3">
                    <?= $this->render('_form-additional-service-gallery', compact('model', 'form', 'additionalServiceGallery')) ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

<?php
$typeTrain = $model::TYPE_TRAIN;
$script = <<<JS
    $('.additional-service-form-type').on('change', function() {
        if ($(this).val() === '$typeTrain') {
            $('.field-additionalservice-price label').html('Цена (Эконом)');
            $('.additional-service-form-price_business').show();
        } else {
            $('.field-additionalservice-price label').html('Цена');
            $('.additional-service-form-price_business').hide();
        }
    })
JS;

$this->registerJs($script, \yii\web\View::POS_READY);
?>