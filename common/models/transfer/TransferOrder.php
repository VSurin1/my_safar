<?php

namespace common\models\transfer;

use common\helpers\CurrencyHelper;
use common\models\City;
use common\models\ExchangeRate;
use common\models\OrderComment;
use common\models\OrderInvoices;
use common\models\service\AdditionalService;
use common\models\user\UserDocs;
use common\models\user\UserNotice;
use common\models\UserTransaction;
use common\models\UserTransactionCurrency;
use common\models\transfer\TransferRoute;
use common\models\voucher\VoucherLogo;
use yii\base\Exception;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\web\ForbiddenHttpException;
use yii\web\UploadedFile;
use common\models\Options;
use common\models\User;
use common\models\transfer\Transfer as TransferTransfer;
use Yii;

/**
 * This is the model class for table "transfer_order".
 *
 * @property int $id
 * @property int $user_id
 * @property int $first_name
 * @property int $last_name
 * @property int $transfer_airport_id
 * @property int $from_city
 * @property int $to_city
 * @property int $transfer_id
 * @property int $transfer_route_id
 * @property int $guide_is
 * @property int $count_people
 * @property string $date
 * @property string $date_arrival
 * @property string $terminal_number_of_departure
 * @property string $flight_number_of_departure
 * @property string $date_of_departure
 * @property string $time_of_departure
 * @property string $time_of_arrival
 * @property string $terminal_number
 * @property string $phone
 * @property string $whatsapp
 * @property string $ticket
 * @property User $user
 * @property TransferAirport $airport
 * @property Transfer $transfer
 * @property TransferRoute $transferRoute
 * @property float $price
 * @property int $status
 * @property int|null $status_is_changed
 * @property string|null $cancel_message
 * @property int $return_flight
 *
 * @property TransferOrderFile[] $transferOrderFiles
 * @property City $fromCity
 * @property City $toCity
 * @property float $fullPrice
 * @property null|string $priceFormat
 * @property null|string $priceWithoutSaleFormat
 * @property OrderComment $orderComment
 *
 * @property OrderInvoices $orderInvoiceAllForPay
 * @property OrderInvoices $orderInvoiceAllForPaid
 */
class TransferOrder extends \yii\db\ActiveRecord
{
    const STATUS_CANCEL = 0;
    const STATUS_WAIT_CONFIRM_EMAIL = 1;
    const STATUS_WAIT_MODERATOR = 2;
    const STATUS_CONFIRMED = 3;
    const STATUS_DONE = 4;
    const STATUS_PAID = 5;
    const STATUS_WAIT_PAID = 6;

    private static $countStatusIsChanged;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['last_name'], 'required', 'message' => Yii::t('app', 'Укажите фамилию')
            ],
            [
                ['first_name'], 'required', 'message' => Yii::t('app', 'Укажите имя')
            ],
            [
                ['phone'], 'required', 'message' => Yii::t('app', 'Укажите телефон')
            ],
            [
                ['whatsapp'], 'required', 'message' => Yii::t('app', 'Укажите WhatsApp')
            ],
            [
                ['date_arrival'], 'required', 'message' => Yii::t('app', 'Укажите дату прилета')
            ],
            [
                ['time_of_arrival'], 'required', 'message' => Yii::t('app', 'Укажите время прилета')
            ],
            [
                ['flight_number'], 'required', 'message' => Yii::t('app', 'Укажите номер рейса')
            ],
            [
                ['terminal_number'], 'required', 'message' => Yii::t('app', 'Укажите номер терминала')
            ],
            [
                ['date_of_departure'], 'required', 'message' => Yii::t('app', 'Укажите дату вылета')
            ],
            [
                ['time_of_departure'], 'required', 'message' => Yii::t('app', 'Укажите время вылета')
            ],
            [
                ['flight_number_of_departure'], 'required', 'message' => Yii::t('app', 'Укажите номер рейса вылета')
            ],
            [
                ['terminal_number_of_departure'], 'required', 'message' => Yii::t('app', 'Укажите номер терминала вылета')
            ],
            [
                [
                    'user_id', 'transfer_airport_id', 'from_city', 'to_city', 'transfer_id', 'count_people', 'date'
                ], 'required'
            ],
            [
                [
                    'user_id', 'transfer_airport_id', 'transfer_id', 'from_city', 'to_city', 'guide_is',
                    'count_people', 'status', 'status_is_changed', 'return_flight'
                ],
                'integer'
            ],
            [['date', 'date_arrival', 'time_of_arrival', 'date_of_departure', 'time_of_departure'], 'safe'],
            [['phone', 'flight_number', 'terminal_number', 'flight_number_of_departure', 'terminal_number_of_departure'], 'string', 'max' => 50],
            [['ticket', 'cancel_message', 'first_name', 'last_name', 'whatsapp'], 'string', 'max' => 255],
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
            'id' => 'ID',
            'user_id' => 'Заказчик',
            'last_name' => 'Фамилия',
            'first_name' => 'Имя',
            'transfer_airport_id' => 'Аэропорт',
            'from_city' => 'Город отправления',
            'to_city' => 'Город прибытия',
            'transfer_id' => 'Вид трансфера',
            'guide_is' => 'Туроператор экскурсовод',
            'count_people' => 'Количество человек',
            'date' => 'Дата',
            'date_arrival' => 'Дата и время прилёта',
            'date_of_departure' => 'Дата вылета',
            'time_of_departure' => 'Время вылета',
            'time_of_arrival' => 'Время прибытия',
            'flight_number' => 'Номер рейса',
            'terminal_number' => 'Номер терминала',
            'flight_number_of_departure' => 'Номер рейса вылета',
            'terminal_number_of_departure' => 'Номер терминала вылета',
            'phone' => 'Телефон',
            'whatsapp' => 'WhatsApp',
            'ticket' => 'Билет',
            'status' => 'Статус',
            'cancel_message' => 'Причина отмены заявки',
            'return_flight' => 'Обратный вылет'
        ];
    }

    public function beforeSave($insert) {
        if (!empty($this->date)) {
            $this->date = date('Y-m-d', strtotime($this->date));
        }

        if ($this->date_arrival) {
            $this->date_arrival = date('Y-m-d', strtotime($this->date_arrival)) . ' ' . $this->time_of_arrival;
        }

        if (!empty($this->date_of_departure)) {
            $this->date_of_departure = date('Y-m-d', strtotime($this->date_of_departure));
        }

        if ($this->return_flight == 0) {
            $this->date_of_departure = null;
            $this->time_of_departure = '00:00:00';
            $this->flight_number_of_departure = '';
            $this->terminal_number_of_departure = '';
        }

        $this->statusChanged();

        return parent::beforeSave($insert);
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
                UserNotice::checkOrderTransfer($this->user, $this->id);

                if ($this->user->send_mail_visa && $changedAttributes['status'] === TransferOrder::STATUS_WAIT_MODERATOR) {
                    $user = User::find()->joinWith(['userDetail', 'roles'])
                        ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])->all();
                    $modelVoucherLogo = VoucherLogo::findOne(1);

                    foreach ($user as $item) {
                        $status = self::getStatuses();
                        $status = !empty($status[$this->status]) ? $status[$this->status] : $this->status;

                        $this->sendEmail(
                            'Сменился статус заявки на ' . $status . ' №' . $this->id,
                            $item->email,
                            'emailManagerTourOrder-html',
                            ['user' => $this->user, 'logo' => $modelVoucherLogo]
                        );
                    }
                }

                if (!$this->user || !$this->user->userDetail->phone) {
                    return true;
                }
            }
        } else {
            UserNotice::newOrderTransfer($this->user, $this->id);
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

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id'])->inverseOf('orders');
    }

    /**
     * Gets query for [[TransferAirport]].
     *
     * @return ActiveQuery
     */
    public function getAirport()
    {
        return $this->hasOne(TransferAirport::class, ['id' => 'transfer_airport_id'])->inverseOf('orders');
    }

    /**
     * Gets query for [[City]].
     *
     * @return ActiveQuery
     */
    public function getFromCity()
    {
        return $this->hasOne(City::class, ['id' => 'from_city']);
    }

    /**
     * Gets query for [[City]].
     *
     * @return ActiveQuery
     */
    public function getToCity()
    {
        return $this->hasOne(City::class, ['id' => 'to_city']);
    }

    /**
     * Gets query for [[Transfer]].
     *
     * @return ActiveQuery
     */
    public function getTransfer()
    {
        return $this->hasOne(TransferTransfer::class, ['id' => 'transfer_id'])->inverseOf('orders');
    }

    /**
     * Gets query for [[TransferRoute]].
     *
     * @return ActiveQuery
     */
    public function getTransferRoute()
    {
        return $this->hasOne(TransferRoute::class, ['id' => 'transfer_route_id']);
    }

    /**
     * @return float|int|null
     */
    public function getPrice()
    {
        $guideOptionsPrice = 0;
        if ($this->guide_is) {
            $guideOptionsPrice = Options::findOne(['name' => Transfer::OPTION_NAME_GUIDE_AMOUNT])->value;
        }

        $transferPrice = 0;
        if ($this->transfer) {
            $transferPrice = $this->transfer->price;
        }

        $transferRoutePrice = 0;
        if ($this->transferRoute) {
            $transferRoutePrice = $this->transferRoute->price;
        }

        return $guideOptionsPrice + $transferPrice + $transferRoutePrice;
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_CANCEL => Yii::t('app', 'Отменена'),
            self::STATUS_WAIT_CONFIRM_EMAIL => Yii::t('app', 'Ждет подтверждения email'),
            self::STATUS_WAIT_MODERATOR => Yii::t('app', 'В работе'),
            self::STATUS_CONFIRMED => Yii::t('app', 'Подтверждена'),
            self::STATUS_PAID => Yii::t('app', 'Оплачен'),
            self::STATUS_DONE => Yii::t('app', 'Выполнен'),
            self::STATUS_WAIT_PAID => Yii::t('app', 'Ожидает оплату'),
        ];
    }

    public static function getStatusesWithReport()
    {
        return [
            self::STATUS_CANCEL => ['key' => self::STATUS_CANCEL, 'label' => Yii::t('app', 'Отменена')],
            self::STATUS_WAIT_CONFIRM_EMAIL => ['key' => self::STATUS_WAIT_CONFIRM_EMAIL, 'label' => Yii::t('app', 'Ждет подтверждения email')],
            self::STATUS_WAIT_MODERATOR => ['key' => self::STATUS_WAIT_MODERATOR, 'label' => Yii::t('app', 'В работе')],
            self::STATUS_CONFIRMED => ['key' => self::STATUS_CONFIRMED, 'label' => Yii::t('app', 'Подтверждена')],
            self::STATUS_PAID => ['key' => self::STATUS_PAID, 'label' => Yii::t('app', 'Оплачен')],
            self::STATUS_DONE => ['key' => self::STATUS_DONE, 'label' => Yii::t('app', 'Выполнен')],
            self::STATUS_WAIT_PAID => ['key' => self::STATUS_WAIT_PAID, 'label' => Yii::t('app', 'Ожидает оплату')],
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

    public function paid($type = UserTransaction::TYPE_FREEDOM_PAY_TRANSFER)
    {
        if ($this->status == self::STATUS_WAIT_PAID) {
            $this->status = self::STATUS_PAID;
            if ($this->save(false)) {
                $fullPrice = CurrencyHelper::convertCurrency($this->fullPrice, 'usd', 'kgs');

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

    public function upload()
    {
        try {
            $this->imageFile = UploadedFile::getInstance($this, "ticket");
            if (!is_dir('uploads/transfer_tickets/' . $this->id)) {
                mkdir('uploads/transfer_tickets/' . $this->id);
            }

            $fileName = $this->imageFile->baseName . '__' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs('uploads/transfer_tickets/' . $this->id . '/' . $fileName);
            $this->ticket = $fileName;
            return $this->update();
        } catch (Exception $e) {

        }
    }

    /**
     * @return string|null
     */
    public function getPriceWithoutSaleFormat(): ?string
    {
        return CurrencyHelper::getPriceFormat($this->status, $this->id, $this->price);
    }

    /**
     * @return float
     */
    public function getFullPrice(): float
    {
        $price = $this->price + $this->getPriceAdditionalService();

        if (!empty($this->user) && ($this->user->isAgent() || $this->user->isSubAgent())) {
            $price -= $this->transfer->getAgentEarn($this->price, $this->user);
        }

        return $price;
    }

    /**
     * @return string|null
     */
    public function getPriceFormat()
    {
        return CurrencyHelper::getPriceFormat($this->status, $this->id, $this->fullPrice);
    }

    public function getTransferOrderFiles()
    {
        return $this->hasMany(TransferOrderFile::class, ['transfer_order_id' => 'id']);
    }

    public function getUserDocsFiles()
    {
        return $this->hasMany(UserDocs::class, ['order_id' => 'id'])->where(['order_type' => 'transfer']);
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

    /**
     * Получить количество заявок в кторых изменился статус
     *
     * @return bool|int|string|null
     */
    public static function getCountStatusIsChanged()
    {
        if (Yii::$app->user->identity) {
            if (!self::$countStatusIsChanged) {
                self::$countStatusIsChanged = self::find()->joinWith('transfer')
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status' => [
                            self::STATUS_WAIT_MODERATOR, self::STATUS_CONFIRMED, self::STATUS_WAIT_PAID,
                        ]
                    ])
                    ->andWhere(['is', 'transfer.is_deleted', new \yii\db\Expression('null')])
                    ->count();
            }

            return self::$countStatusIsChanged;
        }

        return false;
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

    public function getPriceAdditionalService()
    {
        $modelAdditionalService = new AdditionalService();
        return $modelAdditionalService->getOrderPrice('transfer', $this->id);
    }

    public function getOrderInvoiceAllForPay()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_TRANSFER,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_FOR_PAY,
            ])
            ->all();
    }

    public function getOrderInvoiceAllForPaid()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_TRANSFER,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_PAID,
            ])
            ->all();
    }

    public function getOrderInvoiceForPay()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TRANSFER,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
        ]);
    }

    public function getOrderInvoicePaid()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TRANSFER,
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
            ->where(['type' => OrderComment::TYPE_TRANSFER])
            ->inverseOf('orderTransfer');
    }
}
