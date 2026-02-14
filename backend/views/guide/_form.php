<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */
?>

<div class="tour-core-form">

    <?php $form = ActiveForm::begin(['id' => 'guide-form']); ?>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
        </li>

    </ul>

    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-0" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 p-3">
                        <?= $this->render('_form-main', compact(
                            'model', 'form', 'modelGuideItems'
                        )) ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="form-group">
        <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
