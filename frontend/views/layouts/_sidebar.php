<?php
/** @var $this View */

use frontend\widgets\Nav;
use yii\web\View;

?>
<div class="col-lg-3">
    <aside class="inner-page-sidebar">
        <?=
        Nav::widget([
            'options' => [
                'class' => 'inner-page-sidebar__menu d-block'
            ],
            'items' => [
                ['label' => 'Туры с перелетом', 'url' => ['tour/index']],
                //['label' => 'Туры без перелета', 'url' => ['tour/without-flight']],
                //['label' => 'Горящие туры', 'url' => ['tour/last-minute']],
                //['label' => 'Подать на визу', 'url' => ['visa/index']],
                //['label' => 'Групповые авиабилеты', 'url' => ['plane-flight/index']],
                //['label' => 'Трансфер', 'url' => ['transfer/index']],
                //['label' => 'Купить отель', 'url' => ['hotel/index']],
            ],
        ]);
        ?>
    </aside>
</div>
