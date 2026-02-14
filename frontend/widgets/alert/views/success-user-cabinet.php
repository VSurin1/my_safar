<?php

/* @var $body string */
/* @var $title string|null */
?>

<div class="modal fade show alert-modal-wrapper">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content_ctive">
            <div class="modal-header">
                <h5 class="modal-title"><?= $title ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?= $body ?>
            </div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show alert-modal-backdrop"></div>