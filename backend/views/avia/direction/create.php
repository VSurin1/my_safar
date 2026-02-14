<?php

use yii\helpers\Html;


/* @var $aviaDirectionServices common\models\avia\AviaDirectionService[] */
/* @var $aviaDirectionMark common\models\avia\AviaDirectionMark[] */
/* @var $aviaDirectionVoucherNote common\models\avia\AviaDirectionVoucherNote[] */
/* @var $aviaDirectionAgentPrices common\models\avia\AviaDirectionAgentPrices[] */
/* @var $model common\models\avia\AviaDirection */
/* @var $this yii\web\View */

$this->title = 'Добавление направления';
$this->params['breadcrumbs'][] = ['label' => 'Направления', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avia-direction-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'aviaDirectionMark' => $aviaDirectionMark,
        'aviaDirectionServices' => $aviaDirectionServices,
        'aviaDirectionVoucherNote' => $aviaDirectionVoucherNote,
        'aviaDirectionAgentPrices' => $aviaDirectionAgentPrices,
    ]) ?>
</div>
