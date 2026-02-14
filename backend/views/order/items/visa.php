<?php
/**
 * @var $this View
 * @var $model VisaBasket
 */

use common\models\VisaBasket;
use yii\helpers\Html;
use yii\web\View;

?>
<div class="panel panel-default">
    <div class="panel-heading">Виза</div>
    <table class="table table-bordered">
        <thead>
        <tr>
            <td>Тип</td>
            <td>ФИО</td>
            <td>Гражданин страны</td>
            <td>Дата рождения</td>
            <td>Телефон</td>
            <td>Серия и номер паспорта</td>
            <td>Кем выдан</td>
            <td>Цена на момент заказа</td>
            <td>Скан паспорта</td>
            <td>Электронное фото</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $model->visaModel->typeAsString ?> <?= $model->visaModel->genderAsString ?></td>
            <td><?= $model->visaModel->full_name ?></td>
            <td><?= $model->visaModel->nationality ?></td>
            <td><?= $model->visaModel->date_of_birth ?></td>
            <td><?= $model->visaModel->phone ?></td>
            <td><?= $model->visaModel->series_and_passport_number ?></td>
            <td><?= $model->visaModel->issued_by ?></td>
            <td><?= $model->price ?></td>
            <td><?= Html::a(Html::img($model->visaModel->passportScanUrl, ['class' => 'img-responsive']), $model->visaModel->passportScanUrl, ['target' => '_blank']) ?></td>
            <td><?= Html::a(Html::img($model->visaModel->photoUrl, ['class' => 'img-responsive']), $model->visaModel->photoUrl, ['target' => '_blank']) ?></td>
        </tr>
        </tbody>
    </table>
</div>
