<?php


namespace frontend\widgets;


use Yii;
use yii\base\Widget;
use common\models\BasketItem;
use yii\base\InvalidConfigException;

class BuyButton extends Widget
{
    const FOR_USER = 1;
    const FOR_AGENT = 2;

    /**
     * @var BasketItem
     */
    public $basketItem;

    /**
     * @var bool
     */
    public $link = true;

    /**
     * @throws InvalidConfigException
     */
    public function init()
    {
        if (!($this->basketItem instanceof BasketItem)) {
            throw new InvalidConfigException(self::class . '::basketItem must extend ' . BasketItem::class);
        }

        parent::init();
    }

    /**
     * @return string
     */
    public function run()
    {
        return $this->render('buy-button', [
            'basketItem' => $this->basketItem,
            'link' => $this->link,
            'type' => (Yii::$app->user->isGuest || !Yii::$app->user->identity->isAgent() ? self::FOR_USER : self::FOR_AGENT),
        ]);
    }
}