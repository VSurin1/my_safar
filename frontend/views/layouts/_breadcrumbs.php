<?php
/* @var $this View */

use yii\bootstrap4\Breadcrumbs;
use yii\web\View;

?>
<?= Breadcrumbs::widget([
    'navOptions' => ['class' => 'inner-page-breadcrumbs'],
    'tag' => 'ul',
    'itemTemplate' => "<li>{link}</li>\n",
    'activeItemTemplate' => "<li>{link}</li>\n",
    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
]) ?>