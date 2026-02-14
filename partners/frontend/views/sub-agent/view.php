<?php

use partners\frontend\models\User;
use partners\frontend\models\search\PaUserTransactionSearch;
use yii\helpers\Url;
use yii\helpers\Html;

/* @var $model User */
/* @var $modelPaUserTransaction PaUserTransactionSearch */

$this->title = 'Мои субагенты ' . $model->fullName;
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to('/sub-agent/index') ?>">Мои субагенты</a></li>
                <li class="breadcrumb-item"><?= $this->title ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="row g-0">
        <div class="col-md-12">
            <div class="card-body">
                <h4 class="card-title"><?= $model->fullName ?></h4>
                <div class="d-flex gap-3 py-3">
                    <div>ID <?= $model->id ?></div>
                </div>
                <p class="card-text fs-6">Информация:</p>
                <dl class="row">
                    <dt class="col-sm-3">Почта:</dt>
                    <dd class="col-sm-9"><?= $model->email ?></dd>
                    <dt class="col-sm-3">Номер телефона</dt>
                    <dd class="col-sm-9"><?= $model->phone ?></dd>
                    <dt class="col-sm-3">Баланс</dt>
                    <dd class="col-sm-9">
                        <?= $modelPaUserTransaction->getEarnedFormat($model->id); ?>
                    </dd>
                </dl>
            </div>
        </div>
        <div class="col-md-12 mb-3 d-flex align-content-center">
            <?= Html::button('Пополнить баланс', [
                'class' => 'btn btn-success btn_member_balance',
                'style' => 'margin-left: 15px; margin-right: 15px',
                'data-toggle' => 'modal',
                'data-target' => '#modal-sm',
            ]) ?>

            <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="btn btn-success submit-btn-style-1" style="margin-right: 15px;">
                Редактировать
            </a>
        </div>
    </div>
</div>

<?= $this->render('parts/_form_top_up_balance', ['modelUserTransaction' => $modelPaUserTransaction]) ?>

<?php
$this->registerJs("    
    $('.btn_member_balance').on('click', function() {        
        $('#modal-member_balance').addClass('in');
        $('#modal-member_balance').removeClass('fade');
        $('#modal-member_balance').show();
    });
    
    $('#modal-member_balance .close').on('click', function() {        
        $('#modal-member_balance').addClass('fade');
        $('#modal-member_balance').removeClass('in');
        $('#modal-member_balance').hide();
    });
", yii\web\View::POS_READY);
?>