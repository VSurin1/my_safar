<?php 

use frontend\assets\InstallmentOrderAsset;
use common\models\HeaderContent;

$modelHeader = HeaderContent::find()->one();

InstallmentOrderAsset::register($this);
$this->title = Yii::t('app', 'Заявка на рассрочку');
?>

<main class="main">
    <div class="main-wrapper">
        <div class="main-inner">
            <div class="logo">
                <div class="logo-icon">
                    <img src="<?= $modelHeader->getHeaderLogo(); ?>" alt="Logo"
                        style="width:200px">
                </div>
            </div>
            <?= $this->render('_form', compact('tourName', 'tourPrice', 'modelCurrency')) ?>
        </div>
    </div>
</main>
<div id="error">
</div>

<?php
$languageMessageSource = Yii::$app->i18n->getMessageSource('app');
$reflection = new ReflectionMethod($languageMessageSource, 'loadMessages');
$reflection->setAccessible(true);
$translations = $reflection->invoke($languageMessageSource, 'app', $_SESSION['lang'] . '-' . strtoupper($_SESSION['lang']));
$jsTranslations = json_encode($translations);
?>
<script>
    var translations = <?php echo $jsTranslations; ?>;
    var currentCurrency = '<?php echo $_SESSION["currency"]; ?>';
    localStorage.setItem('currentCurrency', currentCurrency);
</script>