<?php

use backend\assets\TourAsset;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\bootstrap\Html;
use yii\web\View;
use common\models\TourAccommodation;
use kartik\form\ActiveForm;
use common\models\Tour;

/* @var $this View */
/* @var $tourAccommodations TourAccommodation[] */
/* @var $form ActiveForm */
/* @var $model Tour */

TourAsset::register($this);
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_accommodation',
    'widgetBody' => '.accommodation-body',
    'widgetItem' => '.accommodation-item',
    'min' => 0,
    'insertButton' => '.add-accommodation-item',
    'deleteButton' => '.remove-accommodation-item',
    'model' => $tourAccommodations[0],
    'formId' => 'tour-form',
    'formFields' => [
        'city',
        'name',
        'check_in',
        'check_out',
        'meal',
        'type_of_room',
    ],
]); ?>
    <div class="panel-default">
        <div class="panel-heading">
            Проживание
            <div class="pull-right">
                <div class="btn btn-xs btn-success add-accommodation-item">+</div>
            </div>
        </div>
        <div class="panel-body accommodation-body">
            <?php foreach ($tourAccommodations as $i => $tourAccommodation): ?>
                <div class="row accommodation-item">
                    <div class="col-lg-12">

                        <div class="row">
                            <div class="col-lg-4">
                                <?= $form->field($tourAccommodation, "[{$i}]note")->textInput(['type' => 'text', 'maxlength' => true])->label('Пометка') ?>
                            </div>
                        </div>
                        
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($tourAccommodation, "[{$i}]tour_id")->hiddenInput(['class' => 'accommodation_tour_id'])->label(false) ?>
                        <?php } ?>

                        <?= $form->field($tourAccommodation, "[{$i}]city")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]check_in")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]meal")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]name")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]check_out")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]type_of_room")->hiddenInput()->label(false) ?>
                        <?= $form->field($tourAccommodation, "[{$i}]accommodation")->hiddenInput()->label(false) ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-accommodation-item']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php DynamicFormWidget::end() ?>

<?php
$this->registerJs(<<<JS
    $(".form_wrapper_accommodation").on('afterInsert', function(e, item) {
        $(item).find(".accommodation_tour_id").val('$model->id');
    });
JS
    , \yii\web\View::POS_END);
?>

