<?php

use common\models\service\AdditionalService;

/* @var $model AdditionalService */
?>

<div class="owl-carousel">
    <?php foreach ($model->additionalServiceGallery as $sliderItem) { ?>
        <div class="slider-item" data-additional-service="<?= $sliderItem->additional_service_id ?>">
            <img src="<?= $sliderItem->imgLink ?>" alt="slider-item" class="additional-service-img">
        </div>
    <?php } ?>
</div>