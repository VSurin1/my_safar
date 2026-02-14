<?php

use yii\helpers\Html;

$this->title = 'Здравствуйте, ' . $data['user']['companyName'];
$this->params['breadcrumbs'][] = 'Старт';

$this->registerCssFile("@web/css/subscription/style-success-page.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);
$recentEntries = array_slice($data['history'], -2, 2);
?>

<div class="subscription-index success-subscription-page">
    <h1><?= Html::encode($this->title) ?></h1>

    <div style="padding-bottom: 120px;">
        <div class="row">
            <div class="col-md-12">
                <div class="tab-pane" id="timeline">
                    <div class="timeline timeline-inverse">
                        <?php foreach ($recentEntries as $item) { ?>
                            <?php if ($item['type'] === 'time') {  ?>
                                <div class="time-label">
                                    <span class="bg-green">
                                        <?= $item['date'] ?>
                                    </span>
                                </div>
                                <div style="margin-bottom: 32px;">
                                    <i class="fas fa-user bg-green"></i>
                                    <div class="timeline-item" style="border: transparent;">
                                        <span class="time"><i class="fas fa-clock"></i> <?= $item['created_at'] ?></span>
                                        <div class="callout callout-info">
                                            <h5><i class="fas fa-info"></i> Ваш профиль был обновлен</h5>
                                            Мы включили вам бесплатную пробную версию на
                                            <span><span class="badge badge-success">7 дней</span></span>
                                            <br>
                                            Вы можете полноценно пользоваться сервисом. Все необходимые доступы и информация были высланы Вам на почту.
                                            <br>
                                            Если возникнут вопросы будем рады Вам помочь
                                        </div>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="time-label">
                                    <span class="bg-red">
                                        <?= $item['date'] ?>
                                    </span>
                                </div>
                                <div style="margin-bottom: 42px;">
                                    <i class="fas fa-clock bg-gray"></i>
                                    <div class="timeline-item">
                                        <span class="time"><i class="fas fa-clock"></i> <?= $item['created_at'] ?></span>
                                        <h3 class="timeline-header no-border">
                                            <a href="#">Оплата тарифного плана</a>
                                            / Пробный период будет выключен и необходимо будет произвести оплату за тарифный план
                                        </h3>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>