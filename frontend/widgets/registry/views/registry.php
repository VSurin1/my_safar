<?php

use frontend\widgets\CustomPhoneInput;
use common\models\CityType;
use yii\widgets\ActiveForm;
use frontend\models\form\SignupUserForm;
use frontend\models\form\SignupAgentForm;
use kartik\select2\Select2;
use common\models\City;
Use frontend\assets\RegisterAsset;
use yii\helpers\Url;

RegisterAsset::register($this);

/* @var $model SignupUserForm */
/* @var $agentModel SignupAgentForm */

$currentDomain = Yii::$app->request->hostName;
$codeCountry = ($currentDomain === 'sembekovaco.wts.online') ? 'KZ' : 'KG';
?>

<?= $this->render('/common/modal/messenger_qr_code') ?>

<div class="popupBack popup-form-registry">
    <div class="popup login-registration">
        <div class="popup-registration-body">
            <div class="popup-registration-img">
                <img src="<?= Url::to('@web/img/popup/login-photo.jpg') ?>">
            </div>
            <div class="popup-registration-info">
                <div class="popup__close">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z" fill="#0F0F0F"></path> </g></svg>
                </div>
                <div class="popup__title">
                    <?= Yii::t('app', 'Регистрация') ?>
                </div>
                <div class="popup__description">
                    <?= Yii::t('app', 'Получите весь спектр услуг') ?>
                </div>
                <div class="popup__form">
                    <div class="popup__form_chose">
                        <div class="chose__navigate" style="display:none;">
                            <div class="form_toggle">
                                <div class="form_toggle-item item-1">
                                    <input id="fid-1" type="radio" name="radio" value="on" checked>
                                    <label for="fid-1"><?= Yii::t('app', 'Я турист') ?></label>
                                </div>
                                <div class="form_toggle-item item-2">
                                    <input id="fid-2" type="radio" name="radio" value="off">
                                    <label for="fid-2"><?= Yii::t('app', 'Я агент') ?></label>
                                </div>
                            </div>
                        </div>
                        <div class="chose__block chose__block_user">
                            <?php $form = ActiveForm::begin([
                                'action' => ['site/signup'],
                                'id' => 'form-signup',
                                'enableAjaxValidation' => true,
                            ]); ?>
                                <div class="popup__union">
                                    <div class="popup__box">
                                        <div class="popup__block">
                                            <?= $form->field($model, 'first_name', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Имя')])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($model, 'last_name', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Фамилия')])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($model, 'password', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->passwordInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Придумайте пароль'), 'id' => 'password-field'])->label(false) ?>
                                            <div class="toggle-password-icon"></div>
                                        </div>

                                        <div class="popup__block" style="height: 48px;">
                                            <?= $form->field($model, 'city_id', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->widget(Select2::class, [
                                                'theme' => Select2::THEME_DEFAULT,
                                                'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
                                                'options' => ['placeholder' => Yii::t('app', 'Город пребывания'), 'class' => 'js-example-basic-single2'],
                                            ])->label(false); ?>
                                        </div>

                                        <div class="popup__block">
                                            <?= $form->field($model, 'telegram', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Telegram')])->label(false) ?>
                                        </div>

                                        <div class="popup__block user-checked-type-messenger d-none">
                                            <div class="form-group">
                                                <label style="color: #1c1c1c">Telegram</label>
                                                <input type="radio"
                                                    name="user_messenger"
                                                    checked
                                                    value="telegram"
                                                    style="height: 15px; width: 15px; min-width: 15px;"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="popup__box">
                                        <div class="popup__block">
                                            <?= $form->field($model, 'email', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => 'E-mail'])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($model, 'phone', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->widget(CustomPhoneInput::className(), [
                                                'jsOptions' => [
                                                    'initialCountry' => $codeCountry,
                                                    'preferredCountries' => [],
                                                    'separateDialCode' => true,
                                                ],
                                                'options' => [
                                                    'class' => 'form-control phone-user',
                                                    'style' => 'padding-left: 52px;',
                                                ],
                                            ])->label(false) ?>

                                            <?= $form->field($model, 'fullPhoneNumber', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->hiddenInput(['class' => 'full-phone-user'])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($model, "date_of_birth", [
                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                            ])->textInput([
                                                'placeholder' => Yii::t('app', 'Дата рождения'),
                                                'onfocus' => "(this.type='date')",
                                            ])->label(false) ?>
                                        </div>
                                        <div class="popup__block popup__block_photo">
                                            <div class="input-file-type">
                                                <div class="form-group">
                                                    <?= $form->field($model, 'img', [
                                                        'template' => '
                                                            {input}
                                                            <label for="file-user" class="btn-tertiary js-labelFile">
                                                                <i class="icon fa fa-check"></i>
                                                                <span class="js-fileName">' . Yii::t('app', 'Загрузить аватар') . '</span>
                                                            </label>
                                                        ',
                                                    ])->fileInput(['class' => 'input-file', 'id' => 'file-user'])->label(false) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($model, 'whats_app', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'WhatsApp')])->label(false) ?>
                                        </div>

                                        <div class="popup__block user-checked-type-messenger d-none">
                                            <div class="form-group">
                                                <label style="color: #1c1c1c">WhatsApp</label>
                                                <input type="radio"
                                                    name="user_messenger"
                                                    checked
                                                    value="whats_app"
                                                    style="height: 15px; width: 15px; min-width: 15px;"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="registry-form__agreements">
                                    <span class="registry-form__agreements-title">
                                        <?= Yii::t('app', 'Согласиться с') ?>
                                    </span>
                                    <div class="checkbox__personal-data-body">
                                        <div class="checkbox__personal-data-main">
                                            <input type="checkbox" id="checkbox__registry-personal-data" name="personal-data" />
                                            <label for="checkbox__registry-personal-data">
                                                <?= Yii::t('app', '<a href="#" class="btn-privacy-polucy btn__registry-for-personal-data">политикой конфиденциальности</a>') ?>
                                            </label>
                                        </div>
                                        <div class="checkbox__registry-personal-data-error"></div>
                                    </div>
                                    <div class="checkbox__offert-body">
                                        <div class="checkbox__offert-main">
                                            <input type="checkbox" id="checkbox__registry-offert" name="offert" />
                                            <label for="checkbox__registry-offert"><?= Yii::t('app', '<a href="#" class="btn-offerta btn__for-offert">офертой</a>') ?></label>
                                        </div>
                                        <div class="checkbox__offert-error"></div>
                                    </div>
                                    <div class="checkbox__rules-using-site-body">
                                        <div class="checkbox__rules-using-site-main">
                                            <input type="checkbox" id="checkbox__registry-rules-using-site" name="rules-using-site" style="width: 15px;" />
                                            <label for="checkbox__registry-rules-using-site"><?= Yii::t('app', '<a href="#" class="btn-rules-using-site btn__for-rules-using-site">правилами пользования сайта</a>') ?></label>
                                        </div>
                                        <div class="checkbox__rules-using-site-error"></div>
                                    </div>
                                </div>
                                <button class="btn__registry unique-hover-btn"><?= Yii::t('app', 'Зарегистрироваться') ?></button>
                            <?php ActiveForm::end(); ?>
                        </div>
                        <div class="chose__block chose__block_agent" data-name="agent-block">
                            <?php $form = ActiveForm::begin([
                                'action' => ['site/signup-agent'],
                                'id' => 'form-signup-agent',
                                'enableAjaxValidation' => true,
                            ]); ?>
                                <div class="popup__union">
                                    <div class="popup__box">
                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'legal_name', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Название компании')])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'password', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->passwordInput(['autocomplete' => 'off', 'placeholder' => Yii::t('app', 'Придумайте пароль'), 'id' => 'password-field'])->label(false); ?>
                                            <div class="toggle-password-icon"></div>
                                        </div>
                                        <div class="popup__block" style="height: 48px;">
                                            <?= $form->field($agentModel, 'city_id', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->widget(Select2::class, [
                                                'theme' => Select2::THEME_DEFAULT,
                                                'data' => City::getArrayForDropdown([CityType::TYPE_USER_AGENT]),
                                                'options' => ['placeholder' => Yii::t('app', 'Город'), 'class' => 'js-example-basic-single'],
                                            ])->label(false); ?>
                                        </div>

                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'telegram', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput([
                                                'autocomplete' => 'off',
                                                'placeholder' => Yii::t('app', 'Telegram'),
                                                'pattern' => '\d*',
                                                'inputmode' => 'numeric',
                                            ])->label(false) ?>
                                        </div>

                                        <div class="popup__block agent-checked-type-messenger d-none">
                                            <div class="form-group">
                                                <label for="" style="color: #1c1c1c">Telegram</label>
                                                <input
                                                        type="radio"
                                                        name="agent_messenger"
                                                        value="telegram"
                                                        style="height: 15px; width: 15px; min-width: 15px;"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="popup__box">
                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'email', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput(['autocomplete' => 'off', 'placeholder' => 'E-mail'])->label(false) ?>
                                        </div>
                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'phone', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->widget(CustomPhoneInput::className(), [
                                                'jsOptions' => [
                                                    'initialCountry' => $codeCountry,
                                                    'preferredCountries' => [],
                                                    'separateDialCode' => true,
                                                ],
                                                'options' => [
                                                    'class' => 'form-control phone-agent',
                                                    'style' => 'padding-left: 52px;',
                                                ],
                                            ])->label(false) ?>

                                            <?= $form->field($agentModel, 'fullPhoneNumber', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->hiddenInput(['class' => 'full-phone-agent'])->label(false) ?>
                                        </div>
                                        <!--                                <div class="popup__block">-->
        <!--                                    --><?php //= $form->field($agentModel, "date_of_birth", [
        //                                        'template' => "{input}\n<div class='error-text'>{error}</div>\n",
        //                                    ])->textInput([
        //                                        'placeholder' => 'Дата рождения',
        //                                        'onfocus' => "(this.type='date')",
        //                                    ])->label(false) ?>
        <!--                                </div>-->
                                        <div class="popup__block popup__block_photo">
                                            <div class="input-file-type">
                                                <div class="form-group">
                                                    <?= $form->field($agentModel, 'img', [
                                                        'template' => '
                                                            {input}
                                                            <label for="file-agent" class="btn-tertiary js-labelFile">
                                                                <i class="icon fa fa-check"></i>
                                                                <span class="js-fileName">' . Yii::t('app', 'Загрузить аватар') . '</span>
                                                            </label>
                                                        ',
                                                    ])->fileInput(['class' => 'input-file', 'id' => 'file-agent'])->label(false) ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="popup__block">
                                            <?= $form->field($agentModel, 'whats_app', [
                                                'template' => '{input}<div class="popup__error">{error}</div>',
                                            ])->textInput([
                                                'autocomplete' => 'off',
                                                'id' => 'signupagentform-whats_app',
                                                'placeholder' => Yii::t('app', 'WhatsApp'),
                                                'pattern' => '\d*',
                                                'inputmode' => 'numeric',
                                            ])->label(false) ?>
                                        </div>

                                        <div class="popup__block agent-checked-type-messenger d-none">
                                            <div class="form-group">
                                                <label style="color: #1c1c1c">WhatsApp</label>
                                                <input type="radio"
                                                    name="agent_messenger"
                                                    checked
                                                    value="whats_app"
                                                    style="height: 15px; width: 15px; min-width: 15px;"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?= $form->field($agentModel, 'gender')->hiddenInput(['value' => '1'])->label(false); ?>
                                <div class="checkbox__personal-data-body">
                                    <div class="checkbox__personal-data-main">
                                        <input type="checkbox" id="checkbox__registry-agent-personal-data" name="personal-data" />
                                        <label for="checkbox__registry-agent-personal-data">
                                            <?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn__registry-for-personal-data">политикой конфиденциальности</a>') ?>
                                        </label>
                                    </div>
                                    <div class="checkbox__registry-agent-personal-data-error"></div>
                                </div>
                                <div class="checkbox__offert-body">
                                    <div class="checkbox__offert-main">
                                        <input type="checkbox" id="checkbox__registry-agent-offert" name="offert" />
                                        <label for="checkbox__registry-agent-offert"><?= Yii::t('app', 'Cогласен с <a href="#" class="btn-offerta btn__for-offert">офертой</a>') ?></label>
                                    </div>
                                    <div class="checkbox__agent-offert-error"></div>
                                </div>
                                <div class="checkbox__rules-using-site-body">
                                    <div class="checkbox__rules-using-site-main" style="display: flex; align-items: center; justify-content: left;">
                                        <input type="checkbox" id="checkbox__registry-agent-rules-using-site" name="rules-using-site" style="width: 15px; margin-right: 3px;" />
                                        <label for="checkbox__registry-agent-rules-using-site"><?= Yii::t('app', 'Cогласен с <a href="#" class="btn-rules-using-site btn__for-rules-using-site">правилами пользования сайта</a>') ?></label>
                                    </div>
                                    <div class="checkbox__agent-rules-using-site-error"></div>
                                </div>
                                <button class="btn__registry unique-hover-btn"><?= Yii::t('app', 'Зарегистрироваться') ?></button>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                    <a href="javascript;" class="popup__link btn-open-popup-login"><?= Yii::t('app', 'Уже есть аккаунт?') ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    $this->registerJs("
        $(document).ready(function(){
            $('.toggle-password-icon').click(function(){
                let passwordField = $(this).closest('.popup__block').find('#password-field');
                let fieldType = passwordField.attr('type');

                if (fieldType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).addClass('show-password');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).removeClass('show-password');
                }
            });
        });
        
        $(document).ready(function() {
            $('.phone-agent').on('change keyup', function() {
                var dialCode = $('.phone-agent').intlTelInput('getSelectedCountryData').dialCode;
                var fullPhoneNumber = '+' + dialCode + $(this).val();
                $('.full-phone-agent').val(fullPhoneNumber);
            });
        });
        
        $(document).ready(function() {
            $('.phone-user').on('change keyup', function() {
                var dialCode = $('.phone-user').intlTelInput('getSelectedCountryData').dialCode;
                var fullPhoneNumber = '+' + dialCode + $(this).val();
                $('.full-phone-user').val(fullPhoneNumber);
            });
        });
");
?>