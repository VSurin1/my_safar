<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Options;

/* @var $this yii\web\View */
/* @var $modelOptions Options */

$this->title = 'Цена за трансфер';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transfer-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Yii::$app->formatter->asCurrency($modelOptions->value, 'USD'); ?>
        <?= Html::button('Указать цену трансфер', [
            'class' => 'btn btn-success',
            'style' => 'margin-left: 15px',
            'data-toggle' => 'modal',
            'data-target' => '#modal-sm',
        ]) ?>
    </p>

    <div class="modal fade" id="modal-sm" style="display: none;" aria-hidden="true">
        <?php $form = ActiveForm::begin(); ?>
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="modal-title"><b>Указать сумму трансфера</b></span>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?= $form->field($modelOptions, 'value')->textInput(['type' => 'number', 'maxlength' => true])->label('Сумма') ?>
                        <?= $form->field($modelOptions, 'name')->hiddenInput(['value' => $modelOptions::OPTION_NAME_VISA_TRANSFER_AMOUNT])->label(false) ?>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
