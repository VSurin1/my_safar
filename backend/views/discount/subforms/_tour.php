<?php
/* @var $this View */
/* @var $form ActiveForm|null */

/* @var $model Discount */

use common\models\Country;
use common\models\Discount;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\web\View;
use yii\widgets\Pjax;

$countries = Country::getArrayForDropdown();
$ajax = !isset($form);
if (!isset($form)) {
    $form = ActiveForm::begin();
}
?>
<?php
if ($ajax) {
    $form = ActiveForm::begin();
    Pjax::begin(['id' => 'sub-form', 'timeout' => 3000]);
}
?>
<div class="row">
    <div class="col-lg-2">
        <?= $form->field($model, 'condition[fromCountry]')->widget(Select2::class, [
            'data' => $countries,
            'theme' => Select2::THEME_DEFAULT,
            'pluginOptions' => [
                'allowClear' => true
            ],
            'options' => [
                'placeholder' => 'Выберите страну ...',
            ],
        ])->label('Все которые из страны') ?>
    </div>
    <div class="col-lg-2">
        <?= $form->field($model, 'condition[toCountry]')->widget(Select2::class, [
            'data' => $countries,
            'theme' => Select2::THEME_DEFAULT,
            'pluginOptions' => [
                'allowClear' => true
            ],
            'options' => [
                'placeholder' => 'Выберите страну ...',
            ],
        ])->label('Все которые в страну') ?>
    </div>
</div>
<?php
if ($ajax) {
    Pjax::end();
}
?>

