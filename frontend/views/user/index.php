<?php

use common\models\Messages;
use yii\widgets\ActiveForm;
use common\models\referral\Referral;
use frontend\widgets\Price;
use common\models\UserTransaction;
use yii\helpers\Html;

/* @var array $countOrders  */
/* @var Messages[] $modelMessages */
/* @var Messages $model */
/* @var $form yii\widgets\ActiveForm */

$this->title = Yii::t('app', 'Профиль');
?>

      <!-- Page Sidebar Ends-->
      <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid dashboard-default-sec">
          <div class="col-xl-12 box-col-12 des-xl-100">
            <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>

            <div class="row">
              <div class="col-sm-6 col-xl-4 col-lg-6 col-md-6">
                <div class="card o-hidden border-0">
                  <div class="bg-primary b-r-4 card-body">
                    <div class="media static-top-widget">
                      <div class="align-self-center text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                          height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round" class="feather feather-database">
                          <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                          <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                          <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                        </svg></div>
                      <div class="media-body"><span class="m-0"><?= Yii::t('app', 'Баланс') ?></span>
                        <h4 class="mb-0 counter"><?php echo UserTransaction::getBalance(Yii::$app->user->identity->id);?></h4><svg xmlns="http://www.w3.org/2000/svg" width="24"
                          height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round" class="feather feather-database icon-bg">
                          <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                          <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                          <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-xl-4 col-lg-6 col-md-6">
                <div class="card o-hidden border-0">
                  <div class="bg-primary b-r-4 card-body">
                    <div class="media static-top-widget">
                      <div class="align-self-center text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                          height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag">
                          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                          <line x1="3" y1="6" x2="21" y2="6"></line>
                          <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg></div>
                      <div class="media-body"><span class="m-0"><?= Yii::t('app', 'Всего заказов') ?></span>
                        <h4 class="mb-0 counter"><?php echo $countOrders['all']; ?></h4><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" class="feather feather-shopping-bag icon-bg">
                          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                          <line x1="3" y1="6" x2="21" y2="6"></line>
                          <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
              <div class="col-sm-6 col-xl-4 col-lg-6 col-md-6">
                <div class="card o-hidden border-0">
                  <div class="bg-primary b-r-4 card-body">
                    <div class="media static-top-widget">
                      <div class="align-self-center text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                          height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-plus">
                          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                          <circle cx="8.5" cy="7" r="4"></circle>
                          <line x1="20" y1="8" x2="20" y2="14"></line>
                          <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg></div>
                      <div class="media-body"><span class="m-0"><?= Yii::t('app', 'Бонусы') ?></span>
                        <h4 class="mb-0 counter"><?= UserTransaction::getBonus(); ?></h4><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" class="feather feather-user-plus icon-bg">
                          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                          <circle cx="8.5" cy="7" r="4"></circle>
                          <line x1="20" y1="8" x2="20" y2="14"></line>
                          <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <?php } ?>
            </div>
            <div class="row">
              <div class="col-xl-5 col-md-12 box-col-6 des-xl-50">
                <div class="card profile-greeting" style="background: #fff; min-height: 240px;">
                  <div class="card-header">
                    <div class="header-top">
                    </div>
                  </div>
                  <div class="card-body text-center p-t-0">
                    <h3 class="font-light"><?= Yii::t('app', 'Добро пожаловать') ?>,
                      <?php if (Yii::$app->user->identity) { ?>
                        <?php if (Yii::$app->user->identity->isAgent()) {
                          $legalAgentName = Yii::$app->user->identity->agentContact->legal_name;
                            if (strpos($legalAgentName, ' ') === false) {
                                echo $legalAgentName;
                            } else {
                                echo stristr($legalAgentName, ' ', true);
                            }
                        } else if (Yii::$app->user->identity->isAdmin()) {
                          $fullAdminName = Yii::$app->user->identity->userDetail->full_name;
                            if (strpos($fullAdminName, ' ') === false) {
                                echo $fullAdminName;
                            } else {
                                echo stristr($fullAdminName, ' ', true);
                            }
                        } else {
                          echo Yii::$app->user->identity->userDetail->first_name;
                        } ?>
                      <?php } ?>
                    !</h3>
                    <p><?= Yii::t('app', 'Мы рады, Вас видеть. Вам доступна панель инструментов, для того чтобы помочь Вам еще удобнее и быстрее оформлять свои заказы.') ?></p>
                  </div>
                  <div class="confetti">
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="code-box-copy">
                      <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#profile-greeting"
                        title="Copy"><i class="icofont icofont-copy-alt"></i></button>

                    </div>
                  </div>
                </div>
              </div>
              <!-- <div class="col-xl-1 col-md-1 box-col-1"></div> -->
              <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
                <div class="col-xl-7 col-md-12 xl-50 col-sm-12 box-col-6">
                  <div class="card" style="min-height: 240px;">
                    <div class="card-header pb-0">
                      <h5><?= Yii::t('app', 'Ваша Реферальная Ссылка') ?></h5>
                    </div>
                    <div class="card-body">
                      <div class="clipboaard-container">
                        <p class="card-description"><?= Yii::t('app', 'Скопируйте для того, чтобы поделится') ?></p>
                        <input class="form-control" id="clipboardExample1" type="text" value="<?= Referral::getReferralLink() ?>"
                          data-bs-original-title="" title="" readonly>
                        <div class="mt-3 d-flex align-items-center flex-wrap user__block-referral">
                          <button class="btn btn-primary btn-clipboard" type="button" data-clipboard-action="copy"
                            data-clipboard-target="#clipboardExample1" data-bs-original-title="" title=""><i
                              class="fa fa-copy"></i> <?= Yii::t('app', 'Скопировать') ?></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
            <!-- <div class="row">
              <div class="col-xl-12 recent-order-sec">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <h5>Мои заказы</h5>
                      <table class="table table-bordernone">
                        <thead>
                          <tr>
                            <th>Имя</th>
                            <th>Дата</th>
                            <th>Количество</th>
                            <th>Цена</th>
                            <th>
                              Статус
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($dataProvider->getModels() as $order) { ?>
                          <tr>
                            <td>
                              <div class="media">
                                <?php if (!empty($order->excursion_id)) { ?>
                                  <div class="media-body"><a href="#"><span>Экскурсия</span></a></div>
                                <?php } else if (!empty($order->transfer_id)) { ?>
                                  <div class="media-body"><a href="#"><span>Трансфер</span></a></div>
                                <?php } else if (!empty($order->visa_view_id)) { ?>
                                  <div class="media-body"><a href="#"><span>Виза</span></a></div>
                                <?php } ?>
                              </div>
                            </td>
                            <td>
                              <p><#?= Yii::$app->formatter->asDate($order->date, 'php:d-m-Y') ?></p>
                            </td>
                            <td>
                              <p>1</p>
                            </td>
                            <td>
                              <p>$215</p>
                            </td>
                            <td>
                              <p>
                                <?php if (!empty($order->excursion_id)) { ?>
                                  <#?= $order->getStatuses() ?>
                                <?php } else { ?>
                                  <#?= $order->getStatuses()[$order->status]?>
                                <?php } ?>
                              </p>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>
                    <div class="code-box-copy">
                      <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#recent-order"
                        title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>

<style>
  .card .card-header h5 {
    padding: 30px;
  }
  .block__share p {
    margin: 0 5px 0 0;
  }
  .block__share-items {
    display: flex;
    gap: 10px;
  }
  .block__share-items a img {
    width: 24px;
    height: 24px;
  }

</style>