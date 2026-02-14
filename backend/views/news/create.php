<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Page */


$typeLabel = $type == \common\models\News::TYPE_SITE ? 'Сайта' : 'Приложения';
$this->title = 'Добавление новости для ' . $typeLabel ;
$this->params['breadcrumbs'][] = ['label' => 'Страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'type' => $type
    ]) ?>

</div>
