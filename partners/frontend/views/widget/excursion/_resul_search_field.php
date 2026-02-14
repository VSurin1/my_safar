<?php

use common\models\City;

/* @var $cities City */
?>

<div class="hr-dashed my-6 opacity-50"></div>
<?php if (empty($cities)) { ?>
    <p class="mb-4 clr-neutral-700 fs-20 fw-medium"> Нет рузультатов поиска </p>
<?php } else { ?>
    <p class="mb-4 clr-neutral-700 fs-20 fw-medium"> Рузультаты поиска </p>
<?php } ?>

<ul class="list gap-3">
    <?php foreach ($cities as $key => $city) { ?>
        <li>
            <div class="d-flex align-items-center gap-3">
                <input class="checkboxExcursionSearch custom-checkbox custom-checkbox--rounded flex-shrink-0" type="checkbox" id="widget-search-city-<?= $key ?>" value="<?= $city->id ?>">
                <label class="clr-neutral-500 flex-grow-1 d-flex align-items-center justify-content-between" for="widget-search-city-<?= $key ?>">
                    <span class="d-inline-block"> <?= $city->title ?> </span>
                </label>
            </div>
        </li>
    <?php } ?>
</ul>
