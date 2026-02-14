<?php

use yii\helpers\Html;
use common\models\transfer\TransferBasketInfoAdvantage;
use common\models\transfer\TransferBasketInfoExtra;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\Transfer */
/* @var $transferBasketInfoAdvantages TransferBasketInfoAdvantage[] */
/* @var $transferBasketInfoExtra TransferBasketInfoExtra[] */

$this->title = 'Редактировать трансфер: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Трансферы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="transfer-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'transferBasketInfoAdvantages' => $transferBasketInfoAdvantages,
        'transferBasketInfoExtra' => $transferBasketInfoExtra,
    ]) ?>
</div>
