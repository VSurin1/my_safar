<?php


namespace frontend\widgets;


use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;

class Loader extends Widget
{
    public $options = [];

    public $id;

    public function init()
    {
        parent::init();
        if (empty($this->id)) {
            throw new InvalidConfigException(self::class . '::id must be set.');
        }
    }

    public function run()
    {
        return Html::tag('div', Html::tag('div', '', ['class' => 'loader']), ['id' => $this->id, 'class' => ['loader-wrapper', 'loader-btn']]);
    }
}