<div class="direct-chat-msg <?= $right ? '' : 'right' ?>">
    <div class="direct-chat-infos clearfix">
        <span class="direct-chat-name <?= $right ? 'float-left' : 'float-right' ?>"><?= $right ? $message['admin']['name'] : Yii::$app->user->identity->username ?></span>
        <span class="direct-chat-timestamp <?= $right ? 'float-right' : 'float-left' ?>"><?= Yii::$app->formatter->asDatetime(strtotime($message['created_at']), 'php:d M g:i a'); ?></span>
    </div>
    <?php if ($right) { ?>
        <img class="direct-chat-img" src="/img/message/support.png"
             alt="Message User Image">
    <?php } else { ?>
        <img class="direct-chat-img" src="/img/message/user.png"
             alt="Message User Image">
    <?php } ?>
    <div class="direct-chat-text">
        <?= $message['message'] ?>
    </div>
</div>
