<?php

use yii\helpers\Url;
use partners\frontend\models\search\OrderSearch;

/* @var $model OrderSearch */
?>

<div class="modal-header">
    <h5 class="modal-title">Информация по заказу</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style=" opacity: 1; color: #bf0000;font-size: 23px;"></button>
</div>

<div class="modal-body">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-12">
                <div class="card-body">
                    <h4 class="card-title">Заявка #<?= $model->id ?></h4>
                    <div class="d-flex gap-3 py-3">
                        <div>ID <?= $model->id ?></div>
                    </div>
                    <div class="mb-3">
                        <span class="price h4"><?= Yii::$app->formatter->asCurrency($model->orderPrice, '') ?> </span>
                        <span class="">/цена</span>
                    </div>
                    <p class="card-text fs-6">Информация:</p>
                    <dl class="row">
                        <dt class="col-sm-3">E-mail</dt>
                        <dd class="col-sm-9"><?= ($model->email ?? $model->user->email) ?></dd>
                        <dt class="col-sm-3">Статус</dt>
                        <dd class="col-sm-9">
                            <div class="badge rounded-pill bg-light-info p-2 text-uppercase px-3" style="color: <?= $model->statusColor ?>">
                                <i class="bx bxs-circle me-1"></i>
                                <?= $model->textStatus ?>
                            </div>
                        </dd>
                        <dt class="col-sm-3">Создан в</dt>
                        <dd class="col-sm-9"><?= Yii::$app->formatter->asDatetime($model->created_at, 'MMM dd, yyyy h:mm:ss a') ?></dd>
                    </dl>
                </div>
            </div>
        </div>
        <hr />
        <div class="card-body">
            <ul class="nav nav-tabs mb-0" role="tablist">
                <?php foreach ($model->orderTourist as $key => $tourist) { ?>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" href="#nav-tab-<?= $key ?>" role="tab" aria-selected="<?= ($key == 0) ? 'true' : 'false' ?>">
                            <div class="d-flex align-items-center">
                                <div class="tab-icon">
                                    <i class='bx bx-star font-18 me-1'></i>
                                </div>
                                <div class="tab-title">Турист <?= $key + 1 ?> </div>
                            </div>
                        </a>
                    </li>
                <?php } ?>
            </ul>
            <div class="tab-content pt-3">
                <?php foreach ($model->orderTourist as $key => $tourist) { ?>
                    <div class="tab-pane fade show <?= ($key == 0) ? 'active' : '' ?>" id="nav-tab-<?= $key ?>" role="tabpanel">
                        <dl class="row">
                            <dt class="col-sm-3">ФИО</dt>
                            <dd class="col-sm-9"><?= $tourist->first_name . (empty($tourist->last_name) ? '' : ' ' . $tourist->last_name) ?></dd>

                            <dt class="col-sm-3">Емейл</dt>
                            <dd class="col-sm-9"><?= $tourist->email ?></dd>

                            <dt class="col-sm-3">Номер и серия паспорта</dt>
                            <dd class="col-sm-9"><?= $tourist->passport_number ?></dd>

                            <dt class="col-sm-3">Дата рождения</dt>
                            <dd class="col-sm-9"><?= Yii::$app->formatter->asDatetime($tourist->date_of_birth, 'yyyy-MM-dd') ?></dd>

                            <dt class="col-sm-3">Срок окончания паспорта</dt>
                            <dd class="col-sm-9"><?= Yii::$app->formatter->asDatetime($tourist->passport_validity_period, 'yyyy-MM-dd') ?></dd>

                            <dt class="col-sm-3">Гражданство</dt>
                            <dd class="col-sm-9"><?= $tourist->countryName ?></dd>

                            <dt class="col-sm-3">Пол</dt>
                            <dd class="col-sm-9"><?= $tourist->gender == 1 ? 'МУЖЧИНА' : 'ЖЕНЩИНА'; ?></dd>

                            <dt class="col-sm-3">Скан загран паспорта</dt>
                            <dd class="col-sm-9">
                                <?= $tourist->passport_scan
                                    ? '<img src="'.Yii::$app->params['passport_site_url'].'/uploads/passports/'.$tourist->order_id .'/'.$tourist->passport_scan.'" width="100" style="margin-right: 15px">                                                    
                                        <a  href="/order/image-download/?file='.$tourist->order_id.'/'.$tourist->passport_scan.'"                                                         
                                            class="btn btn-primary"
                                            style="background: #009688;color: #fff;border: 2px solid #009688;"
                                        >Загрузить паспорт</a>'
                                    : '';
                                ?>
                            </dd>

                            <dt class="col-sm-3">Фото</dt>
                            <dd class="col-sm-9">
                                <?= $tourist->photo
                                    ? '<img src="'.Yii::$app->params['passport_site_url'].'/uploads/passports/'.$tourist->order_id .'/'.$tourist->photo.'" width="100" style="margin-right: 15px">                                                    
                                        <a  href="/order/image-download/?file='.$tourist->order_id.'/'.$tourist->photo.'"                                                         
                                            class="btn btn-primary"
                                            style="background: #009688;color: #fff;border: 2px solid #009688;"
                                        >Загрузить фото</a>'
                                    : '';
                                ?>
                            </dd>
                        </dl>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <?php if ($model->status == $model::STATUS_WAIT_MODERATOR) { ?>
        <a href="<?= Url::to(['order/delete', 'id' => $model->id]) ?>" class="btn btn-white" style=" background: #ca1919; color: #fff; border: 2px solid #ca1919; ">
            Удалить заказ
        </a>
    <?php } ?>

    <?php if ($model->status == $model::STATUS_WAIT_MODERATOR) { ?>
        <a href="<?= Url::to(['order/accept', 'id' => $model->id]) ?>" class="btn btn-primary" style="background: #009688;color: #fff;border: 2px solid #009688;">
            Подтвердить заказ
        </a>
    <?php } ?>
</div>