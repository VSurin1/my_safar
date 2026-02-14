<?php

use common\models\City;
use common\models\CityType;
use kartik\form\ActiveForm; 
use kartik\select2\Select2;
use borales\extensions\phoneInput\PhoneInput;
use frontend\widgets\CustomPhoneInput;
use yii\helpers\Url;
use yii\helpers\Html;
use frontend\models\form\CreateSubAgentForm;

/* @var $model CreateSubAgentForm */
?>


<?php $form = ActiveForm::begin([
    'action' => ['sub-agents/create'],
    'id' => 'sub-agent-form-add-user',
    'enableAjaxValidation' => true,
    'validationUrl' => Url::toRoute('sub-agents/validate-create-form/'),
]); ?>
    <div class="row g-2">
        <div class="mb-3 col-md-12 mt-0">
            <div class="row">
                <div class="col-sm-4">
                    <?= $form->field($model, 'first_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Имя')])->label(Yii::t('app', 'Имя')) ?>
                </div>
                <div class="col-sm-4">
                    <?= $form->field($model, 'last_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Фамилия')])->label(Yii::t('app', 'Фамилия')) ?>
                </div>
                <div class="col-sm-4">
                    <?= $form->field($model, 'middle_name')->textInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Отчество')])->label(Yii::t('app', 'Отчество')) ?>
                </div>
            </div>
        </div>
        <div class="mb-3 col-md-12 mt-0">
            <div class="row">
                <div class="col-sm-4">
                    <?= $form->field($model, 'email')->textInput(['autocomplete' => 'off', 'placeholder' => 'Email']) ?>
                </div>
                <div class="col-sm-4">
                    <?= $form->field($model, 'phone')->widget(CustomPhoneInput::className(), [
                        'jsOptions' => [
                            'initialCountry' => 'KG',
                            'preferredCountries' => [],
                            'separateDialCode' => true,
                        ],
                    ])->label(Yii::t('app', 'Телефон')) ?>
                </div>
                <div class="col-sm-4">
                    <?= $form->field($model, 'city_id', [
                        'template' => '{label}{input}<div class="popup__error">{error}</div>',
                    ])->widget(Select2::class, [
                        'theme' => Select2::THEME_DEFAULT,
                        'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
                        'options' => ['placeholder' =>  Yii::t('app', 'Город')],
                    ])->label(Yii::t('app', 'Город')) ?>
                </div>
            </div>
        </div>
    </div>

    <?= Html::submitButton(Yii::t('app', 'Добавить'), ['class' => 'btn btn-primary']) ?>
    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal"><?= Yii::t('app', 'Закрыть') ?></button>

<?php ActiveForm::end(); ?>