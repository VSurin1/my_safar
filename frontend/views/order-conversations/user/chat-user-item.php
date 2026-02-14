<?php

use common\models\order_conversation\OrderConversation;

/* @var $userImg string */
/* @var $model OrderConversation */
?>

<li class="clearfix">
    <div class="message other-message pull-right">
        <img class="rounded-circle float-end chat-user-img img-30" src="<?= $userImg ?>" style="height: 30px; object-fit: cover">

        <div class="message-data">
            <span class="message-data-time"><?= $model->user->userDetail->getFullName() ?></span> <br>
            <span class="message-data-time"><?= date('h:i', $model->created_at) ?></span>
        </div>

        <?= $model->message ?>
    </div>
</li>