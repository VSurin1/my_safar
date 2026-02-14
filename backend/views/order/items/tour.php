<?php

use common\models\TourBasket;
use yii\bootstrap\Html;
use yii\web\View;

/**
 * @var $this View
 * @var $model TourBasket|null
 */
?>
<div class="panel panel-default">
    <div class="panel-heading">Тур</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <td>Название тура</td>
            <td>Количество туров</td>
            <td>Цена</td>
            <td>Нужен гид</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= Html::a($model->title . ' (' . $model->startDate . ')', ['tour-instance/view', 'id' => $model->id], ['target' => '_blank']) ?></td>
            <td><?= $model->quantity ?></td>
            <td><?= Yii::$app->formatter->asCurrency($model->price, 'USD') ?></td>
            <td><?= ($model->has_guide) ? 'Да' : 'Нет' ?></td>
        </tr>
        </tbody>
    </table>
</div>