<?php

use partners\frontend\models\User;
use partners\frontend\models\rbac\RBAC;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use common\models\Country;

/* @var $model User */
?>

<?php $form = ActiveForm::begin(); ?>
    <div class="form-body mt-4">
        <div class="mb-3">
            <?= $form->field($model, 'name', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'lastname', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'email', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'phone', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'country_id')->widget(Select2::class, [
                'data' => Country::getArrayForDropdown([], false),
                'theme' => Select2::THEME_DEFAULT,
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ])->label('Страна') ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'address', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'password', ['labelOptions' => ['class' => 'form-label']])->passwordInput(['autofocus' => true]) ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'memberRole')->hiddenInput(['value' => RBAC::ROLE_MANAGER])->label(false) ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success btn-submit submit-btn-style-1']) ?>
        </div>
    </div>
<?php ActiveForm::end(); ?>

<script>
    $(document).ready(function() {
        $('.btn-submit').on('click', function() {
            if (!$(this).val()) {
                alert('Пожалуйста, выберите роль');
            }
        });
    });
</script>