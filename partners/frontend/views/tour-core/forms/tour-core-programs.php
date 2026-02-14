<?php

use kartik\form\ActiveForm;
use kidzen\dynamicform\DynamicFormWidget;

/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreModel common\models\TourCore */
/* @var $form ActiveForm */
?>

<h6 class="mb-0 text-uppercase" style="margin-top: 45px;">Программа тура</h6>
<hr />

<?php DynamicFormWidget::begin([
    'widgetContainer' => 'form_wrapper_tour_core_program', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]
    'widgetBody' => '.tour_program-body', // required: css class selector
    'widgetItem' => '.tour_program-item', // required: css class
    'min' => 0, // 0 or 1 (default 1)
    'insertButton' => '.add-tour_program-item', // css class
    'deleteButton' => '.remove-tour_program-item', // css class
    'model' => $tourCoreProgram[0],
    'formId' => 'tour-form',
    'formFields' => [
        'title',
        'desc',
        'tour_core_id'
    ],
]); ?>

    <button type="button" class="btn btn-light px-5 add-tour_program-item" style="margin-left: auto; margin-top: 18px; display: block;">
        <i class="bx bx-bookmark mr-1"></i>
        Добавить
    </button>

    <div class="tour_program-body">
        <?php foreach ($tourCoreProgram as $i => $item): ?>
            <div class="tour_program-item" style="border-left: 4px solid rgb(204 204 204 / 35%);padding: 12px; margin-top: 1px;">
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
                    <?= $form->field($item, "[{$i}]tour_core_id")->hiddenInput(['class' => 'tour_core_program_tour_core_id'])->label(false) ?>
                <?php } ?>

                <button
                    type="button"
                    class="remove-tour_program-item btn btn-outline-danger px-5"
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
    $(".form_wrapper_tour_core_program").on("afterInsert", function(e, item) {      
        $(".tab-content").css("height", "auto");    
        $(item).find("input").val("");
        $(item).find("textarea").val("");
        $(this).find(".tour_core_program_tour_core_id").val("'.$tourCoreModel->id.'");       
    });
';
$this->registerJs($js);
?>
