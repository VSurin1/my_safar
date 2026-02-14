<?php

use yii\helpers\Html;
use common\models\Language;
use common\models\translate\Translations;

/* @var $this yii\web\View */
/* @var $model common\models\Page */
/* @var $language Language */
/* @var $modelTranslations Translations */

$this->title = 'Редактирование страницы: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="page-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

    <?= Html::a('Редактировать переводы', ['translations/update', 'id' => $modelTranslations->id]) ?>
</div>
