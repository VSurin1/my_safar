<?php
/* @var $this yii\web\View */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */

use yii\helpers\Html;

$this->title = 'Добавление гида';
$this->params['breadcrumbs'][] = ['label' => 'Гиды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
    'model', 'modelGuideItems'
    )) ?>

</div>
