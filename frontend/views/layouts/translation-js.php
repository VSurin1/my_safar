<?php

// Подключаем перевод для js
$languageMessageSource = Yii::$app->i18n->getMessageSource('app');
$reflection = new ReflectionMethod($languageMessageSource, 'loadMessages');
$reflection->setAccessible(true);
$translations = $reflection->invoke($languageMessageSource, 'app', $_SESSION['lang'] . '-' . strtoupper($_SESSION['lang']));
$jsTranslations = json_encode($translations);

echo '<script>var currentLang = '.'"'.$_SESSION['lang'].'"'.'</script>';
echo '<script>var translations = '.$jsTranslations.'</script>';