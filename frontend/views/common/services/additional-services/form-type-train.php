<?php
use common\models\service\AdditionalService;
use yii\helpers\Html;
use kartik\select2\Select2;

/* @var $model AdditionalService */
?>

<!-- additional-service-item - нужен для js -->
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
            <!-- additional-service-price нужен для js -->
            <div class="additional-service-price" data-price="<?= $model->price_business ?>" data-value_price_business="<?= $model->price_business ?>" data-value_price="<?= $model->price ?>">
                <?= common\helpers\CurrencyHelper::convertToCurrentCurrency($model->price_business) ?>
            </div>

            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']add_service_id'), $model->id) ?>
            <?= Html::hiddenInput(Html::getInputName($model->modelOrdersAddServiceTrain, '['.$model->id.']is_submit'), 'false', ['class' => 'add_service_is_submit']) ?>

            <div class="additional-service-button additional-service-button-add additional-service-green">
                <?= Yii::t('app', 'Добавить') ?>
            </div>
            <div class="additional-service-button additional-service-button-delete additional-service-red add-s-button-hide">
                <?= Yii::t('app', 'Удалить') ?>
            </div>
        </div>
    </div>
    <!-- additional-service-form - нужен для js -->
    <div class="additional-service-form flex-column">
        <!-- .additional-service_train-form-to нужен для js -->
        <div class="additional-service_train-form-to d-flex justify-content-between w-100">
            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Откуда:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']departure_way'), null, ['class' => 'form-control']) ?>
            </div>

            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Куда:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']arrival_way'), null, ['class' => 'form-control']) ?>
            </div>

            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Дата:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']date'), null, ['class' => 'form-control date-input']) ?>
            </div>

            <div class="form-group">
                <?= Html::label(Yii::t('app', 'Сервис'), null, ['class' => 'control-label']) ?>
                <?= Select2::widget([
                    'name' => Html::getInputName($model->modelOrdersAddServiceTrain, '['.$model->id.']service'),
                    'data' => [Yii::t('app', 'Эконом'), Yii::t('app', 'Бизнес')],
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => ['class' => 'form-control additional-service-select_service_train']
                ]) ?>
            </div>

            <div class="form-group required service_form_train_checkbox">
                <?= Html::label(Yii::t('app', 'Билет обратно:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::checkbox(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']is_return'), null, ['class' => 'form-control checkbox_service_train_is_return']) ?>
            </div>
        </div>

        <!-- .additional-service_train-form-return нужен для js -->
        <div class="additional-service_train-form-return d-flex justify-content-between w-100 mt-3 not-active">
            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Откуда:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']departure_way_return'), null, ['class' => 'form-control']) ?>
            </div>

            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Куда:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']arrival_way_return'), null, ['class' => 'form-control']) ?>
            </div>

            <div class="form-group required">
                <?= Html::label(Yii::t('app', 'Дата:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::textInput(Html::getInputName($model->modelOrdersAddServiceTrain,'['.$model->id.']date_return'), null, ['class' => 'form-control date-input']) ?>
            </div>

            <div class="form-group">
                <?= Html::label(Yii::t('app', 'Сервис'), null, ['class' => 'control-label']) ?>
                <?= Select2::widget([
                    'name' => Html::getInputName($model->modelOrdersAddServiceTrain, '['.$model->id.']service_return'),
                    'data' => [Yii::t('app', 'Эконом'), Yii::t('app', 'Бизнес')],
                    'theme' => Select2::THEME_DEFAULT,
                    'options' => ['class' => 'form-control additional-service-select_service_train']
                ]) ?>
            </div>

            <div class="form-group required service_form_train_checkbox" style="visibility: hidden">
                <!-- Нужно для верстки -->
                <?= Html::label(Yii::t('app', 'Билет обратно:'), null, ['class' => 'form-label has-star']) ?>
                <?= Html::checkbox('', null, ['class' => 'form-control']) ?>
            </div>
        </div>
    </div>
</div>

<?php
$script = <<<JS

JS;

$this->registerJs($script, \yii\web\View::POS_READY);
?>

<style>
    .service_form_train_checkbox label {
        margin: 0;
        margin-right: 10px;
    }
    .service_form_train_checkbox input {
        width: 15px;
        height: 15px;
    }
    .additional-service_train-form-to,
    .additional-service_train-form-return {
        flex-wrap: wrap;
        gap: 15px;
    }
    .additional-service-form .form-group.service_form_train_checkbox {
        margin-left: auto;
    }
    .additional-service_train-form-return.not-active {
        display: none !important;
    }
</style>