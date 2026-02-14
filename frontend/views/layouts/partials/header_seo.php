<?php

use common\models\SeoPages;

$modelSeoHeadContent = SeoPages::findOne(['page' => 'head']);
?>
<?php if (!empty($modelSeoHeadContent->page_description)) { ?>
    <?= $modelSeoHeadContent->page_description; ?>
<?php } ?>