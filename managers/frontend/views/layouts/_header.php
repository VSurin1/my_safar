<?php

use yii\helpers\ArrayHelper;

$role = '';
$userName = '';
if (!empty(Yii::$app->user->identity)) {
    $role = implode(', ', ArrayHelper::getColumn(Yii::$app->user->identity->roles, 'description'));
    $userName = Yii::$app->user->identity->userDetail->full_name;
}
?>

<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
            </div>

            <div class="top-menu ms-auto">
                
            </div>
            <div class="user-box dropdown">
                <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if (!empty(Yii::$app->user->identity->userDetail->img)) { ?>
                        <img src="<?= Yii::$app->user->identity->getPathImg() ?>" alt="Manager" class="rounded-circle p-1 bg-primary header-avatar" width="110">
                    <?php } else { ?>
                        <img src="https://via.placeholder.com/110x110" class="user-img" alt="user avatar">
                    <?php } ?>

                    <div class="user-info ps-3">
                        <p class="user-name mb-0"><?= $userName ?></p>
                        <p class="designattion mb-0"><?= $role ?> Safar Travel</p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/profile/index/">
                            <i class="bx bx-user"></i><span>Профиль</span></a>
                    </li>
                    <li>
                        <div class="dropdown-divider mb-0"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/auth/logout">
                            <i class='bx bx-log-out-circle'></i><span>Выйти</span></a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<style>
    .header-avatar {
        height: 50px;
        width: 50px;
        object-fit: cover;
    }
</style>