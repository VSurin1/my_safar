<?php

use common\models\Page;
use yii\web\View;

/**
 * @var $this View
 * @var $model Page
 */
$this->title = $model->title;
?>
<section class="inner-page-wrapper simple-page">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1><?= $model->title ?></h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-10 offset-lg-1 p">
                <?= $model->content ?>
            </div>
        </div>
    </div>
</section>

<style>
    .inner-page-wrapper {
        padding-top: 100px;
    }
</style>