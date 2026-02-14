<?php

use kartik\form\ActiveForm;
use kidzen\dynamicform\DynamicFormWidget;

/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreModel common\models\TourCore */
/* @var $form ActiveForm */
?>

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_voucher_info', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.voucher_info-body', // required: css class selector
    'widgetItem' => '.voucher_info-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-voucher_info-item', // css class
    'deleteButton' => '.remove-voucher_info-item', // css class
    'model' => $tourCoreVoucherInfo[0],
    'formId' => 'tour-form',
    'formFields' => [
        'title',
    ],
]); ?>
    <button type="button" class="btn btn-light px-5 add-voucher_info-item" style="margin-left: auto; margin-top: 18px; display: block;">
        <i class="bx bx-bookmark mr-1"></i>
        Добавить
    </button>

    <div class="voucher_info-body">
        <?php foreach ($tourCoreVoucherInfo as $i => $item): ?>
            <div class="voucher_info-item" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px; margin-top: 1px;">
                <div class="mb-3">
                    <?= $form->field($item, "[{$i}]title", [
                        'labelOptions' => ['class' => 'form-label'],
                    ])->textInput([
                        'autofocus' => true,
                        'maxlength' => true,
                        'placeholder' => 'Указать',
                    ])->label('Название') ?>
                </div>

                <div class="mb-3">
                    <?= $form->field($item, "[{$i}]desc", [
                        'labelOptions' => ['class' => 'form-label'],
                    ])->textarea(['rows' => 5])->label('Описание') ?>
                </div>

                <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                <?php if (!empty($tourCoreModel->id)) { ?>
                    <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'voucher_info_tour_core_id'])->label(false) ?>
                <?php } ?>

                <button
                    type="button"
                    class="remove-voucher_info-item btn btn-outline-danger px-5"
                    style="padding: 5px; padding-right: 5px!important; padding-left: 5px!important; width: 132px; color: #fff;"
                >
                    Удалить
                </button>
            </div>
        <?php endforeach; ?>
    </div>

<?php DynamicFormWidget::end() ?>

<?php
$js = '
    $(".form_wrapper_voucher_info").on("afterInsert", function(e, item) {      
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".voucher_info_tour_core_id").val("'.$tourCoreModel->id.'");       
    });
';
$this->registerJs($js);
?>
