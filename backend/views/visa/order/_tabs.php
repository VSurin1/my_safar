<?php
use yii\widgets\DetailView;
use common\models\visa\VisaOrderPerson;
use common\models\service\AdditionalService;

/* @var $model common\models\visa\VisaOrderPerson */
/* @var $modelAdditionalService AdditionalService */
?>

<ul class="nav nav-tabs" role="tablist">
    <?php foreach ($model->orderPersons as $key => $person) { ?>
        <li class="nav-item <?php echo ($key == 0) ? 'active' : '' ?>">
            <a class="nav-link <?php echo ($key == 0) ? 'active' : '' ?>" data-toggle="tab" href="#link-<?= $key ?>" role="tab">Турист <?= $key + 1 ?></a>
        </li>
    <?php } ?>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#link-add_service" role="tab">Дополнительные услуги</a>
    </li>
</ul>

<div class="tab-content mt-3 mb-5">
    <?php foreach ($model->orderPersons as $key => $person) { ?>
        <div class="tab-pane fade <?php echo ($key == 0) ? ' active in' : '' ?>" id="link-<?= $key ?>" role="tabpanel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?= DetailView::widget([
                            'model' => $person,
                            'attributes' => [
                                'first_name',
                                'last_name',
                                'middle_name',
                                [
                                    'attribute' => 'phone',
                                    'format' => 'raw',
                                    'value' => function (VisaOrderPerson $model) {
                                        return $model->phone;
                                    }
                                ],
                                [
                                    'attribute' => 'passport',
                                    'format' => 'raw',
                                    'value' => function (VisaOrderPerson $model) {
                                        return $model->passport
                                            ?
                                            '                                                    
                                                <img src="'.Yii::$app->params['passport_site_url'].'/uploads/visa/passports/'.$model->visa_order_id .'/'.$model->passport.'" width="100" style="margin-right: 15px">                                                    
                                                <a 
                                                    href="/visa/order/image-download/?file=passports/'.$model->visa_order_id.'/'.$model->passport.'"                                                         
                                                    class="btn btn-success"
                                                >Загрузить скан паспорта</a>
                                            '
                                            : '';
                                    }
                                ],
                                [
                                    'attribute' => 'scan_photo',
                                    'format' => 'raw',
                                    'value' => function (VisaOrderPerson $model) {
                                        return $model->scan_photo
                                            ?
                                            '                                                    
                                                <img src="'.Yii::$app->params['passport_site_url'].'/uploads/visa/photo/'.$model->visa_order_id .'/'.$model->scan_photo.'" width="100" style="margin-right: 15px">                                                    
                                                <a 
                                                    href="/visa/order/image-download/?file=photo/'.$model->visa_order_id.'/'.$model->scan_photo.'"                                                         
                                                    class="btn btn-success"
                                                >Загрузить скан фото</a>
                                            '
                                            : '';
                                    }
                                ],
                                [
                                    'attribute' => 'tour_program',
                                    'format' => 'raw',
                                    'value' => function (VisaOrderPerson $model) {
                                        return $model->tour_program
                                            ?
                                            '                                                    
                                                <img src="'.Yii::$app->params['passport_site_url'].'/uploads/visa/tour_program/'.$model->visa_order_id .'/'.$model->tour_program.'" width="100" style="margin-right: 15px">                                                    
                                                <a 
                                                    href="/visa/order/image-download/?file=tour_program/'.$model->visa_order_id.'/'.$model->tour_program.'"                                                         
                                                    class="btn btn-success"
                                                >Загрузить скан авиабилета</a>
                                            '
                                            : '';
                                    }
                                ],
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="tab-pane fade" id="link-add_service" role="tabpanel">
        <?= $this->render('@backend/views/common/services/additional-services/order-info', [
            'type' => 'visa', 'orderId' => $model->id, 'modelAdditionalService' => $modelAdditionalService,
        ]) ?>
    </div>
</div>
