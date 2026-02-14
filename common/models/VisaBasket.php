<?php


namespace common\models;


use common\Interfaces\BasketItemInterface;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;

/**
 * Class VisaBasket
 * @property-read OrderVisa $visaModel
 */
class VisaBasket extends BasketItem implements BasketItemInterface
{
    const TEMPLATE = 'visa';

    /**
     * @var OrderVisa
     */
    private $_visaModel;
    /**
     * @var float
     */
    private $_price;

    /**
     * @param $model OrderVisa
     * @return VisaBasket
     * @throws InvalidConfigException
     */
    public static function createFromVisaModel($model)
    {
        if (!($model instanceof OrderVisa)) {
            throw new InvalidConfigException('model param must be ' . OrderVisa::class);
        }
        $obj = new self();
        $obj->_visaModel = $model;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public function getUid()
    {
        return 'visa:' . $this->_visaModel->id;
    }

    /**
     * @inheritDoc
     */
    public function getPrice()
    {
        if (!$this->_price) {
            $this->_price = Yii::$app->settings->get('price', 'visa');
        }
        return $this->_price;
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForBasket()
    {
        return $this->_visaModel->id;
    }

    /**
     * @inheritDoc
     */
    public function getPrepareDataForOrder()
    {
        return [
            'id' => $this->_visaModel->id,
            'price' => $this->price,
        ];
    }

    /**
     * @inheritDoc
     */
    public static function loadFromBasket($config, $id)
    {
        $model = OrderVisa::findOne(['id' => $config]);
        $obj = new self();
        $obj->_visaModel = $model;
        $obj->type = self::TYPE_BASKET;
        $obj->_basketId = $id;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public static function loadFromOrder($config, $id)
    {
        $obj = new self();
        $obj->_visaModel = OrderVisa::findOne(['id' => $config['id']]);
        $obj->type = self::TYPE_ORDER;
        $obj->_price = $config['price'];
        $obj->_basketId = $id;
        return $obj;
    }

    /**
     * @inheritDoc
     */
    public function book($orderId)
    {
        $this->_visaModel->order_id = $orderId;
        return $this->_visaModel->save(false);
    }

    /**
     * @inheritDoc
     */
    public function unbook($orderId)
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function merge($item)
    {
        throw new NotSupportedException(self::class . ' not support merge.');
    }

    /**
     * @return OrderVisa
     */
    public function getVisaModel()
    {
        return $this->_visaModel;
    }
}