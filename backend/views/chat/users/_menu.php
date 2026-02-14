<?php

use yii\helpers\Html;
use common\models\chat\ChatDepartment;

/* @var $type int */
/* @var $chatDepartment common\models\chat\ChatDepartment */
/* @var $chatDepartmentDataProvider backend\models\search\chat\ChatDepartmentSearch */
?>

<div class="chat-menu chat__border">
    <div class="chat-menu__title">
        Отделы
    </div>
    <?php foreach ($chatDepartmentDataProvider->getModels() as $model) { ?>
        <div class="chat-menu__item <?= ($model->id == Yii::$app->request->get('chatDepartmentId')) ? 'chat-menu__item-active' : ''?>" data-department-id="<?= $model->id ?>">
            <?php if ($model->type == ChatDepartment::TYPE_TRASH) {?>
                <?php $textLink = '<img src="/img/icons/trash.png"><span>' . $model->name . '</span>' ?>
            <?php } else { ?>
                <?php $textLink = '<img src="/img/icons/message.png"><span>' . $model->name . '</span>' ?>
            <?php } ?>

            <?= Html::a($textLink, ['chat/users', 'chatDepartmentId' => $model->id]) ?>

            <?php if ($model->countUserNewChatMessage > 0) { ?>
                <div class="chat__item-count"><?= $model->countUserNewChatMessage ?></div>
            <?php } ?>
        </div>
    <?php } ?>
</div>