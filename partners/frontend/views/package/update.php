<?php

use yii\helpers\Url;

/* @var $model common\models\Package */
/* @var $packageCountry common\models\PackageCountry */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="<?= Url::to('/package/index') ?>">Пакеты</a></li>
                <li class="breadcrumb-item active" aria-current="page">Редактирование</li>
            </ol>
        </nav>
    </div>
</div>
<div class="card">
    <div class="card-body p-4">
        <h5 class="card-title">Редактирование пакета</h5>
        <hr />

        <?= $this->render('_form', ['model' => $model, 'packageCountry' => $packageCountry, 'form' => $form]) ?>
    </div>
</div>