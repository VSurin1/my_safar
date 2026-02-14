<?php

use \common\models\Tour;

/* @var $activeTours Tour */
?>

<div class="card-body">
    <ul class="nav nav-tabs mb-0" role="tablist" style="margin-bottom: 10px!important;">
        <?php foreach ($activeTours as $index => $tour) {
            $isActive = $index === 0 ? 'active' : '';
            $tabId = sprintf('tab-tour-%s', $tour->id);
        ?>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?= $isActive ?>" data-bs-toggle="tab" href="#<?= $tabId ?>" role="tab" aria-selected="true">
                    <div class="d-flex align-items-center">
                        <div class="tab-icon"><i class='bx bx-star font-18 me-1'></i></div>
                        <div class="tab-title"><?= Yii::$app->formatter->asDate($tour->start_date, 'MMM dd') ?></div>
                    </div>
                </a>
            </li>
        <?php } ?>
    </ul>
    <div class="tab-content pt-3">
        <?php foreach ($activeTours as $index => $tour) {
            $isActive = $index === 0 ? 'active' : '';
            $tabId = sprintf('tab-tour-%s', $tour->id);
        ?>
            <div class="tab-pane fade show <?= $isActive ?>" id="<?= $tabId ?>" role="tabpanel">
                <dl class="row">
                    <dt class="col-sm-3">Дата начала</dt>
                    <dd class="col-sm-9"><?= Yii::$app->formatter->asDate($tour->start_date, 'dd.MM.Y') ?></dd>
                    <dt class="col-sm-3">Количество мест</dt>
                    <dd class="col-sm-9"><?= $tour->number_of_seats ?></dd>
                    <?php if ($tour->price_percent) { ?>
                        <dt class="col-sm-3">Повышение или понижение стоимости на эту дату</dt>
                        <dd class="col-sm-9"><?= $tour->price_percent ?></dd>
                    <?php } ?>
                </dl>
                <ul class="nav nav-tabs" role="tablist" style="margin-top: 30px;">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" href="#prog-<?= $tour->id ?>" role="tab"
                           aria-selected="false">
                            <div class="d-flex align-items-center">
                                <div class="tab-icon">
                                </div>
                                <div class="tab-title">Проживание</div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#tra-<?= $tour->id ?>" role="tab"
                           aria-selected="false">
                            <div class="d-flex align-items-center">
                                <div class="tab-icon">
                                </div>
                                <div class="tab-title">Транспорт</div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#otppr-<?= $tour->id ?>" role="tab"
                           aria-selected="false">
                            <div class="d-flex align-items-center">
                                <div class="tab-icon">
                                </div>
                                <div class="tab-title">Отправление и прибытиe</div>
                            </div>
                        </a>
                    </li>
                </ul>
                <div class="tab-content py-3">
                    <div class="tab-pane fade show active" id="prog-<?= $tour->id ?>" role="tabpanel">
                        <?php foreach ($tour->tourAccommodation as $tourAccommodation) { ?>
                            <dl class="row">
                                <dt class="col-sm-3">Город</dt>
                                <dd class="col-sm-9"><?= $tourAccommodation->city ?></dd>
                                <dt class="col-sm-3">Регистрация</dt>
                                <dd class="col-sm-9"><?= Yii::$app->formatter->asDate($tourAccommodation->check_in, 'dd.MM.Y') ?></dd>
                                <dt class="col-sm-3">Еда</dt>
                                <dd class="col-sm-9"><?= $tourAccommodation->meal ?></dd>
                                <dt class="col-sm-3">Название отеля</dt>
                                <dd class="col-sm-9"><?= $tourAccommodation->name ?></dd>
                                <dt class="col-sm-3">Дата выезда</dt>
                                <dd class="col-sm-9"><?= Yii::$app->formatter->asDate($tourAccommodation->check_out, 'dd.MM.Y') ?></dd>
                                <dt class="col-sm-3">Тип комнаты</dt>
                                <dd class="col-sm-9"><?= $tourAccommodation->type_of_room ?></dd>
                            </dl>
                        <?php } ?>
                    </div>
                    <div class="tab-pane fade" id="tra-<?= $tour->id ?>" role="tabpanel">
                        <?php foreach ($tour->tourTransport as $tourTransport) { ?>
                            <dl class="row">
                                <dt class="col-sm-3">Откуда</dt>
                                <dd class="col-sm-9"><?= $tourTransport->from ?></dd>
                                <dt class="col-sm-3">Дата</dt>
                                <dd class="col-sm-9"><?= $tourTransport->date_time ?></dd>
                                <dt class="col-sm-3">Тип транспорта</dt>
                                <dd class="col-sm-9"><?= $tourTransport->bus ?></dd>
                                <dt class="col-sm-3">Куда</dt>
                                <dd class="col-sm-9"><?= $tourTransport->to ?></dd>
                                <dt class="col-sm-3">Номер рейса</dt>
                                <dd class="col-sm-9"><?= $tourTransport->flight_number ?></dd>
                            </dl>
                        <?php } ?>
                    </div>
                    <div class="tab-pane fade" id="otppr-<?= $tour->id ?>" role="tabpanel">
                        <?php if ($tour->tourBasketInfoVoyage) { ?>
                            <dl class="row" style="margin-bottom: 0">
                                <dt class="col-sm-3">Рейс</dt>
                                <dd class="col-sm-9"><?= $tour->tourBasketInfoVoyage[0]->title ?? '' ?></dd>
                                <dt class="col-sm-3">Время пути</dt>
                                <dd class="col-sm-9"><?= $tour->tourBasketInfoVoyage[1]->title ?? '' ?></dd>
                                <dt class="col-sm-3">Авиакомпания</dt>
                                <dd class="col-sm-9"><?= $tour->tourBasketInfoVoyage[1]->airlines ?? '' ?></dd>
                            </dl>
                        <?php } ?>

                        <?php foreach ($tour->tourAirline as $tourAirline) { ?>
                            <dl class="row">
                                <dt class="col-sm-3">Время отправления</dt>
                                <dd class="col-sm-9"><?= $tourAirline->time_departure ?></dd>
                                <dt class="col-sm-3">Время прибытия</dt>
                                <dd class="col-sm-9"><?= $tourAirline->time_arrival ?></dd>
                                <dt class="col-sm-3">Город отправления</dt>
                                <dd class="col-sm-9"><?= $tourAirline->cityFrom->title ?? '' ?></dd>
                                <dt class="col-sm-3">Город прибытия</dt>
                                <dd class="col-sm-9"><?= $tourAirline->cityTo->title ?? '' ?></dd>
                                <dt class="col-sm-3">Рейс</dt>
                                <dd class="col-sm-9"><?= $tourAirline->flight_name ?></dd>
                                <dt class="col-sm-3">Название авиакомании</dt>
                                <dd class="col-sm-9"><?= $tourAirline->company_name ?></dd>
                            </dl>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>