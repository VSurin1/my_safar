<?php

use common\models\avia\AviaTicketOrderTourist;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use frontend\widgets\CustomPhoneInput;

/* @var $modelAviaTicketOrderTourists AviaTicketOrderTourist[] */
/* @var $form ActiveForm */
?>

<?php foreach ($modelAviaTicketOrderTourists as $key => $modelAviaTicketOrderTourist) { ?>
    <?php $classContainer = ($key == 0) ? 'first__tourist' : 'other__tourist'; ?>
    <div class="basket__form-container <?= $classContainer ?> ">
        <div class="basket__form-tourist-title">
            <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
        </div>
        <div class="basket__form-tourist-body">
            <div class="basket__form-left">
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        MR/MRS/CHD/INF
                    </div>
                    <div class="form__block-person-select form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]person_category", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->widget(Select2::class, [
                            'theme' => Select2::THEME_KRAJEE_BS5,
                            'data' => ['MR' => 'MR', 'MRS' => 'MRS', 'CHD' => 'CHD', 'INF' => 'INF'],
                            'options' => [
                                'placeholder' =>  Yii::t('app', 'Указать'),
                                'class' => 'js-example-basic-single',
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                            ],
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Пол') ?>
                    </div>
                    <div class="form__block-gender-checkboxs form__block-input">
                        <div class="form__block-gender-checkbox form-group">
                            <input type="radio" name="AviaTicketOrderTourist[<?= $key ?>][gender]" id="gender-man-<?= $key ?>" value="1" class="gender__custom-checkbox gender__man-checkbox" />
                            <label for="gender-man-<?= $key ?>" class="gender__custom-label">
                                <span></span><?= Yii::t('app', 'Муж') ?>
                            </label>
                        </div>
                        <div class="form__block-gender-checkbox form-group">
                            <input type="radio" name="AviaTicketOrderTourist[<?= $key ?>][gender]" id="gender-woman-<?= $key ?>" value="2" class="gender__custom-checkbox gender__woman-checkbox" />
                            <label for="gender-woman-<?= $key ?>" class="gender__custom-label">
                                <span></span><?= Yii::t('app', 'Жен') ?>
                            </label>
                        </div>
                        <div class="gender-checkbox__error"></div>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Фамилия по-латински') ?>
                    </div>
                    <div class="form__block-surname-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]last_name", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Имя по-латински') ?>
                    </div>
                    <div class="form__block-name-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]first_name", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Дата рождения') ?>
                    </div>
                    <div class="form__block-birthday-input form__block-input form__block-input-date">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]date_of_birth", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                            'class' => 'date-input',
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_71_244)">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_71_244">
                                    <rect width="16" height="16" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        E-Mail
                    </div>
                    <div class="form__block-email-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]email", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' => 'E-Mail',
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Мобильный телефон') ?>
                    </div>
                    <div class="form__block-phone-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]phone", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->widget(CustomPhoneInput::className(), [
                            'jsOptions' => [
                                'initialCountry' => 'KG',
                                'preferredCountries' => [],
                                'separateDialCode' => true,
                            ],
                            'options' => [
                                'style' => 'padding-left: 52px;',
                                'value' => Yii::$app->user->identity->userDetail->phone,
                            ],
                        ])->label(false) ?>
                    </div>
                </div>
            </div>
            <div class="basket__form-right">
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Гражданство') ?>
                    </div>
                    <div class="form__block-nationality-select form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]nationality", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->widget(Select2::class, [
                            'theme' => Select2::THEME_KRAJEE_BS5,
                            'data' => \common\models\Country::getArrayForDropdown(),
                            'options' => [
                                'placeholder' =>  Yii::t('app', 'Указать гражданство'),
                                'class' => 'js-example-basic-single',
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                            ],
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Тип документа') ?>
                    </div>
                    <div class="form__block-type-document-select form__block-input">
                        <div class="hidden__type-document" style="display: none">
                            <?= Select2::widget([
                                'theme' => Select2::THEME_KRAJEE_BS5,
                                'name' => 'type',
                                'data' => [
                                    '0' =>  Yii::t('app', 'Тип документа'),
                                    '1' =>  Yii::t('app', 'Паспорт'),
                                ],
                                'options' => ['placeholder' =>  Yii::t('app', 'Тип документа')],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                    'disabled' => true,
                                ],
                            ]); ?>
                        </div>
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]type_of_document", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->widget(Select2::class, [
                            'theme' => Select2::THEME_KRAJEE_BS5,
                            'data' => [1 =>  Yii::t('app', 'Паспорт')],
                            'options' => [
                                'placeholder' =>  Yii::t('app', 'Тип документа'),
                                'class' => 'js-example-basic-single',
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                            ],
                        ])->label(false) ?>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Серия документа') ?>
                    </div>
                    <div class="form__block-series-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]passport_series", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'Серия документа'),
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                        <input type="text" class="hidden__series-passport" disabled style="display: none" placeholder="<?= Yii::t('app', 'Серия документа') ?>">
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Номер документа') ?>
                    </div>
                    <div class="form__block-number-document-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]passport_number", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'Номер документа'),
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                        <input type="text" class="hidden__number-passport" disabled style="display: none" placeholder="<?= Yii::t('app', 'Номер документа') ?>">
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Действителен до') ?>
                    </div>
                    <div class="form__block-valid-passport-input form__block-input form__block-input-date">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]passport_validity_period", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                            'class' => 'basket__passport-validity-period date-input',
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                        <input type="text" placeholder="<?= Yii::t('app', 'ДД.ММ.ГГГГ') ?>" class="hidden__valid-passport" disabled style="display: none">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_71_244)">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_71_244">
                                    <rect width="16" height="16" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Документ выдан') ?>
                    </div>
                    <div class="form__block-issued-passport-input form__block-input form__block-input-date">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]passport_date_issue", [
                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                        ])->textInput([
                            'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                            'class' => 'date-input',
                            'autocomplete' => 'off',
                        ])->label(false) ?>
                        <input type="text" placeholder="<?= Yii::t('app', 'ДД.ММ.ГГГГ') ?>" disabled class="hidden__issued-passport" style="display: none">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_71_244)">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.18619 2.17406H4.37753V0.96875C4.37753 0.796625 4.51791 0.65625 4.69003 0.65625H5.39441C5.56653 0.65625 5.70691 0.796625 5.70691 0.96875V2.17406H10.2931V0.96875C10.2931 0.796625 10.4335 0.65625 10.6056 0.65625H11.31C11.4821 0.65625 11.6225 0.796625 11.6225 0.96875V2.17406H13.8138C14.6565 2.17406 15.3438 2.86134 15.3438 3.704V4.68428H0.65625V3.704C0.65625 2.86134 1.34353 2.17406 2.18619 2.17406ZM15.3438 5.43431V13.8138C15.3438 14.6565 14.6565 15.3438 13.8138 15.3438H2.18619C1.34353 15.3438 0.65625 14.6565 0.65625 13.8138V5.43431H15.3438ZM3.10241 7.26297V9.16081H5.00022V7.26297H3.10241ZM3.10241 11.2423V13.1401H5.00022V11.2423H3.10241ZM10.9998 11.2423V13.1401H12.8976V11.2423H10.9998ZM7.05109 11.2423V13.1401H8.94891V11.2423H7.05109ZM10.9998 7.26297V9.16081H12.8976V7.26297H10.9998ZM7.05109 7.26297V9.16081H8.94891V7.26297H7.05109Z" fill="var(--svg-color)"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_71_244">
                                    <rect width="16" height="16" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                </div>
                <div class="basket__form-tourist">
                    <div class="form__block-field-title">
                        <?= Yii::t('app', 'Скан паспорта') ?>
                    </div>
                    <div class="form__block-scan-passport-input form__block-file-input form__block-input">
                        <?= $form->field($modelAviaTicketOrderTourist, "[$key]passportFile", [
                            'template' => '
                                <div class="input-file-type">
                                    {input}
                                    <label for="aviaticketordertourist-'.$key.'-passportfile" class="btn-tertiary js-labelFile scan-passport__input-label">
                                        <i class="fas fa-paperclip"></i>
                                        <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                    </label>
                                </div>
                                <div class="error__file-input">{error}</div>
                                <div class="success__file-input"></div>
                               
                            ',
                        ])->fileInput([
                            'class' => 'input-file basket-input-file'
                        ])->label(false) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>