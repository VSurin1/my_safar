<?php

use common\models\TourCore;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $model TourCore */
?>

<div class="modal-header">
    <h5 class="modal-title text-white">Что необходимо партнеру доработать в туре?</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body text-white">
    <div class="border p-4 rounded">
        <?php $form = ActiveForm::begin(['action' => '/tour-core/remake/?tourCoreId=' . $model->id]); ?>
            <div class="col-sm-12">
                <?= $form->field($model, 'desc_for_edit')->textarea([
                    'rows' => 3,
                    'class' => 'form-control',
                    'id' => 'inputAddress4',
                    'placeholder' => 'Напишите пожалуйста подробнее',
                    'style' => 'height: 300px;'
                ])->label(false) ?>
            </div>
            <div class="row">
                <label class="col-sm-3 mt-1 col-form-label"></label>
                <div class="col-sm-12">
                    <?= Html::submitButton('Отправить', ['class' => 'btn btn-light px-5']) ?>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>