<?php

use yii\helpers\Html;
use backend\assets\MailingAsset;
use backend\models\search\mailing\MailingSearch;
use yii\widgets\LinkPager;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $mailingDataProvider MailingSearch */
/* @var $mailingSearchModel MailingSearch */
/* @var $countPage int */
/* @var $currentPage int */
/* @var $categoryId int|bool */

MailingAsset::register($this);

$this->title = 'Рассылка';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>
<div class="mailing">
    <div>
        <a href="/mailing/send-messages" class="mailing__btn">Написать письмо</a>
        <?= $this->render('_menu', compact('categoryId')) ?>
    </div>

    <div class="mailing-message mailing__border">
        <div class="mailing-message__content-header mailing__btn-bottom-line">
            <div class="mailing-message__title">
                Входящие
            </div>
            <div class="mailing-message__field mailing-message__field-icon">
                <?php $form = ActiveForm::begin(['method' => 'GET']); ?>
                    <?= $form->field($mailingSearchModel, 'searchField')->textInput(['class' => ''])->label(false) ?>
                    <img src="/img/icons/search.png" class="mailing-message__btn-search" />
                <?php ActiveForm::end(); ?>
            </div>
        </div>
        <div class="mailing-message__content-header mailing-message__content-header-action">
            <div class="mailing-actions">
                <div class="mailing-action-btn">
                    <input type="checkbox" class="mailing-action__checker">
                </div>
                <div class="mailing-action-btn mailing-action-btn-trash">
                    <img src="/img/icons/trash-1.png" />
                </div>
            </div>
            <div class="mailing-pagination">
                <div class="mailing-pagination__pages">
                    <div class="mailing-pagination__page"><?= $currentPage ?></div> &nbsp;/&nbsp; <div class="mailing-pagination__page-count"><?= $countPage ?></div>
                </div>
                <div class="mailing-action-btn mailing-pagination__btn-left">
                    <img src="/img/icons/arrow-left.png" />
                </div>
                <div class="mailing-action-btn mailing-pagination__btn-right">
                    <img src="/img/icons/arrow-right.png" />
                </div>
            </div>
        </div>
        <div class="mailing-message__content">
            <?php foreach ($mailingDataProvider->getModels() as $mailingModel) { ?>
                <?= $this->render('_item-message', compact('mailingModel')) ?>
            <?php } ?>
        </div>

        <div class="mailing-pagination-link-pager">
            <?= LinkPager::widget([
                'pagination' => $mailingDataProvider->pagination,
            ]) ?>
        </div>
    </div>

    <div class="mailing-category_id" data-value="<?= $categoryId ?>"></div>
</div>
