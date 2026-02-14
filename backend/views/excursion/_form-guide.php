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
                    <?= $form->field($model, 'guide_name')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'guide_title')->textInput(['maxlength' => true]) ?>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Аватар туроператора
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'guide_avatar')->fileInput(['accept' => 'image/*'])->label(false) ?>
                            <?php if ($model->guide_avatar) { ?>
                                <img src="<?= $model->getGuideAvatarLink() ?>" style="height: 50px">
                                <?= Html::a(
                                    'Удалить',
                                    ['excursion/delete-avatar-file', 'id' => $model->id],
                                    [
                                        'class' => 'text-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                                    ]
                                ) ?>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Описание
                        </div>
                        <div class="panel-body">
                            <?= $form->field($model, 'guide_description')->label(false)->widget(CKEditor::class, [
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