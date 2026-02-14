<?php
use common\models\service\AdditionalService;
use yii\web\View;
use yii\helpers\Html;
use kartik\time\TimePicker;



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

            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']add_service_id'), $model->id) ?>
            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceTransfer, '['.$model->id.']is_submit'), 'false', ['class' => 'add_service_is_submit']) ?>

            <div class="additional-service-button additional-service-button-add additional-service-green">
                <?= Yii::t('app', 'Добавить') ?>
            </div>
            <div class="additional-service-button additional-service-button-delete additional-service-red add-s-button-hide">
                <?= Yii::t('app', 'Удалить') ?>
            </div>
        </div>
    </div>
    <div class="additional-service-form">
        <div class="additional-service-col-left">
            <div class="form-group required">
                <div class="form-group required">
                    <?= Html::label(Yii::t('app', 'Порт:'), null, ['class' => 'form-label has-star']) ?>
                    <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer, '['.$model->id.']port'), null, ['class' => 'form-control']) ?>
                </div>
            </div>
        </div>

        <div class="additional-service-col-right">
            <div class="additional-service-col-1">
                <div class="form-group required">
                    <?= Html::label(Yii::t('app', 'Прямой рейс:'), null, ['class' => 'form-label has-star']) ?>
                    <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer, '['.$model->id.']departure_way'), null, ['class' => 'form-control', 'maxlength' => true]) ?>
                </div>

                <div class="form-group required">
                    <?= Html::label(Yii::t('app', 'Обратный рейс:'), null, ['class' => 'form-label has-star']) ?>
                    <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']arrival_way'), null, ['class' => 'form-control', 'maxlength' => true]) ?>
                </div>
            </div>
            <div class="additional-service-col-2">
                <div class="form-group required">
                    <?= Html::label(Yii::t('app', 'Дата/время:'), null, ['class' => 'form-label has-star']) ?>
                    <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']departure_way_date'), null, ['class' => 'form-control date-input', 'maxlength' => true]) ?>
                </div>

                <div class="form-group required">
                    <?= Html::label(Yii::t('app', 'Дата/время:'), null, ['class' => 'form-label has-star']) ?>
                    <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']arrival_way_date'), null, ['class' => 'form-control date-input', 'maxlength' => true]) ?>
                </div>
            </div>
            <div class="additional-service-form--time">
                <div class="form-group required">
                    <?php
                        echo TimePicker::widget([
                            'model' => $model->modelOrdersAddServiceTransfer,
                            'attribute' => "[$model->id]departure_way_time",
                            'pluginOptions' => [
                                'showSeconds' => false,
                                'showMeridian' => false,
                                'minuteStep' => 1,
                                'secondStep' => 5,
                            ]
                        ]);
                    ?>
<!--                    --><?php //= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']departure_way_time'), null, ['class' => 'form-control time-input', 'maxlength' => true]) ?>
                </div>

                <div class="form-group required">
                    <?php
                        echo TimePicker::widget([
                            'model' => $model->modelOrdersAddServiceTransfer,
                            'attribute' => "[$model->id]arrival_way_time",
                            'pluginOptions' => [
                                'showSeconds' => false,
                                'showMeridian' => false,
                                'minuteStep' => 1,
                                'secondStep' => 5,
                            ]
                        ]);
                    ?>
<!--                    --><?php //= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTransfer,'['.$model->id.']arrival_way_time'), null, ['class' => 'form-control time-input', 'maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bootstrap-timepicker-widget {
        min-width: 10rem;
    }
</style>