<?php

use common\models\Nutrition;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\HotelRoom */
/* @var $form yii\widgets\ActiveForm */

?>

<div class="hotel-room-form">

    <div class="panel panel-default">
        <div class="panel-heading">
            Вопросы и ответы
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'qa_title')->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'qa_description')->widget(CKEditor::class, [
                'editorOptions' => ElFinder::ckeditorOptions('elfinder', [
                    'toolbar' => [
                        ['Italic', 'Bold', 'Underline'],
                    ],
                    'preset' => 'base',
                ]),
            ]) ?>



            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'form_wrapper_voucher_info4', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
                'widgetBody' => '.qa-item-body', // required: css class selector
                'widgetItem' => '.qa-item', // required: css class
                'min' => 0, // 0 or 1 (default 1)
                'insertButton' => '.add-qa-item', // css class
                'deleteButton' => '.remove-qa-item', // css class
                'model' => $roomQa[0],
                'formId' => 'room-form',
                'formFields' => [
                    'title',
                    'answer',
                ],
            ]); ?>

            <div class="panel-default">
                <div class="panel-heading">
                    QA
                    <div class="pull-right">
                        <div class="btn btn-xs btn-success add-qa-item">+</div>
                    </div>
                </div>
                <div class="panel-body qa-item-body">
                    <?php foreach ($roomQa as $i => $item): ?>
                        <div class="col-lg-2 qa-item">

                            <?= $form->field($item, "[{$i}]title")->textarea(['rows' => '6']); ?>

                            <?= $form->field($item, "[{$i}]answer")->textarea(['rows' => '6']); ?>

                            <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>

                            <?php if (!empty($model->id)) { ?>
                                <?= $form->field($item, "[{$i}]room_id")->hiddenInput(['class' => 'voucher_info_tour_core_id3'])->label(false) ?>
                            <?php } ?>
                            <div class="pull-right">
                                <?= Html::button('-', ['class' => 'btn btn-danger remove-qa-item']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php DynamicFormWidget::end() ?>

        </div>
    </div>

</div>
<style>
    .qa-item {

        width: 335px;
    }
</style>