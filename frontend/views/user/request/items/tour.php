<?php
use yii\web\View;
use common\models\TourBasket;
use common\models\Order;

/**
 * @var $this View
 * @var $model TourBasket
 * @var $modelOrder Order
 */

$countUser = (int)array_sum(\yii\helpers\ArrayHelper::getColumn($modelOrder->orderPackage, 'number_of_adults'));
$countUser += (int)array_sum(\yii\helpers\ArrayHelper::getColumn($modelOrder->orderPackage, 'number_of_children'));
$countUser += (int)array_sum(\yii\helpers\ArrayHelper::getColumn($modelOrder->orderPackage, 'number_of_baby'));
?>

<div class="row pl-3 pr-3 pb-3">
    <div class="col-12 col-sm-6">
        <h5>Количество: <span style="font-weight: 600"><?= $countUser ?></span></h5>
        <h5>Тур <span class="text-bold"><?= $model->title ?></span></h5>
        <h5>Номер билета: <span class="text" style="font-weight: 600"><?= $modelOrder->ticket_number ?></span></h5>
        <h5>Статус заявки: <span class="text-<?= $modelOrder->statusClass() ?>" style="font-weight: 600"><?= $modelOrder->textStatus ?></span></h5>
    </div>
    <div class="col-12 col-sm-6 text-right">
        <div class="mb-3">
            <h6>Дата <span class="pl-1" style="font-weight: 600"><?= $model->startDate ?></span></h6>
            <?php foreach ($modelOrder->orderPackage as $item) { ?>
                <h6 class="text-right lead"><?= ((!empty($item->package->flight)) ? 'Тур с перелетом - ' . $item->package->flight : 'Тур без перелета') ?></h6>
            <?php }?>
        </div>
    </div>
</div>