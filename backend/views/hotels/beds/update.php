<?php

use common\models\HotelImage;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Hotel */
/* @var $cities [] */
/* @var $modelHotelImage HotelImage[] */

$this->title = 'Редактирование кровати:';

?>
<div class="hotel-update">

    <h1><?= Html::encode($this->title) ?></h1>

    

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
