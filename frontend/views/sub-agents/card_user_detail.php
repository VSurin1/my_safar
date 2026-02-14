<?php

use common\models\User;
use common\models\City;

/* @var User $modelUser */
/* @var integer $key */
?>
<div class="tab-pane contact-tab-<?= $modelUser->id ?> tab-content-child fade show <?= $key === 0 ? 'active' : ''?>" id="v-pills-user-<?= $modelUser->id ?>" role="tabpanel" aria-labelledby="v-pills-user-tab">
    <div class="profile-mail">
        <div class="media align-items-center">
            <?php $avatar = $modelUser->userDetail->getAvatar() ?>
            <?php if (!$avatar['isDefaultImage']) { ?>
                <img src="<?= $avatar['src'] ?>" class="img-100 img-fluid m-r-20 rounded-circle update_img_0" alt="User Image">
            <?php } else { ?>
                <img class="img-100 img-fluid m-r-20 rounded-circle update_img_0" src="<?= $avatar['src'] ?>" alt="">
            <?php } ?>
            <input class="updateimg" type="file" name="img" onchange="readURL(this,0)">
            <div class="media-body mt-0">
                <h5>
                    <span class="first_name_0"><?= $modelUser->userDetail->first_name ?></span>
                    <span class="last_name_0"><?= $modelUser->userDetail->last_name ?></span>
                </h5>
                <p class="email_add_0"><?= $modelUser->email ?></p>
                <ul>
                    <li>
                        <a href="javascript:void(0)" data-id="<?= $modelUser->id ?>" style="color: #d79430;" class="sub-agent__btn-show-form-update"><?= Yii::t('app', 'Редактировать') ?></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" onclick="history(<?= $modelUser->id ?>)"><?= Yii::t('app', 'Заказы') ?></a>
                    </li>
                    <li>
                        <a href="#" onclick="deleteContact(<?= $modelUser->id ?>)" style="color: #a01e14;"><?= Yii::t('app', 'Удалить субагента') ?></a>
                    </li>
                    <?php if ($modelUser->status !== User::STATUS_ACTIVE) { ?>
                        <li style=" border-left: 0px solid #f4f4f4; padding-left: 0px; margin-left: 0px; margin-top: 8px; ">
                            <a href="javascript:void(0)" onclick="sendMessageSubAgen(<?= $modelUser->id ?>)" class="sent-message"
                                style="background: #d79430;color: #ffffff;padding: 3px 8px;font-size: 10px;display: block;"
                            ><?= Yii::t('app', 'Отправить ссылку подтверждения повторно') ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="email-general">
            <h6 class="mb-3"><?= Yii::t('app', 'Подробнее') ?></h6>
            <ul>
                <li><?= Yii::t('app', 'Имя') ?> <span class="font-primary first_name_0"><?= $modelUser->userDetail->first_name ?></span></li>
                <li><?= Yii::t('app', 'Фамилия') ?> <span class="font-primary"><?= $modelUser->userDetail->last_name ?></span></li>
                <li><?= Yii::t('app', 'Отчество') ?><span class="font-primary personality_0"><?= $modelUser->userDetail->middle_name ?></span></li>
                <li><?= Yii::t('app', 'Город') ?><span class="font-primary city_0"><?= City::getCityTitle($modelUser->userDetail->city_id) ?></span></li>
                <li><?= Yii::t('app', 'Номер телефона') ?><span class="font-primary mobile_num_0"><?= $modelUser->userDetail->phone ?></span></li>
                <li>Email <span class="font-primary email_add_0"><?= $modelUser->email ?></span></li>
            </ul>
        </div>
    </div>
</div>