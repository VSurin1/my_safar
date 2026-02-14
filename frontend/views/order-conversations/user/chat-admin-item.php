<?php

use common\models\order_conversation\OrderConversation;

/* @var $model OrderConversation */

$isNewMessage = $model->status === $model::STATUS_NEW;
$class = $isNewMessage ? 'order_conversation_message_new' : 'order_conversation_message_read';
$dataId = $isNewMessage ? 'data-id="' . $model->id . '"' : '';
?>

<li <?= $dataId ?> class="<?= $class ?>">
    <div class="message my-message">
        <img class="rounded-circle float-start chat-user-img img-30" src="<?= Yii::$app->params['frontSite'] ?>/img/site/users/avatars/support.png" style="height: auto">
        <div class="message-data text-end">
            <span class="message-data-time">
                <?= !empty($model->user->userDetail) ? $model->user->userDetail->getFullName() : '' ?>
            </span> <br>
            <span class="message-data-time"><?= date('h:i', $model->created_at) ?></span>
        </div>

        <?= $model->message ?>
    </div>
</li>