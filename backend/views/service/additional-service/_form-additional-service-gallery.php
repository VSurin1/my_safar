<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $model \common\models\service\AdditionalService */
/* @var $form kartik\form\ActiveForm */
/* @var $additionalServiceGallery \common\models\service\AdditionalServiceGallery[] */
?>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_additional_service_gallery',
            'widgetBody' => '.additional_service_gallery-body',
            'widgetItem' => '.additional_service_gallery-item',
            'min' => 0,
            'insertButton' => '.add-additional_service_gallery-item',
            'deleteButton' => '.remove-additional_service_gallery-item',
            'model' => $additionalServiceGallery[0],
            'formId' => 'additional-service-form',
            'formFields' => [
                'src',
                'additional_service_id'
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Слайдер
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-additional_service_gallery-item">+</div>
                </div>
            </div>
            <div class="panel-body additional_service_gallery-body">
                <?php foreach ($additionalServiceGallery as $i => $item): ?>
                    <div class="col-lg-6 additional_service_gallery-item" style="margin-bottom: 20px">
                        <?= $form->field($item, "[{$i}]src")->fileInput(['accept' => 'image/*'])->label(false) ?>

                        <?= $form->field($item, "[{$i}]id")->hiddenInput()->label(false) ?>
                        <?php if (!empty($model->id)) { ?>
                            <?= $form->field($item, "[{$i}]additional_service_id")->hiddenInput(['class' => 'additional_service_gallery_additional_service_id'])->label(false) ?>
                        <?php } ?>
                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-additional_service_gallery-item']) ?>
                        </div>

                        <?php if ($item->src) { ?>
                            <img src="<?= $item->getImgLink() ?>" style="width: 200px" class="additional-service-gallery-item-img">
                        <?php } ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_additional_service_gallery").on("afterInsert", function(e, item) {        
        $(this).find(".additional_service_gallery_additional_service_id").val("'.$model->id.'");       
        $(item).find(".additional-service-gallery-item-img").remove();   
    });    
';
$this->registerJs($js);
?>

<style>
    .additional_service_gallery-body {
        display:flex;
        flex-wrap: wrap;
    }
</style>
