<?php
/** @var $this View */

/** @var $model Order */

use common\models\Order;
use frontend\widgets\Price;
use yii\bootstrap4\BootstrapPluginAsset;
use yii\web\View;

BootstrapPluginAsset::register($this);
?>
<div class="card mb-3 accordion indicator-plus-before round-indicator" id="accordionH">
    <div class="card-header">
        <div>Номер заявки: <?= $model->id ?></div>
        <div>Дата создания: <?= Yii::$app->formatter->asDate($model->created_at) ?></div>
        <div>Сумма: <?= Price::widget(['price' => $model->price_source]) ?></div>
        <div>Статус заявки: <?= $model->textStatus ?></div>
    </div>
    <?php
    foreach ($model->orderItems as $item) {
        echo $this->render('../basket/items/' . $item->model::TEMPLATE, [
            'model' => $item->model,
        ]);
    }
    ?>
</div>
