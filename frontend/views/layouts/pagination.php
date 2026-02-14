<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $pagination yii\data\Pagination */

echo '<div class="pagination" data-v-b6520d4c="" data-v-28d27515="">';
if ($pagination->getPageCount() > 1) {
    echo '<div class="p-pagination" data-v-17c0e884="" data-v-b6520d4c="">';
    for ($page = 1; $page <= $pagination->getPageCount(); $page++) {
        echo Html::a($page, Url::current(['page' => $page]), ['class' => 'item', 'data-v-17c0e884' => '']);
    }
    echo '</div>';
}
echo '</div>';
