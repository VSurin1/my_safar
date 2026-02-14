<?php

use common\models\SeoPages;

$modelSeoBodyContent = SeoPages::findOne(['page' => 'body']);
?>
<?php if (!empty($modelSeoBodyContent->page_description)) { ?>
    <?= $modelSeoBodyContent->page_description; ?>
<?php } ?>