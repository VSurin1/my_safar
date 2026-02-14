<?php

use common\models\OrderTourist;
use kartik\form\ActiveForm;
use kartik\select2\Select2;

/* @var int $touristId */
/* @var OrderTourist $modelTourist */
?>

<div class="modal d-flex modal-edit_tourist" id="modal-edit_tourist-<?= $touristId ?>">
    <div class="modal-dialog modal-lg"  style="width: 600px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?= Yii::t('app', 'Редактировать туриста') ?></h4>
                <button type="button" class="btn-close btn-close-modal-edit-tourist-form" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data', 'id' => 'form__edit-tourist', 'data-tourist-id' => $touristId],
                ]); ?>

                    <div class="row">
                        <div class="col-6">
                            <label class="has-star" for="ordertourist-person_category">
                                <?= Yii::t('app', 'Тип документа') ?>
                            </label>
                            <?= $form->field($modelTourist, "person_category", [
                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                            ])->widget(Select2::class, [
                                'theme' => Select2::THEME_KRAJEE_BS5,
                                'data' => OrderTourist::getPersonCategoryList(),
                                'options' => [
                                    'placeholder' =>  Yii::t('app', 'Тип документа'),
                                    'class' => 'js-example-basic-single',
                                ],
                                'pluginOptions' => [
                                    'tags' => true,
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="col-6">
                            <label class="has-star" for="ordertourist-gender">
                                <?= Yii::t('app', 'Пол') ?>
                            </label>
                            <?= $form->field($modelTourist, "gender", [
                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                            ])->widget(Select2::class, [
                                'theme' => Select2::THEME_KRAJEE_BS5,
                                'data' => ['1' => Yii::t('app', 'Мужской'), '2' => Yii::t('app', 'Женский')],
                                'options' => [
                                    'placeholder' =>  Yii::t('app', 'Тип документа'),
                                    'class' => 'js-example-basic-single',
                                ],
                                'pluginOptions' => [
                                    'tags' => true,
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'last_name')->textInput() ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'first_name')->textInput() ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'date_of_birth')->input('date', [
                                'class' => 'form-control',
                                'min' => '1900-01-01',
                                'max' => date('Y-m-d')
                            ]) ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'email')->textInput() ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'phone')->textInput() ?>
                        </div>
                        <div class="col-6">
                            <label class="has-star" for="ordertourist-gender">
                                <?= Yii::t('app', 'Гражданство') ?>
                            </label>
                            <?= $form->field($modelTourist, "nationality", [
                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                            ])->widget(Select2::class, [
                                'theme' => Select2::THEME_KRAJEE_BS5,
                                'data' => $allCountries,
                                'options' => [
                                    'placeholder' =>  Yii::t('app', 'Гражданство'),
                                    'class' => 'js-example-basic-single',
                                ],
                                'pluginOptions' => [
                                    'tags' => true,
                                ],
                            ])->label(false) ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'passport_number')->textInput() ?>
                        </div>
                        <div class="col-6">
                            <label class="has-star" for="ordertourist-gender">
                                <?= Yii::t('app', 'Срок окончания паспорта') ?>
                            </label>
                            <?= $form->field($modelTourist, "passport_validity_period", [
                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                            ])->textInput([
                                'type' => 'date',
                                'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                                'class' => 'date-input',
                                'autocomplete' => 'off',
                                'value' => ''
                            ])->label('') ?>
                        </div>
                        <div class="col-6">
                            <?= $form->field($modelTourist, 'passportFile')->fileInput() ?>

                            <?php if (!empty($modelTourist->passport_scan)) { ?>
                                <a href="<?= Yii::$app->params['passport_site_url'].'/uploads/passports/'.$modelTourist->order_id .'/'.$modelTourist->passport_scan ?>" class='btn btn-success' target="_blank"><?= Yii::t('app', 'Посмотреть') ?></a>
                            <?php } ?>
                        </div>
                        <div class="col-6">
                            <label class="has-star" for="ordertourist-gender">
                                <?= Yii::t('app', 'Тип документа') ?>
                            </label>
                            <?= $form->field($modelTourist, "type_of_document", [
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

                    <div class="form-group">
                        <button type="submit" class="btn btn-success" style="margin-left: auto;display: block;margin-top: -12px;margin-bottom: 15px;"><?= Yii::t('app', 'Редактировать') ?></button>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-edit_tourist .select2-container .select2-selection--single {
        height: 35px !important;
    }
    .modal-edit_tourist #ordertourist-passportfile {
        max-width: 250px;
    }
</style>