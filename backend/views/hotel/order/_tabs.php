<?php

use common\models\Hotel;
use common\models\HotelRoom;
use yii\widgets\DetailView;
use common\models\visa\VisaOrderPerson;
use common\models\service\AdditionalService;

/* @var $model common\models\visa\VisaOrderPerson */
/* @var $modelAdditionalService AdditionalService */
?>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item active">
        <a class="nav-link active" data-toggle="tab" href="#link-1" role="tab"> Отель</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#link-2" role="tab"> Номер </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#link-add_service" role="tab">Дополнительные услуги</a>
    </li>
</ul>

<div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-1" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?= DetailView::widget([
                            'model' => $model->modelsRoom[0]->hotel,
                            'attributes' => [
                                'title',
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <div class="tab-pane fade" id="link-2" role="tabpanel">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <?php foreach ($model->modelsRoom as $key => $item) { ?>
                        <?= DetailView::widget([
                            'model' => $item,
                            'attributes' => [
                                'title',
                            ]
                        ]) ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="link-add_service" role="tabpanel">
        <?= $this->render('@backend/views/common/services/additional-services/order-info', [
            'type' => 'hotel', 'orderId' => $model->id, 'modelAdditionalService' => $modelAdditionalService,
        ]) ?>
    </div>
</div>
