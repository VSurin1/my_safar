<?php

use yii\helpers\Html;
use backend\assets\MailingAsset;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;
use mihaildev\elfinder\ElFinder;
use common\models\mailing\Mailing;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $mailingModel Mailing */

MailingAsset::register($this);

$this->title = 'Рассылка';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>
<div class="mailing">
    <div>
        <a href="/mailing/index" class="mailing__btn">Вернутся к письмам</a>
        <?= $this->render('_menu') ?>
    </div>

    <div class="mailing-message mailing__border">
        <div class="mailing-message__content-header mailing__btn-bottom-line">
            <div class="mailing-message__title">
                Написать новое письмо
            </div>
        </div>
        <div class="mailing-message__content mailing-message__form-wrapper">
            <?php $form = ActiveForm::begin(); ?>
                <div class="mailing-message__form">
                    <div class="mailing-message__wrapper-recipient">
                        <div class="mailing-message__recipient-values">
                            <div data-value="<?= Mailing::RECIPIENT_ALL ?>"><?= Mailing::getRecipient()[Mailing::RECIPIENT_ALL] ?></div>
                            <div data-value="<?= Mailing::RECIPIENT_AGENT ?>"><?= Mailing::getRecipient()[Mailing::RECIPIENT_AGENT] ?></div>
                            <div data-value="<?= Mailing::RECIPIENT_CUSTOMER ?>"><?= Mailing::getRecipient()[Mailing::RECIPIENT_CUSTOMER] ?></div>
                        </div>
                        <input type="text" class="field-mailing-recipient-show" placeholder="Кому:" disabled >
                        <?= $form->field($mailingModel, 'recipient')->hiddenInput(['class' => 'mailing-message__field-recipient'])->label(false) ?>
                    </div>
                    <?= $form->field($mailingModel, 'title')->textInput(['class' => 'mailing-message__field-title', 'placeholder' => 'Тема:'])->label(false) ?>
                    <?= $form->field($mailingModel, 'text')->label(false)->widget(CKEditor::class, [
                            'editorOptions' => [
                            'preset' => 'custom',
                            'toolbarGroups' => [
                                ['name' => 'clipboard', 'groups' => ['mode','undo']],
                                ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                ['name' => 'links'],
                                ['name' => 'others'],
                            ],
                            'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                            ]
                    ]) ?>
                </div>
                <div class="mailing-message__footer">
                    <div class="d-flex">
                        <?= Html::submitButton('Отправить', ['name' => 'category', 'value' => Mailing::CATEGORY_SENT, 'class' => 'mailing-message__btn mailing-message__btn-send']) ?>
                        <?= Html::submitButton('В корзину', ['name' => 'category', 'value' => Mailing::CATEGORY_TRASH, 'class' => 'mailing-message__btn mailing-message__btn-add-trash']) ?>
                    </div>
                    <div>
                        <div class="mailing-model__file-wrapper">
                            <?= $form->field($mailingModel, 'imageFile')->fileInput() ?>
                        </div>
                        <span class="mailing-model__file-wrapper-name"></span>
                        <img src="/img/icons/btn-file-upload.png" id="mailing-model__field-file-upload" />
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
