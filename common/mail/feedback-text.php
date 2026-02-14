<?php

/* @var $this yii\web\View */

/* @var $contactForm ContactForm */

use frontend\models\form\ContactForm;

?>
Имя: <?= $contactForm->name ?>

Телефон: <?= $contactForm->phone ?>

Тип: <?= ContactForm::getTypes()[$contactForm->type] ?>

Текст: <?= $contactForm->message ?>
