<?php

use backend\assets\UserDocs\UserDocsAsset;
use common\models\user\UserDocs;
use yii\data\ActiveDataProvider;
use common\models\search\UserDocs as UserDocsSearch;

/* @var $modelUserDocs UserDocs */
/* @var $modelSearchUserDocs UserDocsSearch */
/* @var $dataProviderUserDocs ActiveDataProvider */
/* @var $result array */

$typeFormCreate = 'create';
$typeFormUpdate = 'update';
UserDocsAsset::register($this);
?>

<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1>Документы пользователя</h1>
            </div>
        </div>
    </div>
</section>
<section class="content kanban pb-3">
    <div class="container-fluid h-100 w-100">
        <div class="card card-row card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    Билеты
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($result[$modelSearchUserDocs::TYPE_TICKET])): ?>
                    <?php foreach ($result[$modelSearchUserDocs::TYPE_TICKET] as $item): ?>
                        <?= $this->render('parts/card', ['modelUserDocs' => $item]) ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_TICKET,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormCreate,
                ]) ?>

                <button type="button" class="btn btn-block btn-success" data-toggle="modal"
                        data-target="#modal-form-<?= $typeFormCreate . $modelSearchUserDocs::TYPE_TICKET ?>">Добавить документ</button>
            </div>
        </div>
        <div class="card card-row card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    Ваучеры
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($result[$modelSearchUserDocs::TYPE_VOUCHER])): ?>
                    <?php foreach ($result[$modelSearchUserDocs::TYPE_VOUCHER] as $item): ?>
                        <?= $this->render('parts/card', ['modelUserDocs' => $item]) ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_VOUCHER,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormCreate,
                ]) ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_VOUCHER,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormUpdate,
                ]) ?>

                <button type="button" class="btn btn-block btn-success" data-toggle="modal"
                        data-target="#modal-form-<?= $typeFormCreate . $modelSearchUserDocs::TYPE_VOUCHER ?>">Добавить документ</button>
            </div>
        </div>
        <div class="card card-row card-default">
            <div class="card-header bg-info">
                <h3 class="card-title">
                    Памятки
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($result[$modelSearchUserDocs::TYPE_NOTE])): ?>
                    <?php foreach ($result[$modelSearchUserDocs::TYPE_NOTE] as $item): ?>
                        <?= $this->render('parts/card', ['modelUserDocs' => $item]) ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_NOTE,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormCreate,
                ]) ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_NOTE,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormUpdate,
                ]) ?>

                <button type="button" class="btn btn-block btn-success" data-toggle="modal"
                        data-target="#modal-form-<?= $typeFormCreate . $modelSearchUserDocs::TYPE_NOTE ?>">Добавить документ</button>
            </div>
        </div>
        <div class="card card-row card-success">
            <div class="card-header">
                <h3 class="card-title">
                    Дополнительные материалы
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($result[$modelSearchUserDocs::TYPE_DOP_MATERIAL])): ?>
                    <?php foreach ($result[$modelSearchUserDocs::TYPE_DOP_MATERIAL] as $item): ?>
                        <?= $this->render('parts/card', ['modelUserDocs' => $item]) ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_DOP_MATERIAL,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormCreate,
                ]) ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_DOP_MATERIAL,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormUpdate,
                ]) ?>

                <button type="button" class="btn btn-block btn-success" data-toggle="modal"
                        data-target="#modal-form-<?= $typeFormCreate . $modelSearchUserDocs::TYPE_DOP_MATERIAL ?>">Добавить документ</button>
            </div>
        </div>
        <div class="card card-row card-success card-visa">
            <div class="card-header">
                <h3 class="card-title">
                    Виза
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($result[$modelSearchUserDocs::TYPE_VISA])): ?>
                    <?php foreach ($result[$modelSearchUserDocs::TYPE_VISA] as $item): ?>
                        <?= $this->render('parts/card', ['modelUserDocs' => $item]) ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_VISA,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormCreate,
                ]) ?>

                <?= $this->render('parts/modal-form', [
                    'type' => $modelSearchUserDocs::TYPE_VISA,
                    'modelUserDocs' => $modelUserDocs,
                    'typeForm' => $typeFormUpdate,
                ]) ?>

                <button type="button" class="btn btn-block btn-success btn-visa" data-toggle="modal"
                        data-target="#modal-form-<?= $typeFormCreate . $modelSearchUserDocs::TYPE_VISA ?>">Добавить документ</button>
            </div>
        </div>
    </div>
</section>


