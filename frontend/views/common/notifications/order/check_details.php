<div class="ino-ourclient-auth mb-5" style="width: 100%; margin-top: 40px; background: #e581817a;padding: 10px 15px;color: #000;border-left: 4px solid #ee1d23;">
    <?php if (Yii::$app->user->identity && Yii::$app->user->identity->isAgent()) { ?>
        <?= Yii::t('app', 'Здравствуйте, Заполните поля ИНН, БИК, ID паспорта, Расчетный счет') ?>.
    <?php } else { ?>
        <?= Yii::t('app', 'Здравствуйте, Заполните поля ИНН, ID паспорта') ?>.
    <?php } ?>

    <a href="/user/settings/" style="color: #A53329"><?= Yii::t('app', 'Указать сейчас') ?></a>
</div>