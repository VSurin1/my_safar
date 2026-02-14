<?php
use common\models\service\AdditionalService;
use yii\helpers\Html;

/* @var $model AdditionalService */
?>

<div class="additional-service-item">
    <div class="additional-service-header">
        <?php if (!empty($model->additionalServiceGallery)) { ?>
            <div class="additional-service-slider">
                <?= $this->render('_slider', [
                    'model' => $model,
                ]) ?>
            </div>
        <?php } ?>
        <div style="flex: 1; margin: 10px 0;">
            <div class="additional-service-type">
                <?= $model->name ?>
            </div>
            <div class="additional-service-desc">
                <?= $model->desc ?>
            </div>
            <div class="additional-service-sub-desc">
                <?= $model->sub_desc ?>
            </div>
        </div>
        <div class="d-flex">
            <div class="additional-service-price" data-price="<?= $model->price ?>">
                <?= common\helpers\CurrencyHelper::convertToCurrentCurrency($model->price) ?>
            </div>

            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceStandard,'['.$model->id.']add_service_id'), $model->id) ?>
            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceStandard, '['.$model->id.']is_submit'), 'false', ['class' => 'add_service_is_submit']) ?>

            <div class="additional-service-button additional-service-button-add additional-service-green">
                <?= Yii::t('app', 'Добавить') ?>
            </div>
            <div class="additional-service-button additional-service-button-delete additional-service-red add-s-button-hide">
                <?= Yii::t('app', 'Удалить') ?>
            </div>
        </div>
    </div>
</div>