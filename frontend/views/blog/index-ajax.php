<?php

use common\models\blog\BlogSettings;

/* @var $modeBlogSettings BlogSettings */
/* @var $searchModel frontend\models\search\blog\BlogArticleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<?php foreach ($dataProvider->getModels() as $key => $item) { ?>
    <?= $this->render('article', ['model' => $item, 'modeBlogSettings' => $modeBlogSettings]) ?>
<?php } ?>