<?php

use kartik\form\ActiveForm;

/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreModel common\models\TourCore */
/* @var $form ActiveForm */
?>

<h3>Информация по туру</h3>
<br>
<div class="col-xl-12">
    <h6 class="mb-0 text-uppercase">Главное фото</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <?= $form->field($tourCoreModel, 'img', [
                'labelOptions' => ['class' => 'form-label'],
            ])->fileInput([
                'class' => 'd-none',
                'id' => 'tour-core-main-image-file_input',
            ])->label(false) ?>

            <div class="ff_fileupload_wrap wrapper-tour-core-main-image-file_input">
                <div class="ff_fileupload_dropzone_wrap">
                    <button class="ff_fileupload_dropzone" type="button" aria-label="Browse, drag-and-drop, or paste files to upload"></button>
                    <div class="ff_fileupload_dropzone_tools"></div>
                </div>
                <table class="ff_fileupload_uploads"></table>
            </div>

            <div class="images tour-core-main-image-preview" style="<?= empty($tourCoreModel->img) ? 'display: none' : ''; ?>">
                <div class="imageuploadify-container" style="margin-left: 9px;">
                    <!-- <button type="button" class="btn btn-danger bx bx-x tour-core-main-image-btn"></button> -->
                    <div class="imageuploadify-details" style="opacity: 0;">
                        <span>745e9cdc76ffef9a8c1ae15e3f2e8cf9__1677623353 (1).png</span>
                        <span>image/png</span>
                        <span>54219</span>
                    </div>
                    <img src="<?= $tourCoreModel->getImgLink() ?>" class="tour-core-main-image-img">
                </div>
            </div>
        </div>
    </div>
</div>


<style>
    .images .imageuploadify-container {
        width: 100px;
        height: 100px;
        position: relative;
        overflow: hidden;
        margin-bottom: 1em;
        float: left;
        border-radius: 12px;
        box-shadow: 0 0 4px 0 #888;
        margin-top: 30px;
    }
    .images .imageuploadify-container img {
        height: 100px;
        left: 50%;
        position: absolute;
        top: 50%;
        transform: translate(-50%, -50%);
        width: auto;
    }
    .images .imageuploadify-container .imageuploadify-details {
        position: absolute;
        top: 0;
        padding-top: 20px;
        width: 100%;
        height: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        background: rgba(255, 255, 255, .5);
        z-index: 2;
        opacity: 0;
    }
    .images .imageuploadify-details span {
        display: block;
    }
    .images .imageuploadify-container .imageuploadify-details span {
        display: block;
    }
    .images .imageuploadify-container button.btn-danger {
        position: absolute;
        top: 3px;
        right: 3px;
        width: 20px;
        height: 20px;
        border-radius: 15px;
        font-size: 10px;
        line-height: 1.42;
        padding: 2px 0;
        text-align: center;
        z-index: 3;
    }
</style>