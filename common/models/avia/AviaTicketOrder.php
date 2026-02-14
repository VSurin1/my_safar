<?php

namespace common\models\avia;

use common\helpers\CurrencyHelper;
use common\models\ExchangeRate;
use common\models\OrderComment;
use common\models\OrderInvoices;
use common\models\service\AdditionalService;
use common\models\User;
use common\models\user\UserDocs;
use common\models\user\UserNotice;
use common\models\UserTransaction;
use common\models\UserTransactionCurrency;
use yii\base\Exception;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\ForbiddenHttpException;
use Yii;

/**
 * This is the model class for table "{{%avia_ticket_orders}}".
 *
 * @property int $id
 * @property int $avia_ticket_id
 * @property int $avia_ticket_back_id
 * @property int $user_id
 * @property int $quantity_adults
 * @property int $quantity_children
 * @property int $quantity_infants
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 * @property int $status
 * @property int $status_is_changed
 * @property string $pnr
 *
 * @property User $user
 * @property AviaTicket $aviaTicket
 * @property AviaTicket $aviaTicketBack
 * @property AviaTicketOrderTourist[] $aviaTicketOrderTourists
 * @property AviaTicketOrderFiles[] $aviaTicketOrderFiles
 * @property UserDocs[] $userDocsFiles
 * @property float $price
 * @property float $priceWithSale
 * @property float $priceWithoutLuggage
 * @property float $priceWithSaleWithoutLuggage
 * @property OrderComment $orderComment
 *
 * @property OrderInvoices $orderInvoiceAllForPay
 * @property OrderInvoices $orderInvoiceAllForPaid
 * @property OrderInvoices $orderInvoiceLastForPay
 */
class AviaTicketOrder extends ActiveRecord
{
    const STATUS_CANCEL = 0;
    const STATUS_WAIT_CONFIRM_EMAIL = 1;
    const STATUS_WAIT_MODERATOR = 2;
    const STATUS_CONFIRMED = 3;
    const STATUS_DONE = 4;
    const STATUS_PAID = 5;
    const STATUS_WAIT_PAID = 6;

    const TYPE_PERSON_MRS = 'MRS';
    const TYPE_PERSON_MR = 'MR';
    const TYPE_PERSON_CHD = 'CHD';
    const TYPE_PERSON_INF = 'INF';

    private static $countStatusIsChanged;

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->pnr)) {
                $this->pnr = $this->generatePNR();
            }

            $this->statusChanged();
            return true;
        }
        return false;
    }


    /**
     * After record is saved
     *
     * @param $insert
     * @param $changedAttributes
     *
     * @return void
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!$insert) {
            if (!empty($changedAttributes['status']) && ($changedAttributes['status'] != $this->status)) {
                UserNotice::checkAviaTicketOrder($this->user, $this->id);
            }
        } else {
            UserNotice::newAviaTicketOrder($this->user, $this->id);
        }
    }

    public function afterFind()
    {
        parent::afterFind();

        $createdAtTimestamp = strtotime($this->created_at);
        $oneDayAgoTimestamp = strtotime('+1 day', $createdAtTimestamp);
        $currentTimeTimestamp = time();

        if ($currentTimeTimestamp >= $oneDayAgoTimestamp && ($this->status == 2 || $this->status == 6)) {
            $this->deleted_at = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d h:i:s');
            $this->save(false);
        }


        $this->setPerson();
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%avia_ticket_orders}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_ticket_id', 'user_id', 'quantity_adults', 'quantity_children', 'quantity_infants'], 'required'],
            [
                [
                    'avia_ticket_id', 'user_id', 'quantity_adults', 'quantity_children', 'quantity_infants', 'status',
                    'status_is_changed', 'avia_ticket_back_id'
                ],
                'integer'
            ],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [
                ['avia_ticket_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicket::className(),
                'targetAttribute' => ['avia_ticket_id' => 'id']
            ],
            [
                ['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(),
                'targetAttribute' => ['user_id' => 'id']
            ],
            [['note', 'pnr'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'created_at' => 'Создан в',
            'updated_at' => 'Изминен в',
            'deleted_at' => 'Удален в',
            'note' => 'Примечание',
            'pnr' => 'PNR',
        ];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_CANCEL => 'Отменена',
            self::STATUS_WAIT_CONFIRM_EMAIL => 'Ждет подтверждения email',
            self::STATUS_WAIT_MODERATOR => 'В работе',
            self::STATUS_CONFIRMED => 'Подтверждена',
            self::STATUS_PAID => 'Оплачен',
            self::STATUS_DONE => 'Выполнен',
            self::STATUS_WAIT_PAID => 'Ожидает оплату',
        ];
    }

    public static function getStatusesWithReport()
    {
        return [
            self::STATUS_CANCEL => ['key' => self::STATUS_CANCEL, 'label' => 'Отменена'],
            self::STATUS_WAIT_CONFIRM_EMAIL => ['key' => self::STATUS_WAIT_CONFIRM_EMAIL, 'label' => 'Ждет подтверждения email'],
            self::STATUS_WAIT_MODERATOR => ['key' => self::STATUS_WAIT_MODERATOR, 'label' => 'В работе'],
            self::STATUS_CONFIRMED => ['key' => self::STATUS_CONFIRMED, 'label' => 'Подтверждена'],
            self::STATUS_PAID => ['key' => self::STATUS_PAID, 'label' => 'Оплачен'],
            self::STATUS_DONE => ['key' => self::STATUS_DONE, 'label' => 'Выполнен'],
            self::STATUS_WAIT_PAID => ['key' => self::STATUS_WAIT_PAID, 'label' => 'Ожидает оплату'],
        ];
    }

    public function statusClass()
    {
        $result = [
            self::STATUS_CANCEL => 'danger',
            self::STATUS_WAIT_CONFIRM_EMAIL => 'warning',
            self::STATUS_WAIT_MODERATOR => 'warning',
            self::STATUS_CONFIRMED => 'success',
            self::STATUS_PAID => 'success',
            self::STATUS_DONE => 'success',
            self::STATUS_WAIT_PAID => 'warning',
        ];

        return !empty($result[$this->status]) ? $result[$this->status] : '';
    }

    /**
     * This method change status to confirmed and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function confirm()
    {
        if ($this->status == self::STATUS_WAIT_MODERATOR) {
            $this->status = self::STATUS_WAIT_PAID;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_WAIT_MODERATOR] . '" может быть подтверждена.');
        }
    }

    /**
     * This method change status to cancel and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     * @return string
     */
    public function cancel()
    {
        $email = $this->user->email;
        $this->status = self::STATUS_CANCEL;
        if (!$this->save(false)) {
            $this->saveStatusError();
        }

        return $email;
    }

    /**
     * This method change status to done and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function done()
    {
        if ($this->status == self::STATUS_PAID) {
            $this->status = self::STATUS_DONE;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_PAID] . '" может быть завершена.');
        }
    }

    public function paid($type = UserTransaction::TYPE_FREEDOM_PAY_AVIA)
    {
        if ($this->status == self::STATUS_WAIT_PAID) {
            $this->status = self::STATUS_PAID;
            if ($this->save(false)) {
                if (($this->aviaTicket->priceWithSale < $this->aviaTicket->price) && $this->aviaTicket->priceWithSale > 0) {
                    $fullPrice = $this->aviaTicket->priceWithSale;
                } else {
                    $fullPrice = $this->aviaTicket->price;
                }

                if ($this->user->isAgent() || $this->user->isSubAgent()) {
                    $fullPrice = $this->aviaTicket->getAgentPrice($this->aviaTicketBack);
                }

                $fullPrice += $this->getPriceAdditionalService();

                $fullPrice = CurrencyHelper::convertCurrency($fullPrice, 'usd', 'kgs');

                $modelUserTransaction = new UserTransaction([
                    'user_id' => Yii::$app->user->identity->id,
                    'type' => $type,
                    'amount' => $fullPrice,
                    'order_id' => $this->id
                ]);
                $modelUserTransaction->save();
                $currency = CurrencyHelper::getSessionCurrency();
                $modelExchangeRate = ExchangeRate::findOne(['slug' => $currency]);

                $modelUserTransactionCurrency = new UserTransactionCurrency([
                    'transaction_id' => $modelUserTransaction->id,
                    'currency' => $currency,
                    'amount' => $fullPrice * $modelExchangeRate->rate,
                    'rate' => $modelExchangeRate->rate
                ]);

                $modelUserTransactionCurrency->save();
            } else {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_CONFIRMED] . '" может быть оплачена.');
        }
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * Gets query for [[AviaTicket]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicket(): ActiveQuery
    {
        return $this->hasOne(AviaTicket::className(), ['id' => 'avia_ticket_id']);
    }

    /**
     * Gets query for [[AviaTicket]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketBack(): ActiveQuery
    {
        return $this->hasOne(AviaTicket::className(), ['id' => 'avia_ticket_back_id']);
    }

    /**
     * Gets query for [[AviaTicketOrderTourist]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketOrderTourists(): ActiveQuery
    {
        return $this->hasMany(AviaTicketOrderTourist::class, ['avia_ticket_order_id' => 'id']);
    }

    /**
     * Gets query for [[AviaTicketOrderFiles]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicketOrderFiles(): ActiveQuery
    {
        return $this->hasMany(AviaTicketOrderFiles::class, ['avia_ticket_order_id' => 'id'])
            ->inverseOf('aviaTicketOrder');
    }

    public function getUserDocsFiles()
    {
        return $this->hasMany(UserDocs::class, ['order_id' => 'id'])->where(['order_type' => 'avia']);
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

    public static function getCountStatusIsChanged()
    {
        if (Yii::$app->user->identity) {
            if (!self::$countStatusIsChanged) {
                self::$countStatusIsChanged = self::find()
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status' => [
                            self::STATUS_WAIT_MODERATOR, self::STATUS_CONFIRMED, self::STATUS_WAIT_PAID,
                        ]
                    ])
                    ->count();
            }

            return self::$countStatusIsChanged;
        }

        return false;
    }

    /**
     * Возвращяет цену за заказ
     *
     * @return float
     */
    public function getPrice(): float
    {
        return $this->aviaTicketBack
            ? $this->aviaTicketBack->price + $this->aviaTicket->price
            : $this->aviaTicket->price;
    }

    /**
     * Возвращяет цену за заказ без багажа
     *
     * @return float|int
     */
    public function getPriceWithoutLuggage()
    {
        return $this->aviaTicketBack
            ? $this->aviaTicketBack->priceWithoutLuggage + $this->aviaTicket->priceWithoutLuggage
            : $this->aviaTicket->priceWithoutLuggage;
    }

    /**
     * Возвращяет цену со скидкой за заказ
     *
     * @return float
     */
    public function getPriceWithSale(): float
    {
        return $this->aviaTicketBack
            ? $this->aviaTicketBack->priceWithSale + $this->aviaTicket->priceWithSale
            : $this->aviaTicket->priceWithSale;
    }

    /**
     * Возвращяет цену со скидкой за заказ без багажа
     *
     * @return float
     */
    public function getPriceWithSaleWithoutLuggage(): float
    {
        return $this->aviaTicketBack
            ? $this->aviaTicketBack->priceWithSaleWithoutLuggage + $this->aviaTicket->priceWithSaleWithoutLuggage
            : $this->aviaTicket->priceWithSaleWithoutLuggage;
    }

    /**
     * Возвращяет цену за туриста
     *
     * @param $type
     * @return float
     */
    public function getPriceForPerson($type): float
    {
        $countPerson = 0;

        if ($type == AviaTicketOrder::TYPE_PERSON_MRS || $type == AviaTicketOrder::TYPE_PERSON_MR) {
            $type = AviaTicket::ADULT;
            $countPerson = $this->quantity_adults;
        } else if ($type == AviaTicketOrder::TYPE_PERSON_CHD) {
            $type = AviaTicket::CHILD;
            $countPerson = $this->quantity_children;
        } else if ($type == AviaTicketOrder::TYPE_PERSON_INF) {
            $type = AviaTicket::BABY;
            $countPerson = $this->quantity_infants;
        }

        $price = $this->aviaTicket->getPriceForPerson($type);
        if ($this->aviaTicketBack) {
            $price += $this->aviaTicketBack->getPriceForPerson($type);
        }

        return $price * $countPerson;
    }

    public function getPriceAdditionalService()
    {
        $modelAdditionalService = new AdditionalService();
        return $modelAdditionalService->getOrderPrice('avia', $this->id);
    }

    /**
     * Событие при смене статуса заявки
     *
     * @return void
     */
    private function statusChanged()
    {
        if ($this->isAttributeChanged('status')) {
            $this->status_is_changed = 1;
        }

        if (in_array($this->status, [self::STATUS_PAID, self::STATUS_DONE, self::STATUS_CANCEL])) {
            $this->status_is_changed = 0;
        }
    }

    /**
     * Возвращяет код PNR
     *
     * @param $length
     * @return string
     */
    public static function generatePNR($length = 6): string
    {
        $charactersLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersDigits = '0123456789';

        $pnr = '';

        do {
            for ($i = 0; $i < $length / 2; $i++) {
                $pnr .= $charactersLetters[rand(0, strlen($charactersLetters) - 1)];
            }

            // Сгенерировать цифры
            for ($i = 0; $i < ceil($length / 2); $i++) {
                $pnr .= $charactersDigits[rand(0, strlen($charactersDigits) - 1)];
            }

            // Перемешать символы PNR
            $pnr = str_shuffle($pnr);

            // Проверяем, есть ли такой PNR уже в базе данных
            $exists = AviaTicketOrder::find()->where(['pnr' => $pnr])->exists();
        } while ($exists); // Если PNR уже есть в базе, повторяем генерацию

        return $pnr;
    }

    private function setPerson()
    {
        $this->aviaTicket->setAdult($this->quantity_adults);
        $this->aviaTicket->setChild($this->quantity_children);
        $this->aviaTicket->setBaby($this->quantity_infants);
        if ($this->aviaTicketBack) {
            $this->aviaTicketBack->setAdult($this->quantity_adults);
            $this->aviaTicketBack->setChild($this->quantity_children);
            $this->aviaTicketBack->setBaby($this->quantity_infants);
        }
    }

    public function getOrderInvoiceAllForPay()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_HOTEL,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_FOR_PAY,
            ])
            ->all();
    }

    public function getOrderInvoiceAllForPaid()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_HOTEL,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_PAID,
            ])
            ->all();
    }

    public function getOrderInvoiceLastForPay()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
            'lastNumber' => true,
        ]);
    }

    public function getOrderInvoiceForPay()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_AVIA,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
        ]);
    }

    public function getOrderInvoicePaid()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_AVIA,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_PAID,
        ]);
    }

    /**
     * Gets query for [[OrderComment]].
     *
     * @return ActiveQuery
     */
    public function getOrderComment()
    {
        return $this->hasOne(OrderComment::class, ['order_id' => 'id'])
            ->where(['type' => OrderComment::TYPE_AVIA])
            ->inverseOf('orderAvia');
    }
}

