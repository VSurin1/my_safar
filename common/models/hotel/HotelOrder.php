<?php

namespace common\models\hotel;

use common\models\OrderComment;
use common\models\OrderInvoices;
use common\models\service\AdditionalService;
use common\models\transfer\TransferOrderFile;
use common\models\user\UserDocs;
use Yii;
use yii\behaviors\TimestampBehavior;
use common\models\HotelRoom;
use common\models\User;
use common\models\user\UserNotice;
use common\models\hotel\HotelOrderFile;
use DateInterval;
use DatePeriod;
use DateTime;
use yii\base\Exception;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use common\models\UserTransaction;
use common\helpers\CurrencyHelper;
use common\models\ExchangeRate;
use common\models\UserTransactionCurrency;

/**
 * @property int $id
 * @property int $user_id
 * @property string $date_from
 * @property string $date_to
 * @property string $first_name
 * @property string $last_name
 * @property string $middle_name
 * @property string $phone_booking
 * @property string $email_booking
 * @property int $room_id
 * @property array $modelsRoom
 * @property array $hotelOrderRooms
 * @property int $status
 * @property int $adults
 * @property int $childrens
 * @property int $babies
 *
 * @property User $user
 * @property HotelRoom $room
 * @property OrderComment $orderComment
 *
 * @property OrderInvoices $orderInvoiceAllForPay
 * @property OrderInvoices $orderInvoiceAllForPaid
 * @property OrderInvoices $orderInvoiceLastForPay
 */
class HotelOrder extends \yii\db\ActiveRecord
{
    const STATUS_CANCEL = 0;
    const STATUS_WAIT_CONFIRM_EMAIL = 1;
    const STATUS_WAIT_MODERATOR = 2;
    const STATUS_CONFIRMED = 3;
    const STATUS_DONE = 4;
    const STATUS_PAID = 5;
    const STATUS_WAIT_PAID = 6;

    private static $countOrderIsWorking;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'date_from', 'date_to', 'first_name', 'last_name', 'phone_booking', 'room_id', 'adults',
                    'childrens', 'babies',
                ],
                'required'
            ],
            [['date_from', 'date_to'], 'safe'],
            [['user_id', 'room_id', 'status', 'adults', 'childrens', 'babies'], 'integer'],
            [['first_name', 'last_name', 'middle_name', 'phone_booking', 'email_booking'], 'string', 'max' => 255],
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => '№ заказа',
            'date_from' => 'Дата заезда',
            'date_to' => 'Дата выезда',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'middle_name' => 'Отчество',
            'phone_booking' => 'Телефон',
            'email_booking' => 'Email',
            'room_id' => 'Номер',
            'status' => 'Статус',
        ];
    }

    /**
     * After record is saved
     *
     * @param $insert
     * @param $changedAttributes
     *
     * @return true|void
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!$insert) {
            if (!empty($changedAttributes['status']) && ($changedAttributes['status'] != $this->status)) {
                UserNotice::checkOrderHotel($this->user, $this->id);

                if (!$this->user || !$this->user->userDetail->phone) {
                    return true;
                }
            }
        } else {
            if ($this->user) {
                UserNotice::newOrderHotel($this->user, $this->id);
            }
        }
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(HotelRoom::class, ['id' => 'room_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModelsRoom()
    {
        return $this->hasMany(HotelRoom::class, ['id' => 'hotel_room_id'])
            ->viaTable('hotel_order_rooms', ['hotel_order_id' => 'id']);
    }

    public function getHotelOrderRooms()
    {
        return $this->hasMany(HotelOrderRooms::class, ['hotel_order_id' => 'id'])->indexBy('hotel_room_id');
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getHotelOrderFiles()
    {
        return $this->hasMany(HotelOrderFile::class, ['hotel_order_id' => 'id']);
    }

    public function getUserDocsFiles()
    {
        return $this->hasMany(UserDocs::class, ['order_id' => 'id'])->where(['order_type' => 'hotel']);
    }

    public function getStatusName()
    {
        switch ($this->status) {
            case self::STATUS_CANCEL:
                return 'Отменен';
            case self::STATUS_WAIT_CONFIRM_EMAIL:
                return 'Ожидает подтверждения по email';
            case self::STATUS_WAIT_MODERATOR:
                return 'Ожидает подтверждения модератора';
            case self::STATUS_CONFIRMED:
                return 'Подтвержден';
            case self::STATUS_DONE:
                return 'Завершен';
            case self::STATUS_PAID:
                return 'Оплачен';
            case self::STATUS_WAIT_PAID:
                return 'Ожидает оплаты';
            default:
                return 'Неизвестный статус';
        }
    }

    public function getStatuses(): array
    {
        return [
            self::STATUS_CANCEL => 'Отменен',
            self::STATUS_WAIT_CONFIRM_EMAIL => 'Ожидает подтверждения по email',
            self::STATUS_WAIT_MODERATOR => 'Ожидает подтверждения модератора',
            self::STATUS_CONFIRMED => 'Подтвержден',
            self::STATUS_DONE => 'Завершен',
            self::STATUS_PAID => 'Оплачен',
            self::STATUS_WAIT_PAID => 'Ожидает оплаты',
        ];
    }

    public static function getStatusesWithReport()
    {
        return [
            self::STATUS_CANCEL => ['key' => self::STATUS_CANCEL, 'label' => 'Отменен'],
            self::STATUS_WAIT_CONFIRM_EMAIL => ['key' => self::STATUS_WAIT_CONFIRM_EMAIL, 'label' => 'Ожидает подтверждения по email'],
            self::STATUS_WAIT_MODERATOR => ['key' => self::STATUS_WAIT_MODERATOR, 'label' => 'Ожидает подтверждения модератора'],
            self::STATUS_CONFIRMED => ['key' => self::STATUS_CONFIRMED, 'label' => 'Подтвержден'],
            self::STATUS_PAID => ['key' => self::STATUS_PAID, 'label' => 'Завершен'],
            self::STATUS_DONE => ['key' => self::STATUS_DONE, 'label' => 'Оплачен'],
            self::STATUS_WAIT_PAID => ['key' => self::STATUS_WAIT_PAID, 'label' => 'Ожидает оплаты'],
        ];
    }

    public function getPrice()
    {
        // Step 1: Convert date strings to DateTime objects
        $dateFromObj = new DateTime($this->date_from);
        $dateToObj = new DateTime($this->date_to);

        // Step 2: Calculate the number of days between the two dates
        $interval = new DateInterval('P1D'); // 1 day interval
        $dateRange = new DatePeriod($dateFromObj, $interval, $dateToObj);

        // Step 3: Get the daily price for the room and calculate the sum price
        $sumPrice = 0;
        foreach ($dateRange as $date) {
            if ($date < $dateToObj) {
                $dailyPrice = 0;
                foreach ($this->modelsRoom as $item) {
                    $dailyPrice += $item->getPriceByDay($date->format('Y-m-d'), $this);
                }
                $sumPrice += $dailyPrice;
            }
        }

        if ($sumPrice === 0) {
            $date = new DateTime($this->date_from);
            foreach ($this->modelsRoom as $item) {
                $sumPrice += $item->getPriceByDay($date->format('Y-m-d'),  $this);
            }
            $sumPrice = $sumPrice;
        }

        return $sumPrice + $this->getPriceAdditionalService();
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
     * Sends email to user
     *
     * @param $subject
     * @param $templateHtml
     * @param $params
     *
     * @return bool
     */
    protected function sendEmail($subject, $email, $templateHtml, $params = [])
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => $templateHtml],
                    $params
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($email)
                ->setSubject($subject)
                ->send();

            if (!$result) {
                Yii::error('Failed to send email');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        return false;
    }

    public function paid($type = UserTransaction::TYPE_FREEDOM_PAY_HOTEL)
    {
        if ($this->status == self::STATUS_WAIT_PAID) {
            $this->status = self::STATUS_PAID;
            if ($this->save(false)) {
                $fullPrice = CurrencyHelper::convertCurrency($this->price, 'usd', 'kgs');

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
     * Получить количество заявок в кторых изменился статус
     *
     * @return bool|int|string|null
     */
    public static function getCountOrderInWorking()
    {
        if (Yii::$app->user->identity) {
            if (!self::$countOrderIsWorking) {
                self::$countOrderIsWorking = self::find()
                    ->joinWith(['room', 'room.hotel'])
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status' => [
                            self::STATUS_WAIT_MODERATOR, self::STATUS_CONFIRMED, self::STATUS_WAIT_PAID,
                        ]
                    ])
                    ->andWhere(['is', 'hotel_room.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['is', 'hotel.is_deleted', new \yii\db\Expression('null')])
                    ->count();
            }

            return self::$countOrderIsWorking;
        }

        return false;
    }

    public function getRoomsCollection($request): array
    {
        $result = [];
        foreach ($request as $key => $item) {
            if ($item < 1) {
                continue;
            }

            $result[] = [
                'hotel_room_id' => (int)$key,
                'person' => (int)$item
            ];
        }

        return $result;
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

    public function getPriceAdditionalService()
    {
        $modelAdditionalService = new AdditionalService();
        return $modelAdditionalService->getOrderPrice('hotel', $this->id);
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
            'typeOrder' => OrderInvoices::TYPE_ORDER_HOTEL,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
        ]);
    }

    public function getOrderInvoicePaid()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_HOTEL,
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
            ->where(['type' => OrderComment::TYPE_HOTEL])
            ->inverseOf('orderHotel');
    }

}