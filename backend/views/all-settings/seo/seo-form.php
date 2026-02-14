<?php

use common\models\SeoPages;
use kartik\file\FileInput;
use mihaildev\elfinder\ElFinder;
use mihaildev\ckeditor\CKEditor;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\SeoPages */
/* @var $form yii\widgets\ActiveForm */

?>

<?php $form = ActiveForm::begin([
    'id' => 'seo-form',
]); ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <?php if ($model->page == SeoPages::PAGE_HOME): ?>
                        <?= $form->field($model, 'page_title')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_description')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_keywords')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_type')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_title')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_description')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_url')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_image')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_og_site_name')->textInput(['maxlength' => true]) ?>
                    <?php elseif ($model->page == SeoPages::PAGE_ABOUT_US): ?>
                        <?= $form->field($model, 'page_title')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_description')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_keywords')->textInput(['maxlength' => true]) ?>
                    <?php elseif ($model->page == SeoPages::PAGE_INSTALLMENT): ?>
                        <?= $form->field($model, 'page_title')->textInput(['maxlength' => true]) ?>
                    <?php elseif ($model->page == SeoPages::PAGE_AGENT): ?>
                        <?= $form->field($model, 'page_title')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_description')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'page_keywords')->textInput(['maxlength' => true]) ?>
                    <?php elseif ($model->page == SeoPages::HEAD_CONTENT): ?>
                        <?= $form->field($model, 'page_description')->textarea(['maxlength' => true, 'rows' => '12'])->label('SEO секция в теге head') ?>
                    <?php elseif ($model->page == SeoPages::BODY_CONTENT): ?>
                        <?= $form->field($model, 'page_description')->textarea(['maxlength' => true, 'rows' => '12'])->label('SEO секция в теге body') ?>
                    <?php endif; ?>

                    <?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
                    <?= $form->field($model, 'page')->hiddenInput()->label(false) ?>
                </div>

                <div class="form-group">
                    <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Сохранить'), ['class' => 'btn btn-success ml-3']) ?>
                </div>
            </div>

        </div>
    </div>
<?php ActiveForm::end(); ?>
