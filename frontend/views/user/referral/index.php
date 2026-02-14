<?php

use common\models\referral\Referral;

use frontend\assets\UserProfileAsset;

UserProfileAsset::register($this);

/* @var $models Referral[] */

$this->title = Yii::t('app', 'Реферальная программа');
?>

<div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid dashboard-default-sec">
            <div class="row">
              <div class="col-xl-8 xl-50 col-sm-6 box-col-6">
                <div class="card" style="min-height: 240px;">
                  <div class="card-header pb-0">
                    <h5><?= Yii::t('app', 'Ваша Реферальная Ссылка') ?></h5>
                  </div>
                  <div class="card-body">
                    <div class="clipboaard-container">
                      <p class="card-description"><?= Yii::t('app', 'Скопируйте для того, чтобы поделится') ?></p>
                      <input class="form-control" id="clipboardExample1" type="text" value="<?= Referral::getReferralLink() ?>"
                        data-bs-original-title="" title="" readonly>
                      <div class="mt-3">
                        <button class="btn btn-primary btn-clipboard" type="button" data-clipboard-action="copy"
                          data-clipboard-target="#clipboardExample1" data-bs-original-title="" title=""><i
                            class="fa fa-copy"></i> <?= Yii::t('app', 'Скопировать') ?></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-xl-12 recent-order-sec">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <h5><?= Yii::t('app', 'Мои рефералы') ?></h5>
                        <table class="table table-bordernone">
                            <thead>
                                <tr>
                                    <th style="width: 10px"><?= Yii::t('app', 'ФИО') ?></th>
                                    <th><?= Yii::t('app', 'Дата') ?></th>
                                    <th><?= Yii::t('app', 'Бонус') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($models as $item) { ?>
                                    <tr>
                                        <td><?= $item->user->userDetail->getFullName() ?></td>
                                        <td><?= date('d-m-Y', $item->updated_at) ?></td>
                                        <td><?= Yii::$app->formatter->asCurrency($item->userTransaction->amount, 'USD') ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>

<style>
    .table-bordered {
        max-width: 1200px;
    }
    .label-danger {
        margin-top: 20px;
        margin-bottom: 5px;
    }
    .danger {
        color: red;
    }
    .card .card-header h5 {
      padding-left: 30px;
    }
</style>

