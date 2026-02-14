<?php
Yii::setAlias('@root', realpath(dirname(__FILE__).'/../../'));
Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(__DIR__, 2) . '/frontend');
Yii::setAlias('@backend', dirname(__DIR__, 2) . '/backend');
Yii::setAlias('@console', dirname(__DIR__, 2) . '/console');
Yii::setAlias('@managers', dirname(__DIR__, 2) . '/managers');
Yii::setAlias('@partners', dirname(__DIR__, 2) . '/partners');
Yii::setAlias('@templates', dirname(__DIR__, 2) . '/templates');
