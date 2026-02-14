<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */

$this->title = 'Редактирование гида: ' . $model->leader_group;
$this->params['breadcrumbs'][] = ['label' => 'гиды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->leader_group, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>

<div class="tour-core-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
        'model', 'modelGuideItems'
    )) ?>

</div>
