<?php

use common\models\Faq;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Faq */


$typeLabel = $type == Faq::TYPE_SITE ? 'Сайта' : 'Приложения';
$this->title = 'Добавление "Вопрос - Ответ" для ' . $typeLabel;
$this->params['breadcrumbs'][] = ['label' => 'Вопрос ответы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="faq-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'type' => $type,
    ]) ?>

</div>
