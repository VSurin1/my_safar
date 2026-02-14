<?php

use yii\widgets\ActiveForm;
use common\models\Tour;

/* @var $tourModel common\models\Tour | null */
/* @var $form ActiveForm */
?>

<div class="mb-3">
    <label class="radio-head">Дата тура</label>
    <?=
        $form->field($tourModel, 'isOn')
            ->radioList(
                [1 => 'Вкл', 0 => 'Выкл'],
                [
                    'item' => function($index, $label, $name, $checked, $value) use ($tourModel) {
                        if ($tourModel->status == Tour::STATUS_ENABLED && $checked == 1) {
                            $checked = 'checked';
                        } elseif ($tourModel->status == Tour::STATUS_DISABLED && $checked == 0) {
                            $checked = 'checked';
                        }

                        $return = '<label class="modal-radio">';
                        $return .= '<input type="radio" name="' . $name . '" value="' . $value . '" tabindex="3" ' . $checked . ' >';
                        $return .= '<i></i>';
                        $return .= '<span>' . ucwords($label) . '</span>';
                        $return .= '</label>';

                        return $return;
                    }
                ]
            )
            ->label(false);
    ?>
</div>
<div class="mb-3">
    <?= $form->field($tourModel, 'start_date', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'dataMaterialDatePicker form-control', 'autofocus' => true, 'placeholder' => 'Указать']) ?>
</div>
<div class="mb-3">
    <?= $form->field($tourModel, 'start_time')->input('time') ?>
</div>
<div class="mb-3">
    <?= $form->field($tourModel, 'number_of_seats', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'form-control', 'autofocus' => true, 'placeholder' => 'Указать']) ?>
</div>
<div class="mb-3">
    <?= $form->field($tourModel, 'baggage', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'form-control', 'autofocus' => true, 'placeholder' => 'Указать']) ?>
</div>
<div class="mb-3">
    <?= $form->field($tourModel, 'price_percent', ['labelOptions' => ['class' => 'form-label']])->textInput(['class' => 'form-control', 'type' => 'number', 'autofocus' => true, 'placeholder' => 'Указать']) ?>
</div>

<div class="form-group">
    <span>Пример: если стоимость повышаем пишем 50 / если понижаем -50</span>
</div>

<?= $form->field($tourModel, 'status', ['labelOptions' => ['class' => 'form-label']])->hiddenInput(['value' => $tourModel::STATUS_ENABLED])->label(false) ?>
<?= $form->field($tourModel, 'allow_deleting_order', ['labelOptions' => ['class' => 'form-label']])->hiddenInput(['value' => $tourModel::ORDER_STATUS_DELETE_FORBID])->label(false) ?>

<style>
    #tour-ison .modal-radio {
        margin-right: 15px;
        cursor: pointer;
    }
    input[type="radio"], input[type="checkbox"] {
        margin: 0 4px 0;
    }
</style>
