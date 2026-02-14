<?php

use yii\helpers\Html;

/* @var $aviaDirectionServices common\models\avia\AviaDirectionService[] */
/* @var $aviaDirectionMark common\models\avia\AviaDirectionMark[] */
/* @var $aviaDirectionVoucherNote common\models\avia\AviaDirectionVoucherNote[] */
/* @var $aviaDirectionAgentPrices common\models\avia\AviaDirectionAgentPrices[] */
/* @var $model common\models\avia\AviaDirection */
/* @var $modelAviaTicketSearch common\models\avia\search\AviaTicketSearch */
/* @var $aviaTicketDataProvider yii\data\ActiveDataProvider */
/* @var $this yii\web\View */

$this->title = 'Редактирование направления: ' . $model->getTitle();
$this->params['breadcrumbs'][] = ['label' => 'Направление', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->getTitle(), 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="avia-direction-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'aviaDirectionMark' => $aviaDirectionMark,
        'aviaDirectionServices' => $aviaDirectionServices,
        'aviaDirectionVoucherNote' => $aviaDirectionVoucherNote,
        'aviaDirectionAgentPrices' => $aviaDirectionAgentPrices,
    ]) ?>

    <p>
        <?= Html::a('Добавить авиабилет', ['avia/ticket/create', 'aviaDirectionId' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>

    <?= $this->render('ticket-index', [
        'modelAviaTicketSearch' => $modelAviaTicketSearch,
        'aviaTicketDataProvider' => $aviaTicketDataProvider,
    ])?>
</div>
