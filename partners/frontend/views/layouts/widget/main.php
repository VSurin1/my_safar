<?php

use yii\web\View;

/** @var View $this */
/** @var string $content */
?>

<?php $this->beginPage() ?>
    <div class="widget">
        <?php $this->head() ?>

        <?php $this->registerCsrfMetaTags() ?>

        <?php $this->beginBody() ?>

            <?= $content ?>

        <?php $this->endBody() ?>
    </div>
<?php $this->endPage();