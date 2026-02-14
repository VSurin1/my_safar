<?php

/* @var $commission float */
?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
    <div class="col">
        <div class="card radius-10 bg-success bg-gradient">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-white">Заработано</p>
                        <h4 class="my-1 text-white"><?= Yii::$app->formatter->asCurrency($commission, 'USD') ?></h4>
                    </div>
                    <div class="text-white ms-auto font-35">
                        <i class='bx bx-dollar'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>