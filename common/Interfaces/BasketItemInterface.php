<?php


namespace common\Interfaces;


use common\models\BasketItem;

/**
 * Interface BasketItemInterface
 * @property-read float $price
 * @property-read integer|null $basketId
 * @property-read array $prepareDataForBasket
 * @property-read array $prepareDataForOrder
 * @property-read string $uid
 */
interface BasketItemInterface
{
    /**
     * @return string unique id for item
     */
    public function getUid();

    /**
     * @return float
     */
    public function getPrice();

    /**
     * @return integer|null
     */
    public function getBasketId();

    /**
     * @return array
     */
    public function getPrepareDataForBasket();

    /**
     * @return array
     */
    public function getPrepareDataForOrder();

    /**
     * @param $config array
     * @param $id integer
     * @return static
     */
    public static function loadFromBasket($config, $id);

    /**
     * @param $config array
     * @param $id integer
     * @return static
     */
    public static function loadFromOrder($config, $id);

    /**
     * @param $orderId integer
     * @return boolean return true when success book
     */
    public function book($orderId);

    /**
     * @param $orderId integer
     * @return boolean return true when success unbook
     */
    public function unbook($orderId);

    /**
     * @param BasketItem
     * @return self
     */
    public function merge($item);
}