<?php

use yii\helpers\Html;
use common\models\visa\VisaViewInfoAdvantage;
use common\models\visa\VisaViewInfoExtra;
use common\models\visa\VisaViewInfoPopup;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaView */
/* @var $modelVisaViewCountry common\models\visa\VisaViewCountry */
/* @var $visaViewInfoAdvantages VisaViewInfoAdvantage[] */
/* @var $visaViewInfoExtra VisaViewInfoExtra[] */
/* @var $visaViewInfoPopup VisaViewInfoPopup[] */

$this->title = 'Обновить вид visa: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Виды visa', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновление';
?>
<div class="visa-view-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'modelVisaViewCountry' => $modelVisaViewCountry,
        'visaViewInfoAdvantages' => $visaViewInfoAdvantages,
        'visaViewInfoExtra' => $visaViewInfoExtra,
        'visaViewInfoPopup' => $visaViewInfoPopup,
    ]) ?>
</div>
