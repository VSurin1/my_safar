<?php


namespace common\models;


use yii\base\Model;
use yii\helpers\Json;
use yii\base\InvalidConfigException;
use common\Interfaces\BasketItemInterface;

/**
 * Class BasketItem
 * @property-read array $dataForBasket
 * @property-read array $dataForOrder
 * @property-read integer $basketId
 * @constant TEMPLATE string view for item
 */
abstract class BasketItem extends Model implements BasketItemInterface
{
    /**
     * @constant TEMPLATE
     */

    const TYPE_VIEW = 'view';
    const TYPE_BASKET = 'basket';
    const TYPE_ORDER = 'order';

    public $type = self::TYPE_VIEW;
    protected $_basketId = null;

    public function __construct($config = [])
    {
        parent::__construct($config);
        if (!defined('static::TEMPLATE')) {
            throw new InvalidConfigException(static::class . '::TEMPLATE constant must be set');
        }
    }

    /**
     * @return array
     */
    public function getDataForBasket()
    {
        return [
            'class' => static::class,
            'data' => Json::encode($this->prepareDataForBasket),
        ];
    }

    /**
     * @return array
     */
    public function getDataForOrder()
    {
        return [
            'class' => static::class,
            'data' => Json::encode($this->prepareDataForOrder),
        ];
    }

    /**
     * @return integer|null
     */
    public function getBasketId()
    {
        return $this->_basketId;
    }

    public function getView()
    {
        return '_site_item';
    }
}