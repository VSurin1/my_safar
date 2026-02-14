<?php

namespace backend\widgets;

use common\models\Order;
use common\models\OrderInvoices;
use common\models\UserTransaction;
use yii\base\Widget;
use yii\base\InvalidConfigException;

/**
 * Виджет для создания и отображения счетов-фактур заказов
 *
 * @property int $objectId ID объекта заказа
 * @property string $type Тип заказа
 * @property object $user Пользователь
 * @property int $number Номер счета
 * @property bool $tourOrder Флаг тура
 */
class OrderInvoiceWidget extends Widget
{
    /** @var int ID объекта заказа */
    public $objectId;

    /** @var string Тип заказа */
    public $type;

    /** @var object Пользователь */
    public $user;

    /** @var int Номер счета */
    public $number;

    /** @var bool Флаг тура */
    public $tourOrder = false;

    /** @var OrderInvoices[] Массив всех счетов */
    private $orderInvoices = [];

    /**
     * @inheritdoc
     * @throws InvalidConfigException
     */
    public function init()
    {
        parent::init();
        $this->validateRequiredProperties();
        $this->loadOrderInvoices();
    }

    /**
     * @inheritdoc
     */
    public function run()
    {
        $userId = $this->user->id;
        if ($this->user->isSubagent()) {
            $userId = $this->user->subAgent->agent->id;
        }

        return $this->render('invoice/order-invoice', [
            'orderInvoices' => $this->orderInvoices,
            'objectId' => $this->objectId,
            'type' => $this->type,
            'user' => $this->user,
            'number' => $this->number,
            'tourOrder' => $this->tourOrder,
            'modelUserTransaction' => new UserTransaction(),
            'balance' => $this->user->currencyBalance,
            'userId' => $userId,
        ]);
    }

    /**
     * Валидация обязательных свойств
     *
     * @throws InvalidConfigException
     */
    private function validateRequiredProperties()
    {
        if (empty($this->objectId)) {
            throw new InvalidConfigException('Property "objectId" is required.');
        }

        if (empty($this->type)) {
            throw new InvalidConfigException('Property "type" is required.');
        }
    }

    /**
     * Проверяет существование счета-фактуры
     *
     * @param int $invoiceNumber Номер счета
     * @return bool
     */
    private function invoiceExists($invoiceNumber)
    {
        return OrderInvoices::find()
            ->where([
                'object_id' => $this->objectId,
                'type_order' => $this->type,
                'number' => $invoiceNumber,
                'type' => OrderInvoices::TYPE_FOR_PAY,
            ])
            ->exists();
    }

    /**
     * Загружает все счета для текущего объекта
     */
    private function loadOrderInvoices()
    {
        if ($this->type === OrderInvoices::TYPE_ORDER_TOUR) {
            $order = Order::findOne($this->objectId);
            $this->tourOrder = $order;
        }

        $this->orderInvoices = OrderInvoices::find()
            ->where([
                'object_id' => $this->objectId,
                'type_order' => $this->type,
                'type' => OrderInvoices::TYPE_FOR_PAY,
            ])
            ->orderBy(['number' => SORT_ASC])
            ->all();
    }

    /**
     * Получает все счета
     *
     * @return OrderInvoices[]
     */
    public function getOrderInvoices()
    {
        return $this->orderInvoices;
    }

    /**
     * Получает счет по номеру
     *
     * @param int $number Номер счета
     * @return OrderInvoices|null
     */
    public function getInvoiceByNumber($number)
    {
        foreach ($this->orderInvoices as $invoice) {
            if ($invoice->number == $number) {
                return $invoice;
            }
        }
        return null;
    }

    /**
     * Проверяет есть ли неоплаченные счета
     *
     * @return bool
     */
    public function hasUnpaidInvoices()
    {
        foreach ($this->orderInvoices as $invoice) {
            if ($invoice->type === OrderInvoices::TYPE_FOR_PAY) {
                return true;
            }
        }
        return false;
    }

    /**
     * Получает общую сумму всех счетов
     *
     * @return float
     */
    public function getTotalAmount()
    {
        $total = 0;
        foreach ($this->orderInvoices as $invoice) {
            $total += (float)$invoice->amount;
        }
        return $total;
    }

}