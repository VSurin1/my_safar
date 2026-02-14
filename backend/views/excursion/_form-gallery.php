<?php

use wbraganca\dynamicform\DynamicFormWidget;
use yii\helpers\Html;

/* @var $model common\models\Excursion */
/* @var $form kartik\form\ActiveForm */
/* @var $excursionGallery common\models\excursion\ExcursionGallery[] */
?>

<div class="row">
    <div class="col-lg-12">
        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'form_wrapper_tour_core_gallery',
            'widgetBody' => '.tour_gallery-body',
            'widgetItem' => '.tour_gallery-item',
            'min' => 0,
            'insertButton' => '.add-tour_gallery-item',
            'deleteButton' => '.remove-tour_gallery-item',
            'model' => $excursionGallery[0],
            'formId' => 'excursion-form',
            'formFields' => [
                'src',
                'excursion_id'
            ],
        ]); ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                Галерея экскурсии
                <div class="pull-right">
                    <div class="btn btn-xs btn-success add-tour_gallery-item">+</div>
                </div>
            </div>
            <div class="panel-body tour_gallery-body">
            <div class="tour_gallery-notification">Для отображения галереи, пожалуйста загрузите 5 картинок и больше</div>
                <?php foreach ($excursionGallery as $i => $item): ?>
                    <div class="col-lg-6 tour_gallery-item">
                        <?= $form->field($item, "[{$i}]src")->fileInput(['accept' => 'image/*'])->label(false) ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-tour_gallery-item']) ?>
                        </div>

                        <?= Html::img($item->getImgLink(), ['style' => 'width: 200px', 'class' => 'tour_gallery-item-img']) ?>

                        <?php if (!$model->isNewRecord) {
                            echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);

                            echo $form->field($item, "[{$i}]excursion_id")->hiddenInput(['class' => 'tour_gallery_excursion_id'])->label(false);
                        } ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php DynamicFormWidget::end() ?>
    </div>
</div>

<?php
$js = '
    $(".form_wrapper_tour_core_gallery").on("afterInsert", function(e, item) {        
        $(this).find(".tour_gallery_excursion_id").val("' . $model->id . '");       
        $(item).find(".tour_gallery-item-img").remove();   
    });    
';
$this->registerJs($js);
?>

<style>
    .tour_gallery-notification {
        padding: 20px;
        margin: 0 0 20px 0;
        border: 1px solid red;
        border-radius: 10px;
    }
</style>