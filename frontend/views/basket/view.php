<?php
/* @var $this View */

/* @var $model Order */

use yii\web\View;
use common\models\Order;

$this->title = 'Детали заказа №' . $model->id;
?>
<section class="inner-page-wrapper">
    <div class="container">
        <div class="inner-page-wrapper__inner">
            <div class="row">
                <div class="col-lg-3"></div>
                <div class="col-lg-9">
                    <?= $this->render('_item', ['model' => $model]) ?>
                </div>
            </div>
        </div>
    </div>
</section>
