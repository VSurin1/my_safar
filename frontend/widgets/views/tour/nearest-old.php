<?php
use common\models\tour\TourNearest;

/** @var $model TourNearest */
?>

<div class="actualdate">
    <div class="actualdate__close">x</div>
    <div class="actualdate__box">
        <h3 class="actualdate__title">
            Ближайшие актуальные даты
        </h3>
        <div class="actualdate__items">
            <?php foreach ($model as $item) { ?>
                <div class="actualdate__item">
                    <div class="actualdate__data">
                        <?= $item->dateFormat ?>
                    </div>
                    <h4 class="actualdate__subtitle">
                        <?= $item->title ?>
                    </h4>
                    <div class="actualdate__description">
                        <?= $item->desc ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>