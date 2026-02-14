<?php
/* @var $this View */

/* @var $model SignupAgentForm */

use common\models\City;
use common\models\UserDetail;
use frontend\helpers\ActiveField;
use frontend\models\form\SignupAgentForm;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\web\View;
use borales\extensions\phoneInput\PhoneInput;

?>

<?php $form = ActiveForm::begin([
    'id' => 'form-signup-agent',
    'options' => [
        'class' => 'registration-tabs__form',
    ],
    'errorCssClass' => 'error',
    'fieldConfig' => [
        'options' => ['class' => 'registration-tabs__form-field'],
        'errorOptions' => [
            'tag' => 'span',
            'class' => 'error-text',
        ]
    ],
    'action' => ['site/signup-agent'],
]); ?>

    <div id="step-carousel" class="carousel slide mt-5" data-interval="false" data-keyboard="false" data-touch="false">
        <div class="carousel-inner">
            <div id="step-0-block" class="carousel-item active">
                <div class="row">
                    <div class="col-lg-5">
                        <?= $form->field($model, 'inn')->textInput(['autocomplete' => 'off', 'placeholder' => 'ИНН'])->label(false) ?>
                    </div>
                    <div class="col-lg-5 offset-lg-2">
                        <?= $form->field($model, 'legal_name')->textInput(['autocomplete' => 'off', 'placeholder' => 'Юридическое название'])->label(false) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5 offset-lg-2">
                        <?= $form->field($model, 'legal_address')->textInput(['autocomplete' => 'off', 'placeholder' => 'Юридический адрес'])->label(false) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <?= $form->field($model, 'phone')->widget(PhoneInput::className(), [
                            'jsOptions' => [
                                'preferredCountries' => [],
                            ]
                        ])->label(false) ?>
                    </div>
                    <div class="col-lg-5 offset-lg-2">
                        <?= $form->field($model, 'full_name_head')->textInput(['autocomplete' => 'off', 'placeholder' => 'ФИО руководителя'])->label(false) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5 profile-img">
                        <?= $form->field($model, 'img')->fileInput()->label('Фото') ?>
                    </div>
                </div>
            </div>
            <div id="step-1-block" class="carousel-item">
                <?= $form->field($model, 'gender')->radioList(UserDetail::getGenders(), [
                    'class' => 'row mb-3',
                    'item' => ActiveField::getFormatterForRadioList(['class' => 'col-lg-2 text-left']),
                    'inline' => true,
                ])->label(false); ?>
                <div class="row">
                    <div class="col-lg-5">
                        <?= $form->field($model, 'username')->textInput(['autocomplete' => 'off', 'placeholder' => 'Логин'])->label(false) ?>
                    </div>
                    <div class="col-lg-5 offset-lg-2">
                        <?= $form->field($model, 'email')->textInput(['autocomplete' => 'off', 'placeholder' => 'E-mail'])->label(false) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'off', 'placeholder' => 'Пароль'])->label(false); ?>
                    </div>
                    <div class="col-lg-5 offset-lg-2">
                        <?= $form->field($model, 'city_id')->widget(Select2::class, [
                            'theme' => Select2::THEME_DEFAULT,
                            'data' => City::getArrayForDropdown(),
                            'options' => ['placeholder' => 'Город'],
                        ])->label(false); ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Повторите пароль'])->label(false); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="registration-tabs__next row">
        <div class="col-lg-4 d-flex align-items-center justify-content-lg-start justify-content-center mb-3 mb-lg-0"><a
                    class="prev d-none" href="#">Предыдущий шаг</a></div>
        <div class="col-lg-4 d-flex align-items-center justify-content-center mb-3 mb-lg-0">
            <div class="registration-tabs__next d-flex justify-content-center">
                <button type="submit" class="d-none btn btn-success" style="width: 300px">Зарегистрироваться</button>
            </div>
        </div>
        <div class="col-lg-4 d-flex align-items-center justify-content-lg-end justify-content-center"><a class="next"
                                                                                                         href="#">Cледующий
                шаг</a></div>
    </div>


<?php ActiveForm::end(); ?>

<style>
   .select2-container{
        width: 275px !important;
    }
   #signupuserform-gender {
       margin-bottom: 36px;
   }
   .invalid-feedback {
       display: block;
       position: absolute;
       top: 33px;
       right: 8px;
   }
   .profile-img {
       margin-top: -23px;
   }
   .profile-img label {
       font-size: 1rem;
       font-weight: 400 !important;
       line-height: 1.5;
       color: #495057;
   }

   @media (max-width: 767px) {
       .select2-container {
           width: 100% !important;
           margin-bottom: 25px;
       }
       .field-signupagentform-img {
           margin-top: 25px;
       }
   }
</style>
