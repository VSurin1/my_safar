<?php
    
?>

<?php $i = $offset ?>
<?php foreach ($modelFaq as $key => $item) { ?>
    <?php $i++; ?>
    <div class="card">
        <div class="card-header" id="faqHeading-<?= $i ?>">
            <div class="mb-0">
                <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-<?= $i ?>"
                    data-aria-expanded="true" data-aria-controls="faqCollapse-<?= $i ?>">
                    <span class="badge"><?= $i ?></span><?= $item->title ?>
                </h5>
            </div>
        </div>
        <div id="faqCollapse-<?= $i ?>" class="collapse" aria-labelledby="faqHeading-<?= $i ?>"
            data-parent="#accordion">
            <div class="card-body">
                <?= $item->desc ?>
            </div>
        </div>
    </div>
<?php } ?>