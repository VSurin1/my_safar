<?php
use common\models\Page;

$model = Page::findOne(['slug' => 'rules-using-site']);
?>
<div class="popupPage popup-page-rules-using-site">
    <div class="popup">
        <div class="popup__close">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"
                 xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                <path
                        d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                </path>
            </svg>
        </div>
        <h2 class="popup__title">
            <?= $model->title ?>
        </h2>
        <div class="popup__body">
            <?php if ($model->is_pdf_content) { ?>
                <iframe src="<?= $model->getPdf() ?>" style="width:100%; height:600px; border:none;"></iframe>
            <?php } else { ?>
                <?= $model->content ?>
            <?php } ?>
        </div>
    </div>
</div>

<style>
    .popupPage iframe {
        height: 100% !important;
    }
</style>