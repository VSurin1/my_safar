<?php

use common\models\Country;
use common\models\Hotel;
use common\models\Package;
use common\models\TourCore;
use common\models\TransferType;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use common\models\City;

/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, 'social_facebook_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_instagram_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_x_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_linkedin_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_dribbble_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_telegram_link')->textInput(['maxlength' => true]) ?>
                <?= $form->field($model, 'social_website_link')->textInput(['maxlength' => true]) ?>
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