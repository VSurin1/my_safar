<?php

use common\models\site\Site;

/* @var $model Site */
?>

<div class="modal-header">
    <h5 class="modal-title">Информация по сайту</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style=" opacity: 1; color: #bf0000;font-size: 23px;"></button>
</div>
<div class="modal-body">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-12">
                <div class="card-body">
                    <h4 class="card-title"><?= $model->name ?></h4>
                    <div class="d-flex gap-3 py-3">
                        <div>ID <?= $model->id ?></div>
                    </div>
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#osninfo" role="tab" aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round" class="feather feather-eye text-white">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>&nbsp;&nbsp;
                                    </div>
                                    <div class="tab-title">Основная информация</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="osninfo" role="tabpanel">
                            <dl class="row">
                                <dt class="col-sm-3">Сайт</dt>
                                <dd class="col-sm-9"><?= $model->site ?></dd>
                                <dt class="col-sm-3">Стату</dt>
                                <dd class="col-sm-9"><?= $model->statusText ?></dd>
                                <br><br><br>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>