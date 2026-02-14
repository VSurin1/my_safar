<?php

?>

<h1 class="title"><?= Yii::t('app', 'Программа тура') ?></h1>
<?php $counter = 0; ?>
<?php foreach ($modelTourCore->tourCoreProgram as $index => $item) { ?>
<?php $counter++; ?>
    <div class="wrapper">
        <div class="text-counter">
            <?php if ($counter < 10) { ?>
                <h2><?= $counter ?> <?= Yii::t('app', 'день') ?> </h2>
            <?php } else { ?>
                <h2> <?= $counter ?> <?= Yii::t('app', 'день') ?> </h2>
            <?php } ?>
        </div>
        <div class="hr-dashed"></div>
        <div class="card-content">
            <h5 class="card-title">
                <?= $item->title ?>
            </h5>
            <div class="hr-dashed"></div>
            <div class="card-image">
                <img src="<?= $item->getImgLink() ?>" width="360" alt="image">
            </div>
            <div class="card-desc">
                <p>
                    <?= $item->desc ?>
                </p>
            </div>
            <div class="hr-dashed"></div>
        </div>
    </div>
<?php } ?>
