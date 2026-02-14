<?php

use common\models\User;

/* @var User $modelUser */
/* @var integer $key */
?>
<a class="contact-tab-<?= $modelUser->id ?> nav-link <?= $key === 0 ? 'active' : ''?>" id="v-pills-user-tab-<?= $modelUser->id ?>" data-bs-toggle="pill" onclick="activeDiv(<?= $modelUser->id ?>)" href="#v-pills-user-<?= $modelUser->id ?>" role="tab" aria-controls="v-pills-user-<?= $modelUser->id ?>" aria-selected="true">
    <div class="media" style='position: relative;'>
        <?php $avatar = $modelUser->userDetail->getAvatar() ?>
        <?php if (!$avatar['isDefaultImage']) { ?>
            <img src="<?= $avatar['src'] ?>" class="img-50 img-fluid m-r-20 rounded-circle update_img_0" alt="User Image">
        <?php } else { ?>
            <img class="img-50 img-fluid m-r-20 rounded-circle update_img_0" src="<?= $avatar['src'] ?>" alt="">
        <?php } ?>
        <div class="media-body">
            <h6>
                <span class="first_name_0"><?= $modelUser->userDetail->getFullName() ?></span>
            </h6>
            <p class="email_add_0"><?= $modelUser->email  ?></p>
            <?php if ($modelUser->status === User::STATUS_ACTIVE) { ?>
                <div class="status-enabled" style=" position: absolute; right: 0px; top: 0px; padding: 2px 5px; color: #fff; font-size: 8px; background: var(--red-color); display: inline-block; font-weight: 500; ">
                    <?= Yii::t('app', 'Активирован') ?>
                </div>
            <?php } else { ?>
                <div class="status-enabled" style="position: absolute;right: 0;top: 0px;padding: 2px 5px;color: #fff;font-size: 8px;background: #d89430;display: inline-block;font-weight: 500;">
                    <?= Yii::t('app', 'Почта не подтверждена') ?>
                </div>
            <?php } ?>
        </div>
    </div>
</a>