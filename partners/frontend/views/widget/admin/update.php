<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\widget\Widget */

$this->title = 'Редактирования';
?>

<div class="page-widget page-widget-update">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <?= Html::a('<i class="bx bx-home-alt"></i>', ['/']) ?>
                    </li>
                    <li class="breadcrumb-item">
                        <?= Html::a('Виджеты', ['index']) ?>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= $this->title ?>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h5 class="card-title"><?= Html::encode($this->title) ?></h5>
            <hr />
            <div class="form-body mt-4">
                <div id="smartwizard">
                    <?= $this->render('_form', [
                        'model' => $model,
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>
