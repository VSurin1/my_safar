<?php
/** @var $this View */

use frontend\widgets\Nav;
use yii\web\View;

?>
<div class="modal sidebar-modal fade" id="sidebar-modal" tabindex="-1" role="dialog" aria-labelledby="sidebar-modal"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <aside class="">
                    <?= Nav::widget([
                        'options' => [
                            'class' => 'inner-page-sidebar__menu d-block'
                        ],
                        'items' => [
                            ['label' => 'Туры с перелетом', 'url' => ['tour/index']],
                            ['label' => 'Туры без перелета', 'url' => ['tour/without-flight']],
                            ['label' => 'Подать на визу', 'url' => ['visa/index']],
                            //['label' => 'Групповые авиабилеты', 'url' => ['plane-flight/index']],
                            //['label' => 'Трансфер', 'url' => ['transfer/index']],
                            //['label' => 'Купить отель', 'url' => ['hotel/index']],
                        ],
                    ]); ?>
                </aside>
            </div>
        </div>
    </div>
</div>