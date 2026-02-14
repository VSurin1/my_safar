<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use common\models\blog\BlogCategory;
use common\models\blog\BlogTag;

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogArticle */
/* @var $modelArticleCategory common\models\blog\BlogArticleCategory[] */
/* @var $modelArticleTag common\models\blog\BlogArticleTag[] */
/* @var $form yii\widgets\ActiveForm */
/* @var $typeText1 common\models\blog\BlogArticleContent */
/* @var $typeText2 common\models\blog\BlogArticleContent */
/* @var $typeText3 common\models\blog\BlogArticleContent */
/* @var $typeText4 common\models\blog\BlogArticleContent */
/* @var $typeText5 common\models\blog\BlogArticleContent */
/* @var $typeText6 common\models\blog\BlogArticleContent */
/* @var $typeText7 common\models\blog\BlogArticleContent */
/* @var $typeText8 common\models\blog\BlogArticleContent */
/* @var $typeText9 common\models\blog\BlogArticleContent */
/* @var $typeText10 common\models\blog\BlogArticleContent */
/* @var $typeText11 common\models\blog\BlogArticleContent */
/* @var $typeText12 common\models\blog\BlogArticleContent */
/* @var $typeText13 common\models\blog\BlogArticleContent */
/* @var $typeText14 common\models\blog\BlogArticleContent */
/* @var $typeText15 common\models\blog\BlogArticleContent */
/* @var $typeImage1 common\models\blog\BlogArticleContent */
/* @var $typeImage2 common\models\blog\BlogArticleContent */
/* @var $typeImage3 common\models\blog\BlogArticleContent */
/* @var $typeImage4 common\models\blog\BlogArticleContent */
/* @var $typeImage5 common\models\blog\BlogArticleContent */
?>

<div class="blog-article-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-lg-6">
            <?= $form->field($model, 'slug', [
                'addon' => [
                    'prepend' => ['content' => Yii::$app->urlManagerFrontend->createAbsoluteUrl(['site/index']) . 'blog/'],
                    'append' => ['content' => '/']
                ],
            ])->textInput([
                'maxlength' => true,
            ])->label('URL') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($modelArticleCategory[0], 'category_id')->widget(Select2::class, [
                'data' => BlogCategory::getArrayForDropdown(),
                'theme' => Select2::THEME_DEFAULT,
                'options' => [
                    'value' => ArrayHelper::getColumn($modelArticleCategory, 'category_id'),
                    'multiple' => true,
                ],
            ])->label('Категории') ?>
        </div>
        <div class="col-lg-6">
            <?= $form->field($modelArticleTag[0], 'tag_id')->widget(Select2::class, [
                'data' => BlogTag::getArrayForDropdown(),
                'theme' => Select2::THEME_DEFAULT,
                'options' => [
                    'value' => ArrayHelper::getColumn($modelArticleTag, 'tag_id'),
                    'multiple' => true,
                ],
            ])->label('Теги') ?>
        </div>
    </div>

    <?= $this->render('form/image-field', ['form' => $form, 'model' => $typeImage1, 'name' => 'typeImage1', 'label' => 'Главное фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText1, 'name' => 'typeText1', 'label' => 'Описание']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText2, 'name' => 'typeText2', 'label' => 'Второй тест под главным фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText3, 'name' => 'typeText3', 'label' => 'Третий тест под главным фото']) ?>

    <?= $this->render('form/image-field', ['form' => $form, 'model' => $typeImage2, 'name' => 'typeImage2', 'label' => 'Первое фото']) ?>

    <?= $this->render('form/image-field', ['form' => $form, 'model' => $typeImage3, 'name' => 'typeImage3', 'label' => 'Второе фото']) ?>

    <?= $this->render('form/image-field', ['form' => $form, 'model' => $typeImage4, 'name' => 'typeImage4', 'label' => 'Третье фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText4, 'name' => 'typeText4', 'label' => 'Описание трех фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText5, 'name' => 'typeText5', 'label' => 'Первый текст после трех фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText6, 'name' => 'typeText6', 'label' => 'Первый подзаголовок']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText7, 'name' => 'typeText7', 'label' => 'Текст после подзаголовка']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText8, 'name' => 'typeText8', 'label' => 'Текст в синем блоке']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText9, 'name' => 'typeText9', 'label' => 'Текст после синего блока']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText10, 'name' => 'typeText10', 'label' => 'Второй подзаголовок']) ?>

    <?= $this->render('form/image-field', ['form' => $form, 'model' => $typeImage5, 'name' => 'typeImage5', 'label' => 'Последнее фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText11, 'name' => 'typeText11', 'label' => 'Описание последнего фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText12, 'name' => 'typeText12', 'label' => 'Первый текст после последнего фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText13, 'name' => 'typeText13', 'label' => 'Второй текст после последнего фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText14, 'name' => 'typeText14', 'label' => 'Третий текст после последнего фото']) ?>

    <?= $this->render('form/text-field', ['form' => $form, 'model' => $typeText15, 'name' => 'typeText15', 'label' => 'Четвертый текст после последнего фото']) ?>

    <div class="form-group">
        <?= Html::submitButton('Добавить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

