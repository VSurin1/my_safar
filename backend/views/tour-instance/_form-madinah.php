<?php

use common\models\Tour;
use common\models\tour\TourMadinah;
use common\models\tour\TourMadinahMakkah;
use backend\assets\TourAsset;
use kidzen\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\web\View;
use kartik\form\ActiveForm;

/* @var $this View */
/* @var $tourMadinahs TourMadinah[] */
/* @var $form ActiveForm */
/* @var $model Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_madinah', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.madinah-body', // required: css class selector
    'widgetItem' => '.madinah-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-madinah-item', // css class
    'deleteButton' => '.remove-madinah-item', // css class
    'model' => $tourMadinahs[0],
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
                <div class="btn btn-xs btn-success add-madinah-item">+</div>
            </div>
        </div>
        <div class="panel-body madinah-body">
            <?php foreach ($tourMadinahs as $i => $tourMadinah): ?>
                <div class="row madinah-item">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($tourMadinah, "[{$i}]double")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMadinah, "[{$i}]triple")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourMadinah, "[{$i}]quadra")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMadinah, "[{$i}]male")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                            <div class="col-lg-4">
                                <?= $form->field($tourMadinah, "[{$i}]female")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                                <?= $form->field($tourMadinah, "[{$i}]total")->textInput(['type' => 'text', 'maxlength' => true]) ?>
                            </div>
                        </div>

                        <?= $form->field($tourMadinah, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($tourMadinah, "[{$i}]tour_id")->hiddenInput(['class' => 'madinah_tour_id'])->label(false) ?>
                        <?php } ?>
                        <?= $form->field($tourMadinah, "[{$i}]type")->hiddenInput(['class' => 'madinah_type'])->label(false) ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-madinah-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_madinah").on("afterInsert", function(e, item) {
        $(this).find(".madinah_tour_id").val("'.$model->id.'");
        $(this).find(".madinah_type").val("'.TourMadinahMakkah::TYPE_MADINAH.'");
    });
';
$this->registerJs($js);
?>