<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;
use kartik\select2\Select2;
use yii\web\View;

$this->registerCssFile('@web/css/template_first/datepicker/datepicker.min.css');
$this->registerJsFile('@web/js/template_first/datepicker/datepicker-full.min.js');
$this->registerJsFile('@web/js/template_first/datepicker/language.js');
?>

<div class="modal d-flex" id="modal-form-<?= $touristId ?>">
    <div class="modal-dialog modal-lg"  style="width: 600px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?= Yii::t('app', 'Добавить документ') ?></h4>
                <button type="button" class="btn-close btn-close-modal-add-documents-form" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data', 'id' => 'form__add-documents-tourist', 'data-tourist-id' => $touristId],
                ]); ?>

                    <?= $form->field($modelTourist, 'passport_number')->textInput() ?>

                    <?= $form->field($modelTourist, 'passportFile')->fileInput() ?>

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

                    <?= $form->field($modelTourist, "passport_validity_period", [
                        'template' => "<div class='label-date'>".  Yii::t('app', 'Срок окончания паспорта') ."</div>{input}\n<div class='error-text'>{error}</div>\n",
                    ])->textInput([
                        'placeholder' =>  Yii::t('app', 'ДД.ММ.ГГГГ'),
                        'class' => 'date-input',
                        'autocomplete' => 'off',
                        'value' => ''
                    ])->label(true) ?>

                    <?= $form->field($modelTourist, 'passport_scan')->hiddenInput(['value' => '-'])->label(false) ?>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success" style="margin-left: auto;display: block;margin-top: -12px;margin-bottom: 15px;"><?= Yii::t('app', 'Добавить') ?></button>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<style>
    #ordertourist-passportfile {
        display: block;
    }

    .label-date {
        font-weight: 600;
        margin-bottom: 5px;
    }
</style>

<?php
$this->registerJs('
    if (typeof datepickerElements === "undefined") {
        function initializeDatepicker(inputElement) {
          return new Datepicker(inputElement, {
            autohide: true,
            startView: 2,
            format: "dd.mm.yyyy",
            language: currentLang,
          });
        }
        const datepickerElements = document.querySelectorAll("input.date-input");

        datepickerElements.forEach(function (elem) {
          initializeDatepicker(elem);
        });
        
    }
        
   ', View::POS_READY);
?>