<?php

use common\models\user\UserDocs;

/* @var $modelUserDocs UserDocs */
?>

<div class="modal fade" id="modal-default-view-<?= $modelUserDocs->id ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?= $modelUserDocs->file_name ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover text-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Название</th>
                                            <th style="width: 200px;">Действие</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="width: 480px; white-space: normal;"><?= $modelUserDocs->file_desc ?></td>
                                            <td style="display: flex; align-items: center;">
                                                <a href="user-docs/download/?id=<?= $modelUserDocs->id ?>" type="button" class="btn btn-block btn-success"
                                                        style="width: 100px; text-align: center; height: 35px; display: flex; align-items: center; justify-content: center;" target="_blank">Скачать</a>
                                                <a href="user-docs/print-file/?id=<?= $modelUserDocs->id ?>" type="button" class="btn btn-info"
                                                        style="width: 110px; text-align: center; height: 35px; display: flex; align-items: center; justify-content: center; margin-left: 8px;">Распечатать</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>