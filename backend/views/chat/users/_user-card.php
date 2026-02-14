<?php

/* @var $modelChat common\models\chat\Chat | common\models\chat\ChatGuest */
?>

<?php if($modelChat instanceof common\models\chat\Chat) { ?>
    <?= $this->render('_user-card--default', ['modelChat' => $modelChat]) ?>
<?php } elseif($modelChat instanceof common\models\chat\ChatGuest) { ?>
    <?= $this->render('_user-card--guest', ['modelChat' => $modelChat]) ?>
<?php } ?>
