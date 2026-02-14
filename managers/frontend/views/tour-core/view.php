<?php

use yii\helpers\Url;
use partners\frontend\models\search\TourCoreSearch;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model TourCoreSearch */
?>


<div class="modal-header">
    <h5 class="modal-title">Информация по туру</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style=" opacity: 1; color: #bf0000;font-size: 23px;"></button>
</div>
<div class="modal-body">
    <?php if ($model->status === $model::STATUS_NEED_EDIT) { ?>
        <div class="alert border-0 alert-dismissible fade show py-2" style="background: #ffc10738; margin: 20px 0px; margin-top: 3px;">
            <div class="d-flex align-items-center">
                <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                </div>
                <div class="ms-3">
                    <h6 class="mb-0 text-white">Нужны корректировки</h6>
                    <div class="text-white"><?= $model->desc_for_edit ?></div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="card">
        <div class="row g-0">
            <div class="col-md-12">
                <div class="card-body">
                    <h4 class="card-title"><?= $model->title ?></h4>
                    <div class="d-flex gap-3 py-3">
                        <div>ID <?= $model->id ?></div>
                    </div>
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#osninfo-<?= $model->id ?>"
                               role="tab" aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                             height="24" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="feather feather-eye text-white">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>&nbsp;&nbsp;
                                    </div>
                                    <div class="tab-title">Основная информация</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#vaucher-<?= $model->id ?>" role="tab"
                               aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                             height="24" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="feather feather-eye text-white">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>&nbsp;&nbsp;
                                    </div>
                                    <div class="tab-title">Ваучер</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#ifoabouttour-<?= $model->id ?>" role="tab"
                               aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                             height="24" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round"
                                             class="feather feather-eye text-white">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>&nbsp;&nbsp;
                                    </div>
                                    <div class="tab-title">Информация про тур</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="osninfo-<?= $model->id ?>" role="tabpanel">
                            <dl class="row">
                                <dt class="col-sm-3">Страна отправления</dt>
                                <dd class="col-sm-9">
                                    <?= $model->departureCountriesAsString; ?>
                                </dd>
                                <dt class="col-sm-3">Город отправления</dt>
                                <dd class="col-sm-9">
                                    <?= $model->departureCitiesAsString; ?>
                                </dd>
                                <dt class="col-sm-3">Статус</dt>
                                <dd class="col-sm-9">
                                    <?php if ($model->status === $model::STATUS_WAIT_ACCEPT) { ?>
                                        <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3" style="color: #b9b9b9!important;">
                                            <i class="bx bxs-circle me-1"></i> <?= $model::getStatuses($model->status) ?>
                                        </div>
                                    <?php } elseif($model->status === $model::STATUS_NEED_EDIT) { ?>
                                        <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
                                            <i class="bx bxs-circle me-1"></i> <?= $model::getStatuses($model->status) ?>
                                        </div>
                                    <?php } elseif($model->status === $model::STATUS_PUBLISHED) { ?>
                                        <div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3">
                                            <i class="bx bxs-circle me-1"></i> <?= $model::getStatuses($model->status) ?>
                                        </div>
                                    <?php } elseif($model->status === $model::STATUS_ADMIN_REJECT) { ?>
                                        <div class="badge rounded-pill text-danger bg-light-info p-2 text-uppercase px-3">
                                            <i class="bx bxs-circle me-1"></i> <?= $model::getStatuses($model->status) ?>
                                        </div>
                                    <?php } ?>
                                </dd>
                                <dt class="col-sm-3">Страна (где будет тур)</dt>
                                <dd class="col-sm-9"><?= $model->arrivalCountriesAsString; ?></dd>
                                <dt class="col-sm-3">Количество ночей</dt>
                                <dd class="col-sm-9"><?= $model->number_of_nights ?></dd>
                                <dt class="col-sm-3">Отель</dt>
                                <dd class="col-sm-9">
                                    <?php $tourHotels = []?>
                                    <?php if (!empty($model->tourHotels)) { ?>
                                        <?php foreach ($model->tourHotels as $item) { ?>
                                            <?php $tourHotels[] = $item->hotel->title; ?>
                                        <?php } ?>
                                    <?php } ?>
                                    <?= implode(', ', $tourHotels);  ?>
                                </dd>
                            </dl>
                        </div>
                        <div class="tab-pane fade" id="vaucher-<?= $model->id ?>" role="tabpanel">
                            <dl class="row">
                                <dt class="col-sm-3">Кол центр</dt>
                                <dd class="col-sm-9"><?= $model->call_center ?></dd>
                                <dt class="col-sm-3">Адрес</dt>
                                <dd class="col-sm-9"><?= $model->baggage ?></dd>

                                <?php if (!empty($model->tourCoreVoucherInfo)): ?>
                                    <?php foreach ($model->tourCoreVoucherInfo as $item): ?>
                                        <dt class="col-sm-3"><?= $item->title ?></dt>
                                        <dd class="col-sm-9"><?= $item->desc ?></dd>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </dl>
                        </div>
                        <div class="tab-pane fade" id="ifoabouttour-<?= $model->id ?>" role="tabpanel">
                            <dl class="row">
                                <dt class="col-sm-3">Главное фото</dt>
                                <dd class="col-sm-9"><?= Html::img($model->getImgLink(), ['height' => '80px']) ?></dd>
                                <dt class="col-sm-3">Описание тура </dt>
                                <dd class="col-sm-9"><?= $model->desc ?></dd>
                                <dt class="col-sm-3">Условия тура </dt>
                                <dd class="col-sm-9"><?= $model->condition ?></dd>
                                <?php if ($model->tourCoreGallery): ?>
                                    <dt class="col-sm-3">Галерея </dt>
                                    <dd class="col-sm-9">
                                        <?php foreach ($model->tourCoreGallery as $item): ?>
                                            <?= Html::img($item->getImgLink(), ['height' => '80px']) ?>
                                        <?php endforeach; ?>
                                    </dd>
                                <?php endif; ?>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr />

        <?= $this->render('partials/tours/index', ['activeTours' => $model->activeTours]) ?>
    </div>
</div>
<div class="modal-footer">
    <?php if ($model->status != $model::STATUS_ADMIN_REJECT) { ?>
        <a href="<?= Url::to(['/tour-core/reject', 'tourCoreId' => $model->id]) ?>"
           class="btn btn-white"
           style="background: #ca1919; color: #fff; border: 2px solid #ca1919;margin-right: auto;">Отменить</a>
    <?php } ?>

    <?php if ($model->status != $model::STATUS_NEED_EDIT) { ?>
        <button type="button"
                class="btn btn-dark"
                data-bs-toggle="modal"
                data-bs-target="#remakeModalForm"
                style="background: #835819; color: #fff; border: 2px solid #835819;">Отправить на доработку</button>
    <?php } ?>

    <?php if ($model->status != $model::STATUS_PUBLISHED) { ?>
        <a href="<?= Url::to(['/tour-core/confirm', 'tourCoreId' => $model->id]) ?>"
           class="btn btn-primary"
           style="background: #009688; color: #fff; border: 2px solid #009688;">Одобрить</a>
    <?php } ?>
</div>

<?php if ($model->status != $model::STATUS_NEED_EDIT) { ?>
    <div class="modal fade" id="remakeModalForm" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title text-white">Что необходимо партнеру доработать в туре?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-white">
                    <div class="border p-4 rounded">
                        <?php $form = ActiveForm::begin(['action' => '/tour-core/remake/?tourCoreId=' . $model->id]); ?>
                            <div class="col-sm-12">
                                <?= $form->field($model, 'desc_for_edit')->textarea([
                                    'rows' => 3,
                                    'class' => 'form-control',
                                    'id' => 'inputAddress4',
                                    'placeholder' => 'Напишите пожалуйста подробнее',
                                    'style' => 'height: 300px;'
                                ])->label(false) ?>
                            </div>
                            <div class="row">
                                <label class="col-sm-3 mt-1 col-form-label"></label>
                                <div class="col-sm-12">
                                    <?= Html::submitButton('Отправить', ['class' => 'btn btn-light px-5']) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>