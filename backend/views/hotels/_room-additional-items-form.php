<?php

use common\models\hotel\room\RoomNearItem;
use common\models\Nutrition;
use kartik\date\DatePicker;
use kartik\select2\Select2;

use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hotel-room-form">


                <?php DynamicFormWidget::begin([
                    'widgetContainer' => 'dynamicform_wrapper', // required: unique id for the widget container
                    'widgetBody' => '.container-items', // required: css class selector for the inner container
                    'widgetItem' => '.item', // required: css class
                    'min' => 1, // 0 or 1 (default 1)
                    'insertButton' => '.add-item', // css class
                    'deleteButton' => '.remove-item', // css class
                    'model' => $additionalItems[0],
                    'formId' => 'room-form',
                    'formFields' => [
                        'title'
                    ],
                ]); ?>

                <div class="container-items">
                    <?php foreach ($additionalItems as $index => $additionalItem) : ?>
                        <div class="item panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title">Пункт</h3>
                                <div class="pull-right">
                                    <button type="button" class="add-item btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                                    <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                                </div>
                            </div>
                            <div class="panel-body">
                                <?php if (!empty($additionalItem->id)) { ?>
                                    <?= $form->field($additionalItem, "[{$index}]id")->hiddenInput(['class' => 'near_id'])->label(false) ?>
                                <?php } ?>

                                <?= $form->field($additionalItem, "[{$index}]title")->textInput(['maxlength' => true]) ?>
                                <!-- Additional fields for RoomNear model here -->

                                <?php $items = $additionalItem->items;

                                if (empty($additionalItem->items)) {
                                    $items = [new RoomNearItem];
                                } ?>
                                <?php DynamicFormWidget::begin([
                                    'widgetContainer' => 'dynamicform_sub',
                                    'widgetBody' => '.container-items-sub',
                                    'widgetItem' => '.item-sub',
                                    'min' => 1,
                                    'insertButton' => '.add-item-sub',
                                    'deleteButton' => '.remove-item-sub',
                                    'model' => $items[0],
                                    'formId' => 'room-form',
                                    'formFields' => [
                                        'title'
                                    ],
                                ]); ?>

                                <div class="container-items-sub"><!-- widgetContainer -->
                                    <?php foreach ($items as $subIndex => $item) : ?>

                                        <div class="item-sub panel panel-default"><!-- widgetBody -->
                                            <div class="panel-heading">
                                                <h3 class="panel-title pull-left">Название</h3>
                                                <div class="pull-right">
                                                    <button type="button" class="add-item-sub btn btn-success btn-xs"><i class="glyphicon glyphicon-plus"></i></button>
                                                    <button type="button" class="remove-item-sub btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                                                </div>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="panel-body">
                                                <?= $form->field($item, "[{$index}][{$subIndex}]title")->textInput(['maxlength' => true])->label(false) ?>

                                                <?php if (!empty($additionalItem->id)) { ?>
                                                    <?= $form->field($item, "[{$index}][{$subIndex}]id")->hiddenInput(['class' => 'near_id'])->label(false) ?>
                                                <?php } ?>
                                                <!-- Additional fields for RoomNearItem model here -->
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php DynamicFormWidget::end(); ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php DynamicFormWidget::end(); ?>



</div>

<style>
    .room-near-item-item textarea {
        height: 100px;
        width: 310px;
    }
    .room-near-item-item {
        width: 330px;
    }
</style>