<?php

namespace frontend\widgets;

use Yii;
use common\models\ExchangeRate;
use yii\base\InvalidConfigException;
use yii\base\Widget;

/**
 * Class Widget
 * @property float $rate if not set get from rate for user currency
 * @property string $currencyTitle get user currency if not set
 */
class Price extends Widget
{
    static $_cacheRate;
    public $price;

    private $_currencyTitle;
    private $_rate;

    public function init()
    {
        if ((!$this->price && $this->price !== 0 && $this->price !== 0.0) || (!is_float($this->price) && !is_numeric($this->price))) {
            throw new InvalidConfigException('price must be set.');
        }

        parent::init();
    }

    public function run()
    {
        return Yii::$app->formatter->asCurrency(($this->rate * $this->price), $this->currencyTitle);
    }

    public function getRate()
    {
        if ($this->_rate) {
            return $this->_rate;
        }

        if (!self::$_cacheRate) {
            $currency = Yii::$app->geo->currencyTitle;
            self::$_cacheRate = ExchangeRate::find()->select('rate')->where(['title' => $currency])->scalar();
        }
        return self::$_cacheRate;
    }

    public function setRate($value)
    {
        $this->_rate = $value;
    }

    public function getCurrencyTitle()
    {
        return ($this->_currencyTitle ? $this->_currencyTitle : Yii::$app->geo->currencyTitle);
    }

    public function setCurrencyTitle($value)
    {
        $this->_currencyTitle = $value;
    }
}