<div class="content-wrapper">
    <?= $this->render('content-header.php') ?>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 connectedSortable ui-sortable">

                    <?= $this->render('order.php', ['class' => 'callout-warning']); ?>
                    <?= $this->render('order.php', ['class' => 'callout-danger']); ?>
                    <?= $this->render('order.php', ['class' => 'callout-success']); ?>
                </div>
            </div>
        </div>
    </section>
</div>