<?php
    /* @var array $orders */
?>
<div class="modal-header p-l-20 p-r-20">
    <h6 class="modal-title w-100">
        <?= Yii::t('app', 'Сделанные заказы') ?>:
        <span class="pull-right">
            <a class="closehistory" href="javascript:void(0)" onclick="closeSubAgentOrderHistory()">
                <i class="icofont icofont-close"></i>
            </a>
        </span>
    </h6>
</div>
<div class="history-details">
    <div class="text-center"><i class="icofont icofont-ui-edit"></i>
        <p><?= Yii::t('app', 'Здесь вся история заказов субагента') ?></p>
    </div>
    <ul class="orders">
        <?php foreach ($orders as $order) { ?>
            <li>
                <div class="media"><i class="icofont icofont-star me-3"></i>
                    <div class="media-body mt-0">
                        <h6 class="mt-0"><?= Yii::t('app', 'Заказ') ?></h6>
                        <p class="mb-0"><?= $order['title'] ?></p>
                        <span class="f-12"><?= $order['date'] ?> <!-- Вторник 10, 2023 14:00 --></span>
                    </div>
                </div>
            </li>
        <?php } ?>
    </ul>
</div>