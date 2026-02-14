<?php

use common\models\Order;

/* @var Order $model */
?>
<?php foreach ($model->orderItems as $orderItem) { ?>
    <div class="order-item">
        <div class="d-flex justify-content-between flex-column flex-md-row">
            <h4 class="mb-0">Заказ номер <?= $model->id ?></h4>
            <div class="mb-2 mb-lg-0">
                <span class="mr-2">Количество участников</span>
                <i class="nav-icon fas fa-user"></i>
                <?= $model->countUser ?>
            </div>
        </div>
        <div class="order-item-content">
            <div class="d-flex justify-content-between">
                <p><?= $orderItem->model->startDate ?></p>
                <p>
                    <span class="pr-2">Дата создания</span>
                    <?= Yii::$app->formatter->asDate($model->created_at) ?>
                </p>
            </div>
            <div>
                <?php foreach ($model->orderPackage as $item) { ?>
                    <?= ((!empty($item->package->flight)) ? 'Тур с перелетом - ' . $item->package->flight : 'Тур без перелета') ?>
                <?php } ?>
            </div>
            <div>Тур <b><?= $orderItem->model->title ?></b></div>
        </div>
        <div class="d-flex flex-wrap">
            <p
                class="btn btn-primary mt-3 mb-0 pl-5 pr-5 fast_order__render-calendar calendar-date"
                data-id="<?= $model->id ?>"
                data-toggle="modal"
                data-target="#calendarModal"
            > Повторить </p>

            <button type="button" class="close mt-2 ml-4 user-fast-order-disable" data-key="<?= $model->id ?>" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
<?php } ?>

<!-- Modal -->
<div class="modal fade" id="calendarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body fast-order--calendar">
                <div class="calendar" data-id="">
                    <?= $this->render('_order-fast-calendar') ?>
                </div>
                <div class="message">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="text-center"><b class="message-text"></b></h4>
                </div>
            </div>
        </div>
    </div>
</div>