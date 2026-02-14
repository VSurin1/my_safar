<?php

use common\models\user\UserDocs;

/* @var $modelUserDocs UserDocs */
?>

<div class="modal fade" id="modal-default-view-<?= $modelUserDocs->id ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-content">
                <div class="modal-header">  
                <h5 class="modal-title"><?= $modelUserDocs->file_name ?></h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <p><?= $modelUserDocs->file_desc ?></p>
                    <a href="download/?id=<?= $modelUserDocs->id ?>" type="button" class="btn btn-success btn-sm btn-block active"
                            style="width: 215px; text-align: center; height: 35px; display: flex; align-items: center; justify-content: center;" target="_blank"><span class="icon-import"></span>Загрузить документ</a>
                    <a href="print-file/?id=<?= $modelUserDocs->id ?>" type="button" class="btn btn-info btn-sm btn-block active"
                            style="width: 230px; text-align: center; height: 35px; display: flex; align-items: center; justify-content: center;"><span class="icon-import"></span>Распечатать документ</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>

.icon-import {
    padding: 0 5px 0 0;
}

</style>