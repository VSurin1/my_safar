<?php

use yii\widgets\ActiveForm;
use common\models\Messages;

/* @var $this yii\web\View */
/* @var Messages[] $messages */
/* @var Messages $modelMessages */
?>

<div class="row">
    <div class="col-lg-12 connectedSortable ui-sortable">
        <div class="card direct-chat direct-chat-primary">
            <div class="card-header ui-sortable-handle" style="cursor: move;">
                <h3 class="card-title">Чат</h3>
            </div>

            <div class="card-body">
                <div class="direct-chat-messages" style="height: 370px">
                    <?php foreach ($messages as $item) { ?>
                        <?php $typePosition = ($item->manager_id == $item->author_id) ? 'right' : ''; ?>
                        <?php
                        $user = $item->managerDetail;
                        if ($item->user_id == $item->author_id) {
                            $user = $item->userDetail;
                        }
                        ?>

                        <div class="direct-chat-msg <?= $typePosition ?>">
                            <div class="direct-chat-infos clearfix">
                                <span class="direct-chat-name float-<?= $typePosition ?>"><?= $user->full_name ?></span>
                                <span class="direct-chat-timestamp float-<?= ($typePosition == '') ? 'right' : 'left' ?>">
                                            <?= Yii::$app->formatter->asDatetime($item->created_at, 'php:Y.d.m D H:i') ?>
                                        </span>
                            </div>

                            <?php if ($typePosition == '') { ?>
                                <img class="direct-chat-img" src="<?= Yii::$app->params['frontSite'] ?>/img/dashboard/Support.png" alt="message user image">
                            <?php } else { ?>
                                <img class="direct-chat-img" src="https://adminlte.io/themes/v3/dist/img/user3-128x128.jpg" alt="message user image">
                            <?php } ?>
                                
                            <div class="direct-chat-text">
                                <?= $item->text ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="card-footer">
                <?php $form = ActiveForm::begin(); ?>
                <?= $form->field($modelMessages, 'text')->textarea(['rows' => 5, 'cols' => 30]) ?>
                <div class="input-group mt-3 justify-content-end d-flex">
                    <button type="submit" class="btn btn-primary pl-5 pr-5">Отправить</button>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>