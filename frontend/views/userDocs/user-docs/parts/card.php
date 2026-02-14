<?php

use common\models\user\UserDocs;

/* @var $modelUserDocs UserDocs */
?>

<div class="card card-light card-outline">
    <div class="card-header">
        <h5 class="card-title"><?= $modelUserDocs->file_name ?></h5>
        <?php if ($modelUserDocs->user_id == $modelUserDocs->user_created_id) { ?>
            <div class="card-tools">
<!--                <a href="#"-->
<!--                   class="btn btn-tool"-->
<!--                   data-toggle="modal"-->
<!--                   data-target="#modal-form-update--><?php //= $modelUserDocs->type ?><!--"-->
<!--                >-->
<!--                    <i class="fas fa-pen"></i>-->
<!--                </a>-->

                <a href="delete/?id=<?= $modelUserDocs->id ?>" class="btn btn-tool">
                    <i class="fa fa-trash" aria-hidden="true"></i>
                </a>
            </div>
        <?php } ?>
    </div>
    <div class="card-body">
        <p><?= $modelUserDocs->file_desc ?></p>
        <button type="button" class="btn btn-block btn-default btn-xs"
                style="width: 100px; display: block; margin-left: auto;" data-toggle="modal"
                data-target="#modal-default-view-<?= $modelUserDocs->id ?>">Смотреть</button>
    </div>
</div>

<?= $this->render('model-view-file', ['modelUserDocs' => $modelUserDocs]) ?>

<?= $this->render('modal-form', [
    'type' => $modelUserDocs->type,
    'modelUserDocs' => $modelUserDocs,
    'typeForm' => 'update',
]) ?>
