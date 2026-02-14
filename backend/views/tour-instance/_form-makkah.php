<?php

use common\models\Tour;
use common\models\tour\TourMakkah;
use common\models\tour\TourMadinahMakkah;
use backend\assets\TourAsset;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\web\View;
use kartik\form\ActiveForm;

/* @var $this View */
/* @var $tourMakkahs TourMakkah[] */
/* @var $form ActiveForm */
/* @var $model Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_makkah', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.makkah-body', // required: css class selector
    'widgetItem' => '.makkah-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-makkah-item', // css class
    'deleteButton' => '.remove-makkah-item', // css class
    'model' => $tourMakkahs[0],
    'formId' => 'tour-form',
    'formFields' => [
        'double',
        'triple',
        'quadra',
        'male',
        'female',
        'total',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Прилет
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-makkah-item">+</div>
            </div>
        </div>
        <div class="panel-body makkah-body">
            <?php foreach ($tourMakkahs as $i => $tourMakkah): ?>
                <div class="row makkah-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($tourMakkah, "[{$i}]double")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMakkah, "[{$i}]triple")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourMakkah, "[{$i}]quadra")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMakkah, "[{$i}]male")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourMakkah, "[{$i}]female")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMakkah, "[{$i}]total")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                        </div>

                        <?= $form->field($tourMakkah, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($tourMakkah, "[{$i}]tour_id")->hiddenInput(['class' => 'makkah_tour_id'])->label(false) ?>
                        <?php } ?>
                        <?= $form->field($tourMakkah, "[{$i}]type")->hiddenInput(['class' => 'makkah_type'])->label(false) ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-makkah-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_makkah").on("afterInsert", function(e, item) {
        $(this).find(".makkah_tour_id").val("'.$model->id.'");
        $(this).find(".makkah_type").val("'.TourMadinahMakkah::TYPE_MAKKAH.'");
    });
';
$this->registerJs($js);
?>