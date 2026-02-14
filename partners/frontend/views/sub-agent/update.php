<?php

use partners\frontend\models\User;
use yii\helpers\Url;

/* @var $model User */
/* @var $memberRoles array */

$this->title = 'Редактировать субагента: ' . $model->fullName;
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to('/sub-agent/index') ?>">Мои субагенты</a></li>
                <li class="breadcrumb-item active" aria-current="page">Редактирование</li>
            </ol>
        </nav>
    </div>
</div>
<div class="card">
    <div class="card-body p-4">
        <h5 class="card-title">
            Редактирование доступов для субагента
        </h5>

        <hr />

        <?= $this->render('_form', [
            'model' => $model,
            'memberRoles' => $memberRoles,
        ]) ?>
    </div>
</div>