<?php

use managers\frontend\models\PartnerPaymentSettings;
use common\models\UserMeta;

/* @var $model PartnerPaymentSettings */
/* @var $modelUserMeta UserMeta */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item">
                    <a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Условия сотрудничества</li>
            </ol>
        </nav>
    </div>
</div>
<div class="pricing-table">
    <hr />
    <div class="row row-cols-1 row-cols-lg-3">
        <div class="col">
            <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title text-white text-uppercase text-center">Партнерский тариф</h5>
                    <?php if ($model->type == $model::TYPE_FIX) { ?>
                        <h6 class="card-price text-white text-center">$<?= $model->value ?>
                            <span class="term">/за заказ</span>
                        </h6>
                    <?php } else { ?>
                        <h6 class="card-price text-white text-center">
                            <?= $model->value ?>%<span class="term">/c заказа</span>
                        </h6>
                    <?php } ?>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($modelUserMeta as $item) { ?>
                            <li class="list-group-item bg-transparent">
                                <i class='bx bx-check me-2 font-18'></i>
                                <?= $item->meta_value ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>