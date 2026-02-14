<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\blog\BlogSettings */

$this->title = 'Настройки блога: ';
?>
<div class="blog-settings-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
