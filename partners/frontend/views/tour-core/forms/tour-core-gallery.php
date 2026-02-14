<?php

use kartik\form\ActiveForm;

/* @var $tourCoreGallery common\models\tour\TourCoreGallery */
/* @var $tourCoreModel common\models\TourCore */
/* @var $form ActiveForm */
?>

<h6 class="mb-0 text-uppercase">Галерея</h6>
<hr />
<div class="mb-3">
    <?= $form->field($tourCoreGallery, 'src[]', [
        'labelOptions' => ['class' => 'form-label'],
    ])->fileInput([
        'accept' => 'image/*',
        'multiple' => true,
        'id' => 'image-uploadify',
    ])->label('Вы можете выбрать несколько фотографий') ?>
</div>

<div class="mb-3">
    <div class="images tour-core-main-image-preview tour-image-gallery">
        <?php foreach ($tourCoreModel->tourCoreGallery as $item) { ?>
            <div class="imageuploadify-container" style="margin-left: 9px;">
                <button type="button" class="btn btn-danger bx bx-x tour-core-main-image-btn"></button>
                <div class="imageuploadify-details" style="opacity: 0;">
                    <span>745e9cdc76ffef9a8c1ae15e3f2e8cf9__1677623353 (1).png</span>
                    <span>image/png</span>
                    <span>54219</span>
                </div>
                <img src="<?= $item->getImgLink() ?>" class="tour-core-main-image-img">
                <input type="hidden" name="TourCoreGallery[id][]" value="<?= $item->id ?>">
            </div>
        <?php } ?>
        <div style="clear: both"></div>
    </div>
</div>
