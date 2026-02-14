<?php

use common\models\Country;
use common\models\Excursion;
use common\models\Hotel;
use common\models\Package;
use common\models\TourCore;
use common\models\TransferType;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\City;
use kidzen\dynamicform\DynamicFormWidget;
use mihaildev\ckeditor\CKEditor;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $form kartik\form\ActiveForm */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                    <?= $form->field($model, 'sub_title')->textInput(['maxlength' => true]) ?>

                    <?= $form->field($model, 'category')->widget(Select2::class, [
                        'data' => Excursion::getCategories(),
                        'theme' => Select2::THEME_DEFAULT,
                        'hideSearch' => true,
                    ]) ?>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Основная картинка
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'image')->fileInput(['accept' => 'image/*'])->label(false) ?>

                            <?php if ($model->image) { ?>
                                <img src="<?= $model->getImageLink() ?>" style="height: 150px">
                                <?= Html::a(
                                    'Удалить',
                                    ['excursion/delete-image-file', 'id' => $model->id],
                                    [
                                        'class' => 'text-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                                    ]
                                ) ?>
                            <?php } ?>
                        </div>
                    </div>


                    <?= $form->field($model, 'short_description')->textInput(['maxlength' => true]) ?>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Описание
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'description')->label(false)->widget(CKEditor::class, [
                                'editorOptions' => [
                                    'preset' => 'custom',
                                    'toolbarGroups' => [
                                        ['name' => 'clipboard', 'groups' => ['mode', 'undo']],
                                        ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                        ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                        ['name' => 'links'],
                                        ['name' => 'others'],
                                    ],
                                    'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                                ]
                            ]) ?>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Организационные детали
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'organizational_details')->label(false)->widget(CKEditor::class, [
                                'editorOptions' => [
                                    'preset' => 'custom',
                                    'toolbarGroups' => [
                                        ['name' => 'clipboard', 'groups' => ['mode', 'undo']],
                                        ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                        ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                        ['name' => 'links'],
                                        ['name' => 'others'],
                                    ],
                                    'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                                ]
                            ]) ?>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Место встречи
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'meeting_place')->label(false)->widget(CKEditor::class, [
                                'editorOptions' => [
                                    'preset' => 'custom',
                                    'toolbarGroups' => [
                                        ['name' => 'clipboard', 'groups' => ['mode', 'undo']],
                                        ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                        ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                        ['name' => 'links'],
                                        ['name' => 'others'],
                                    ],
                                    'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                                ]
                            ]) ?>
                        </div>
                    </div>

                    <?= $form->field($model, 'country_id')->widget(Select2::class, [
                        'theme' => Select2::THEME_DEFAULT,
                        'data' => $countries,
                        'options' => ['placeholder' => 'Выберите страну...'],
                    ]); ?>

                    <?= $form->field($model, 'city_id')->widget(Select2::class, [
                        'theme' => Select2::THEME_DEFAULT,
                        'data' => $cities,
                        'options' => ['placeholder' => 'Выберете город...'],
                    ]); ?>


                    <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        .s2-togall-button.s2-togall-select,
        .s2-togall-button.s2-togall-unselect,
        #select2-tourcorecityfrom-city_id-results li:first-child,
        #select2-tourcorecityto-city_id-results li:first-child {
            display: none;
        }
    </style>

<?php

$js = <<<JS
    // fix bug
    $('body').on('depdrop:change', '.remove-disabled', function() {
        $(this).removeAttr('disabled');
    });
JS;

$this->registerJs($js);