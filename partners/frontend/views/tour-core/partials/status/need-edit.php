<?php

/* @var $content string */
/* @var $title string */
?>

<button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleDarkModall" style="background: transparent; border: transparent; margin: 0; padding: 0;">
    <div class="badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3">
        <i class="bx bxs-circle me-1" style="font-size: 12px;"></i>
        Нужны корректировки
    </div>
</button>

<div class="modal fade" id="exampleDarkModall" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-white"><?= $title ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white">
                <?= $content ?>
            </div>
        </div>
    </div>
</div>

<style>
    .modal-body {
        white-space: normal;
    }
</style>