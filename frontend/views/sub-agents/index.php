<?php

use common\models\agent\SubAgent;
use frontend\models\form\CreateSubAgentForm;

/* @var CreateSubAgentForm $model */
/* @var SubAgent[] $modelsSubAgent */
$this->title = Yii::t('app', 'Мои сотрудники');
?>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
            <div class="col-sm-12">
                <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>
            </div>
            <div class="col-sm-7">
                <h3><?= Yii::t('app', 'Мои Сотрудники') ?></h3>
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                <li class="breadcrumb-item active"><?= Yii::t('app', 'Сотрудники') ?></li>
                </ol>
            </div>
            <div class="col-sm-5">
                <button class="btn btn-primary w-70" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                style=" display: flex; align-items: center; margin-left: auto;"><svg
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-users me-2" style=" margin-right: 8px!important; display: block; ">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg> <?= Yii::t('app', 'Добавить сотрудника') ?></button>
            </div>
            </div>
        </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
        <div class="modal fade modal-bookmark" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= Yii::t('app', 'Добавить сотрудника') ?></h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?= $this->render('_form', ['model' => $model]) ?>
                </div>
            </div>
            </div>
        </div>
        <div class="email-wrap bookmark-wrap">
            <div class="row">
            <div class="col-xl-12 col-md-12 box-col-8">
                <div class="email-right-aside bookmark-tabcontent contacts-tabs">
                <div class="card email-body radius-left">
                    <div class="ps-0">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="pills-personal" role="tabpanel" aria-labelledby="pills-personal-tab">
                        <div class="card mb-0">
                            <div class="card-body p-0">
                                <div class="row list-persons" id="addcon">
                                    <div class="col-xl-4 xl-40 col-md-5 box-col-6">
                                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            <?php foreach ($modelsSubAgent as $key => $modelSubAgent) { ?>
                                                <div class="wrap-card-user" id="v-pills-user-wrap-tab-<?= $modelSubAgent->subAgent->id ?>">
                                                    <?= $this->render('card-user', ['modelUser' => $modelSubAgent->subAgent, 'key' => $key]) ?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 xl-60 col-md-7 box-col-6">
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <?php foreach ($modelsSubAgent as $key => $modelSubAgent) { ?>
                                                <?= $this->render('card_user_detail', ['modelUser' => $modelSubAgent->subAgent, 'key' => $key]) ?>
                                            <?php } ?>
                                        </div>
                                        <div class="update-form__body"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="fade tab-pane" id="pills-organization" role="tabpanel"
                        aria-labelledby="pills-organization">
                        <div class="card mb-0">
                            <div class="card-header d-flex">
                            <h5>Organization</h5><span class="f-14 pull-right mt-0">10 Contacts</span>
                            </div>
                            <div class="card-body p-0">
                            <div class="row list-persons">
                                <div class="col-xl-4 xl-50 col-md-5 box-col-6">
                                <div class="nav flex-column nav-pills" id="v-pills-tab1" role="tablist"
                                    aria-orientation="vertical"><a class="nav-link active" id="v-pills-iduser-tab"
                                    data-bs-toggle="pill" href="#v-pills-iduser" role="tab"
                                    aria-controls="v-pills-iduser" aria-selected="true">
                                    <div class="media"><img class="img-50 img-fluid m-r-20 rounded-circle"
                                        src="../assets/images/user/user.png" alt="">
                                        <div class="media-body">
                                        <h6>Mark jecno</h6>
                                        <p>markjecno@gmail.com</p>
                                        </div>
                                    </div>
                                    </a><a class="nav-link" id="v-pills-iduser1-tab" data-bs-toggle="pill"
                                    href="#v-pills-iduser1" role="tab" aria-controls="v-pills-iduser1"
                                    aria-selected="false">
                                    <div class="media"><img class="img-50 img-fluid m-r-20 rounded-circle"
                                        src="../assets/images/user/3.jpg" alt="">
                                        <div class="media-body">
                                        <h6>Jason Borne</h6>
                                        <p>jasonb@gmail.com</p>
                                        </div>
                                    </div>
                                    </a><a class="nav-link" id="v-pills-iduser2-tab" data-bs-toggle="pill"
                                    href="#v-pills-iduser2" role="tab" aria-controls="v-pills-iduser2"
                                    aria-selected="false">
                                    <div class="media"><img class="img-50 img-fluid m-r-20 rounded-circle"
                                        src="../assets/images/user/4.jpg" alt="">
                                        <div class="media-body">
                                        <h6>Sarah Loren</h6>
                                        <p>barnes@gmail.com</p>
                                        </div>
                                    </div>
                                    </a><a class="nav-link" id="v-pills-iduser3-tab" data-bs-toggle="pill"
                                    href="#v-pills-iduser3" role="tab" aria-controls="v-pills-iduser3"
                                    aria-selected="false">
                                    <div class="media"><img class="img-50 img-fluid m-r-20 rounded-circle"
                                        src="../assets/images/user/10.jpg" alt="">
                                        <div class="media-body">
                                        <h6>Andew Jon</h6>
                                        <p>andrewj@gmail.com</p>
                                        </div>
                                    </div>
                                    </a></div>
                                </div>
                                <div class="col-xl-8 xl-50 col-md-7 box-col-6">
                                <div class="tab-content" id="v-pills-tabContent1">
                                    <div class="tab-pane fade show active" id="v-pills-iduser" role="tabpanel"
                                    aria-labelledby="v-pills-iduser-tab">
                                    <div class="profile-mail">
                                        <div class="media"><img
                                            class="img-100 img-fluid m-r-20 rounded-circle update_img_5"
                                            src="../assets/images/user/user.png" alt="">
                                        <div class="media-body mt-0">
                                            <h5><span class="first_name_5">Mark </span><span
                                                class="last_name_5">jecno</span></h5>
                                            <p class="email_add_5">markjecno@gmail.com</p>
                                        </div>
                                        </div>
                                        <div class="email-general">
                                        <h6>General</h6>
                                        <p>Email Address: <span
                                            class="font-primary email_add_5">markjecno@gmail.com</span></p>
                                        <div class="gender">
                                            <h6>Personal</h6>
                                            <p>Gender: <span>Male</span></p>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="tab-pane fade" id="v-pills-iduser1" role="tabpanel"
                                    aria-labelledby="v-pills-iduser1-tab">
                                    <div class="profile-mail">
                                        <div class="media"><img
                                            class="img-100 img-fluid m-r-20 rounded-circle update_img_6"
                                            src="../assets/images/user/3.jpg" alt="">
                                        <div class="media-body mt-0">
                                            <h5><span class="first_name_6">Jason </span><span
                                                class="last_name_6">Borne</span></h5>
                                            <p class="email_add_6">jasonb@gmail.com</p>
                                        </div>
                                        </div>
                                        <div class="email-general">
                                        <h6>General</h6>
                                        <p>Email Address: <span
                                            class="font-primary email_add_6">jasonb@gmail.com</span></p>
                                        <div class="gender">
                                            <h6>Personal</h6>
                                            <p>Gender: <span>Male</span></p>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="tab-pane fade" id="v-pills-iduser2" role="tabpanel"
                                    aria-labelledby="v-pills-iduser2-tab">
                                    <div class="profile-mail">
                                        <div class="media"><img
                                            class="img-100 img-fluid m-r-20 rounded-circle update_img_7"
                                            src="../assets/images/user/4.jpg" alt="">
                                        <div class="media-body mt-0">
                                            <h5> <span class="first_name_7">Sarah </span><span
                                                class="last_name_7">Loren</span></h5>
                                            <p class="email_add_7">barnes@gmail.com</p>
                                        </div>
                                        </div>
                                        <div class="email-general">
                                        <h6>General</h6>
                                        <p>Email Address: <span
                                            class="font-primary email_add_7">barnes@gmail.com</span></p>
                                        <div class="gender">
                                            <h6>Personal</h6>
                                            <p>Gender: <span>Female</span></p>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="tab-pane fade" id="v-pills-iduser3" role="tabpanel"
                                    aria-labelledby="v-pills-iduser3-tab">
                                    <div class="profile-mail">
                                        <div class="media"><img
                                            class="img-100 img-fluid m-r-20 rounded-circle update_img_8"
                                            src="../assets/images/user/10.jpg" alt="">
                                        <div class="media-body mt-0">
                                            <h5> <span class="first_name_8">Andew </span><span
                                                class="last_name_8">Jon</span></h5>
                                            <p class="email_add_8">andrewj@gmail.com</p>
                                        </div>
                                        </div>
                                        <div class="email-general">
                                        <h6>General</h6>
                                        <p>Email Address: <span
                                            class="font-primary email_add_8">andrewj@gmail.com</span></p>
                                        <div class="gender">
                                            <h6>Personal</h6>
                                            <p>Gender: <span>Female</span></p>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div id="right-history"><!-- Ajax function history --></div>
                        <div class="modal fade modal-bookmark" id="printModal" tabindex="-1" role="dialog"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Print preview</h5>
                                <button class="btn-close" type="button" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <div class="modal-body list-persons">
                                <div class="profile-mail pt-0" id="DivIdToPrint">
                                <div class="media"><img class="img-100 img-fluid m-r-20 rounded-circle" id="updateimg"
                                    src="../assets/images/user/2.png" alt="">
                                    <div class="media-body mt-0">
                                    <h5><span id="printname">Bucky </span><span id="printlast">Barnes</span></h5>
                                    <p id="printmail">barnes@gmail.com</p>
                                    </div>
                                </div>
                                <div class="email-general">
                                    <h6>General</h6>
                                    <p>Email Address: <span class="font-primary" id="mailadd">barnes@gmail.com </span>
                                    </p>
                                </div>
                                </div>
                                <button class="btn btn-secondary" id="btnPrint" type="button"
                                onclick="printDiv();">Print</button>
                                <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
