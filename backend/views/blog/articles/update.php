<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogArticle */
/* @var $modelArticleCategory common\models\blog\BlogArticleCategory[] */
/* @var $modelArticleTag common\models\blog\BlogArticleTag[] */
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

$this->title = 'Редактирование статьи: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Блог', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="blog-article-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelArticleCategory' => $modelArticleCategory,
        'modelArticleTag' => $modelArticleTag,
        'typeText1' => $typeText1,
        'typeText2' => $typeText2,
        'typeText3' => $typeText3,
        'typeText4' => $typeText4,
        'typeText5' => $typeText5,
        'typeText6' => $typeText6,
        'typeText7' => $typeText7,
        'typeText8' => $typeText8,
        'typeText9' => $typeText9,
        'typeText10' => $typeText10,
        'typeText11' => $typeText11,
        'typeText12' => $typeText12,
        'typeText13' => $typeText13,
        'typeText14' => $typeText14,
        'typeText15' => $typeText15,
        'typeImage1' => $typeImage1,
        'typeImage2' => $typeImage2,
        'typeImage3' => $typeImage3,
        'typeImage4' => $typeImage4,
        'typeImage5' => $typeImage5,
    ]) ?>

</div>
