<?php
/* @var $this yii\web\View */
/* @var $model common\models\Excursion */

use yii\helpers\Html;

$this->title = 'Добавление экскурсии';
$this->params['breadcrumbs'][] = ['label' => 'Экскурсии', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
        'model', 'cities', 'countries', 'excursionGallery', 'excursionDaysInfo', 'excursionDaysRange', 'excursionDaysRangeRepeat'
    )) ?>

</div>
