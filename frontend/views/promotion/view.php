<?php
/** @var $this View */

/** @var $model DiscountPage */
/** @var $prev DiscountPage|null */

/** @var $next DiscountPage|null */

use common\models\DiscountPage;
use yii\helpers\Html;
use yii\web\View;

$this->title = 'Детали акции';
?>

<section class="stocks-single-wrapper inner-page-wrapper">
    <div class="">
        <div class="container">
            <div class="stocks-single-wrapper__inner">
                <div class="pc">
                    <div class="breadcrumbs">
                        <ul>
                            <li>
                                <a href="#">
                                    Акции
                                </a>
                            </li>
                            <li>
                                Детали акции
                            </li>
                        </ul>
                    </div>
                </div>
                <h1 class="stocks-single__title">
                    <?= $model->title ?>
                </h1>
                <div class="stocks-single__content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="stocks-single__content-img">
                                <img src="<?= $model->imageUrl ?>" alt="#">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="stocks-single__content-date">
                                <?= date('d/m/Y', strtotime($model->date)) ?>
                            </div>
                            <p class="stocks-single__content-text">
                                <?= $model->content ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="stocks-single__nav">
                    <?php
                    if ($prev) {
                        echo Html::a('Предыдущая', ['promotion/view', 'id' => $prev->id]);
                    } else {
                        echo Html::a('Предыдущая', ['promotion/index']);
                    }
                    ?>

                    <?php
                    if ($next) {
                        echo Html::a('Следующая', ['promotion/view', 'id' => $next->id]);
                    } else {
                        echo Html::a('Следующая', ['promotion/index']);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>