<?php
/* @var $this View */

/* @var $model UserSettingsForm */
/* @var $modelAgentContact common\models\AgentContact */

use common\models\City;
use frontend\assets\MessengerQrAsset;
use frontend\models\form\UserSettingsForm;
use kartik\date\DatePicker;
use kartik\form\ActiveForm;
use yii\bootstrap4\Html;
use yii\web\View;
use borales\extensions\phoneInput\PhoneInput;
use frontend\widgets\CustomPhoneInput;
use yii\helpers\ArrayHelper;

use frontend\assets\UserProfileSettingsAsset;

UserProfileSettingsAsset::register($this);
MessengerQrAsset::register($this);

$this->title = Yii::t('app', 'Профиль');
$this->params['modals'][] = $this->render('../layouts/mobile-modal/_user-sidebar');
?>

<?= $this->render('/common/modal/messenger_qr_code') ?>

<div class="page-body">
        <div class="container-fluid">
          <div class="page-header">
            <div class="row">
              <div class="col-sm-12">
                  <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>
              </div>
              <div class="col-sm-6">
                <h3><?= Yii::t('app', 'Ваш Профиль') ?></h3>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                  <li class="breadcrumb-item active"><?= Yii::t('app', 'Профиль') ?></li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <?php if (Yii::$app->user->identity) { ?>
            <?php if (Yii::$app->user->identity->isAgent()) { ?>
                <section class="content">
                    <div class="container-fluid">
                    <div class="edit-profile">
                        <div class="row">
                        <div class="col-xl-12">
                            <?php $form = ActiveForm::begin([
                                'id' => 'form-settings',
                                'enableAjaxValidation' => true,
                                'validationUrl' => ['settings-validate'],
                                'options' => ['class' => 'registration-tabs__form card'],
                                'fieldConfig' => [
                                    'options' => ['class' => 'registration-tabs__form-field'],
                                    'errorOptions' => [
                                        'tag' => 'span',
                                        'class' => 'error-text',
                                    ]
                                ],
                            ]); ?>
                            <div class="card-header pb-0">
                                <h4 class="card-title mb-0"><?= Yii::t('app', 'Редактирование профиля') ?></h4>
                                <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                <div class="col-sm-12 col-md-12 form-group form-group-photo">
                                    <label class="form-label"><?= Yii::t('app', 'Фото') ?></label>
                                    <div class="input-group">
                                    <div class="dropzone digits dz-clickable" id="userSettingsAvatar" action="/user/upload-image/"
                                            style="height: 150px;display: flex;align-items: center;cursor: pointer;width: 200px;margin: 0;">
                                            <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                            <h6><?= Yii::t('app', 'Добавьте фото сюда') ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Название компании') ?></label>
                                    <?= $form->field($modelAgentContact, 'legal_name', [
                                        'addon' => ['prepend' => ['content'=>'<i
                                        class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label">Email</label>
                                    <?= $form->field($model, 'email', [
                                        'addon' => ['prepend' => ['content'=>'@']]
                                    ])->textInput(['type' => 'email', 'autocomplete' => 'off', 'readonly' => true, 'class' => 'form-control'])->label(false) ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Номер телефона') ?></label>
                                    <?= $form->field($model, 'phone', [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>']]
                                    ])->widget(CustomPhoneInput::className(), [
                                        'jsOptions' => [
                                            'initialCountry' => 'KG',
                                            'preferredCountries' => [],
                                            'separateDialCode' => true,
                                        ]
                                    ])->label(false)->textInput(['readonly' => true]) ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Дата рождения') ?></label>
                                    <?= $form->field($model, "date_of_birth", [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-ui-user"></i>']]
                                    ])->textInput([
                                        'id' => 'datepicker-input',
                                        'placeholder' => Yii::t('app', 'дд.мм.гггг'),
                                        'autocomplete' => 'off',
                                        'value' => $model->date_of_birth ? date('d.m.Y', strtotime($model->date_of_birth)) : '',
                                        'disabled' => $model->date_of_birth ? true : false,
                                    ])->label(false) ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Банк') ?></label>
                                    <?= $form->field($model, 'bank', [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <label class="form-label"><?= Yii::t('app', 'Город пребывания') ?></label>
                                    <div class="input-group">
                                        <?= Html::activeDropDownList($model, 'city_id',
                                            ArrayHelper::map(City::find()->all(), 'id', 'title'), ['prompt' =>  Yii::t('app', 'Выберите город'), 'class' => 'js-example-basic-single col-sm-12']) ?>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'ID паспорта') ?></label>
                                    <?=
                                        $form->field($model, 'passport_id', [
                                            'addon' => [
                                                'prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'],
                                                'append' => '<span class="form-control-error-text"></span>'
                                            ]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])
                                            ->label(false)
                                    ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Telegram') ?></label>
                                    <?=
                                    $form->field($model, 'telegram', [
                                        'addon' => [
                                            'prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>'],
                                            'append' => '<span class="form-control-error-text"></span>'
                                        ]
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'pattern' => '\d*', 'inputmode' => 'numeric', 'placeholder' =>  Yii::t('app', 'Указать')])
                                        ->label(false)
                                    ?>

                                    <?= $form->field($model, 'telegram_old')->hiddenInput(['value' => $model->telegram])->label(false) ?>
                                    <?= $form->field($model, 'telegram_id')->hiddenInput()->label(false) ?>
                                </div>
                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'ИНН') ?></label>
                                    <?= $form->field($modelAgentContact, 'inn', [
                                        'addon' => ['prepend' => ['content'=>'<i
                                    class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                </div>

                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Whats app') ?></label>
                                    <?=
                                    $form->field($model, 'whats_app', [
                                        'addon' => [
                                            'prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>'],
                                            'append' => '<span class="form-control-error-text"></span>'
                                        ]
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'pattern' => '\d*', 'inputmode' => 'numeric', 'placeholder' =>  Yii::t('app', 'Указать')])
                                        ->label(false)
                                    ?>
                                </div>

                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Расчетный счет') ?></label>
                                    <?= $form->field($model, 'checking_account', [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                </div>

                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'Пароль') ?></label>
                                    <?= Html::passwordInput('disable-autocomplete', null, ['style' => 'position: absolute; top: -1000px; left: -1000px;']) ?>
                                    <?= $form->field($model, 'password', [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-ui-password"></i>']]
                                    ])->passwordInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Указать новый')])->label(false) ?>
                                </div>

                                <div class="col-sm-6 col-md-6 form-group">
                                    <label class="form-label"><?= Yii::t('app', 'БИК') ?></label>
                                    <?= $form->field($model, 'bik', [
                                        'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                    ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                </div>

                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" type="submit"><?= Yii::t('app', 'Обновить профиль') ?></button>
                            </div>
                            </form>
                            <?php ActiveForm::end(); ?>
                        </div>
                        </div>
                    </div>
                    </div>
                </section>
                <!-- Container-fluid Ends-->
            <?php } else { ?>
                <!-- Container-fluid starts-->
                <section class="content">
                    <div class="container-fluid">
                    <div class="edit-profile">
                        <div class="row">
                        <div class="col-xl-12">
                        <?php $form = ActiveForm::begin([
                            'id' => 'form-settings',
                            'enableAjaxValidation' => true,
                            'validationUrl' => ['settings-validate'],
                            'options' => ['class' => 'registration-tabs__form card'],
                            'fieldConfig' => [
                                'options' => ['class' => 'registration-tabs__form-field'],
                                'errorOptions' => [
                                    'tag' => 'span',
                                    'class' => 'error-text',
                                ]
                            ],
                        ]); ?>
                            <div class="card-header pb-0">
                                <h4 class="card-title mb-0"><?= Yii::t('app', 'Редактирование профиля') ?></h4>
                                <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 form-group form-group-photo">
                                        <label class="form-label"><?= Yii::t('app', 'Фото') ?></label>
                                        <div class="input-group">
                                            <div class="dropzone digits dz-clickable" id="userSettingsAvatar" action="/user/upload-image/"
                                                style="height: 150px;display: flex;align-items: center;cursor: pointer;width: 200px;margin: 0;">
                                                <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                                                    <h6><?= Yii::t('app', 'Добавьте фото сюда') ?></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-4 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Имя') ?></label>
                                        <?= $form->field($model, 'first_name', [
                                            'addon' => ['prepend' => ['content'=>'<i
                                            class="icofont icofont-pencil-alt-5"></i>']]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6  col-lg-4 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Фамилия') ?></label>
                                        <?= $form->field($model, 'last_name', [
                                            'addon' => ['prepend' => ['content'=>'<i
                                            class="icofont icofont-pencil-alt-5"></i>']]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-4 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Отчество') ?></label>
                                        <?= $form->field($model, 'middle_name', [
                                            'addon' => ['prepend' => ['content'=>'<i
                                            class="icofont icofont-pencil-alt-5"></i>']]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Банк') ?></label>
                                        <?= $form->field($model, 'bank', [
                                            'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 form-group">
                                        <label class="form-label">Email</label>
                                            <?= $form->field($model, 'email', [
                                                'addon' => ['prepend' => ['content'=>'@']]
                                            ])->textInput(['type' => 'email', 'autocomplete' => 'off', 'readonly' => true, 'class' => 'form-control'])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'ID паспорта') ?></label>
                                        <?=
                                        $form->field($model, 'passport_id', [
                                            'addon' => [
                                                'prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'],
                                                'append' => '<span class="form-control-error-text"></span>'
                                            ]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])
                                            ->label(false)
                                        ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Номер телефона') ?></label>
                                            <?= $form->field($model, 'phone', [
                                                'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>']]
                                            ])->widget(CustomPhoneInput::className(), [
                                                'jsOptions' => [
                                                    'initialCountry' => 'KG',
                                                    'preferredCountries' => [],
                                                    'separateDialCode' => true,
                                                ]
                                            ])->label(false)->textInput(['readonly' => true]) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'ИНН') ?></label>
                                        <?=
                                        $form->field($model, 'inn', [
                                            'addon' => [
                                                'prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'],
                                                'append' => '<span class="form-control-error-text"></span>'
                                            ]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])
                                            ->label(false)
                                        ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Дата рождения') ?></label>
                                        <?= $form->field($model, "date_of_birth", [
                                            'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-ui-user"></i>']]
                                        ])->textInput([
                                            'id' => 'datepicker-input',
                                            'placeholder' => Yii::t('app', 'дд.мм.гггг'),
                                            'autocomplete' => 'off',
                                            'value' => $model->date_of_birth ? date('d.m.Y', strtotime($model->date_of_birth)) : '',
                                            'disabled' => $model->date_of_birth ? true : false,
                                        ])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Расчетный счет') ?></label>
                                        <?= $form->field($model, 'checking_account', [
                                            'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Telegram') ?></label>
                                        <?=
                                        $form->field($model, 'telegram', [
                                            'addon' => [
                                                'prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>'],
                                                'append' => '<span class="form-control-error-text"></span>'
                                            ]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'pattern' => '\d*', 'inputmode' => 'numeric', 'placeholder' =>  Yii::t('app', 'Указать')])
                                            ->label(false)
                                        ?>

                                        <?= $form->field($model, 'telegram_old')->hiddenInput(['value' => $model->telegram])->label(false) ?>
                                        <?= $form->field($model, 'telegram_id')->hiddenInput()->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'БИК') ?></label>
                                        <?= $form->field($model, 'bik', [
                                            'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-pencil-alt-5"></i>'], 'append' => '<span class="form-control-error-text"></span>']
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'placeholder' =>  Yii::t('app', 'Указать')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Whats app') ?></label>
                                        <?=
                                        $form->field($model, 'whats_app', [
                                            'addon' => [
                                                'prepend' => ['content'=>'<i class="icofont icofont-iphone"></i>'],
                                                'append' => '<span class="form-control-error-text"></span>'
                                            ]
                                        ])->textInput(['autocomplete' => 'off', 'class' => 'form-control', 'pattern' => '\d*', 'inputmode' => 'numeric', 'placeholder' =>  Yii::t('app', 'Указать')])
                                            ->label(false)
                                        ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 form-group">
                                        <label class="form-label"><?= Yii::t('app', 'Пароль') ?></label>
                                        <?= Html::passwordInput('disable-autocomplete', null, ['style' => 'position: absolute; top: -1000px; left: -1000px;']) ?>
                                        <?= $form->field($model, 'password', [
                                                'addon' => ['prepend' => ['content'=>'<i class="icofont icofont-ui-password"></i>']]
                                            ])->passwordInput(['autocomplete' => 'off', 'placeholder' =>  Yii::t('app', 'Указать новый')])->label(false) ?>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <label class="form-label"><?= Yii::t('app', 'Город пребывания') ?></label>
                                        <div class="input-group">
                                            <?= Html::activeDropDownList($model, 'city_id',
                                                ArrayHelper::map(City::find()->all(), 'id', 'title'), ['prompt' =>  Yii::t('app', 'Выберите город'), 'class' => 'js-example-basic-single col-sm-12']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" type="submit"><?= Yii::t('app', 'Обновить профиль') ?></button>
                            </div>
                            <?php ActiveForm::end(); ?>
                        </div>
                        </div>
                    </div>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>


<?php $this->registerJs("
    var dropzone=null;

    $(document).ready(function () {
        Dropzone.autoDiscover = false;
        dropzone=$('#singleFileUpload').dropzone({
            url: '/api/works/upload',
            acceptedFiles: 'image/*,video/*',
            autoProcessQueue: false,
            createImageThumbnails: true,
            addRemoveLinks: true
        });
    });

    function submitForm() {
        dropzone.processQueue();
        return false;
    }
    
    $('#datepicker-input').datepicker({
        format: 'dd.mm.yyyy',
        autoclose: true,
        language: currentLang
    });
", \yii\web\View::POS_READY); ?>

<style>
    .field-usersettingsform-email .input-group .input-group-prepend span {
        padding: 0.1rem 0.75rem;
    }
    .error-text {
        display: block !important;
    }
    .form-control[readonly] {
        background-color: #fff;
    }
    .field-usersettingsform-phone {
        position: relative;
        z-index: 3;
    }
    .field-usersettingsform-phone .input-group {
        flex-wrap: nowrap;
    }
    .iti {
        width:100%;
    }
    #datepicker-input:disabled {
        background-color: #fff;
    }
</style>