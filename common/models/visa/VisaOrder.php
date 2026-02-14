<?php

namespace common\models\visa;

use common\helpers\CurrencyHelper;
use common\models\Country;
use common\models\ExchangeRate;
use common\models\OrderComment;
use common\models\OrderInvoices;
use common\models\service\AdditionalService;
use common\models\user\UserDocs;
use common\models\UserTransactionCurrency;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\web\ForbiddenHttpException;
use yii\base\Exception;
use yii\db\ActiveQuery;
use common\models\User;
use common\models\UserTransaction;
use common\models\user\UserNotice;
use common\models\Options;

/**
 * This is the model class for table "visa_order".
 *
 * @property int $id
 * @property int $user_id
 * @property int $country_id
 * @property int $visa_view_id
 * @property int $people_count
 * @property string $date
 * @property float $price
 * @property int $status
 * @property int|null $status_is_changed
 * @property string|null $cancel_message
 *
 * @property User $user
 * @property Country $country
 * @property VisaView $visaView
 * @property VisaOrderPerson $orderPersons
 * @property VisaOrderFile[] $visaOrderFiles
 * @property float $priceWithoutSale
 * @property null|string $priceWithoutSaleFormat
 * @property float $fullPrice
 * @property int $countPerson
 * @property int $transfer
 * @property float $priceTransfer
 * @property OrderComment $orderComment
 *
 * @property OrderInvoices $orderInvoiceAllForPay
 * @property OrderInvoices $orderInvoiceAllForPaid
 * @property OrderInvoices $orderInvoiceLastForPay
 */
class VisaOrder extends \yii\db\ActiveRecord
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
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'visa_order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'country_id', 'visa_view_id', 'people_count', 'date', 'price'], 'required'],
            [
                ['user_id', 'country_id', 'visa_view_id', 'people_count', 'status', 'transfer', 'status_is_changed'],
                'integer'
            ],
            [['price'], 'number'],
            [['date'], 'safe'],
            [['cancel_message '], 'string', 'max' => 255],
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
            'country_id' => 'Страна',
            'visa_view_id' => 'Вид визы',
            'people_count' => 'Количество человек',
            'date' => 'Дата',
            'price' => 'Цена',
            'cancel_message' => 'Причина отмены заявки',
        ];
    }

    public function beforeSave($insert) {
        if (!empty($this->date)) {
            $this->date = date('Y-m-d', strtotime($this->date));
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
                UserNotice::checkOrderVisa($this->user, $this->id);

                if (!$this->user || !$this->user->userDetail->phone) {
                    return true;
                }
            }
        } else {
            UserNotice::newOrderVisa($this->user, $this->id);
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
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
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
     * Gets query for [[Country]].
     *
     * @return ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }

    /**
     * Gets query for [[VisaView]].
     *
     * @return ActiveQuery
     */
    public function getVisaView()
    {
        return $this->hasOne(VisaView::class, ['id' => 'visa_view_id'])->inverseOf('visaOrder');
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

    public function getOrderPersons()
    {
        return $this->hasMany(VisaOrderPerson::class, ['visa_order_id' => 'id']);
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

    public function paid($type = UserTransaction::TYPE_FREEDOM_PAY_VISA)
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

    public function getCountPerson(): int
    {
        return $this->hasMany(VisaOrderPerson::class, ['visa_order_id' => 'id'])->count();
    }

    public function getPriceWithoutSale()
    {
        $transferPrice = 0;
        if ($this->transfer) {
            $transferPrice += $this->priceTransfer;
        }

        return $this->price * $this->people_count + ($transferPrice * $this->people_count);
    }

    /**
     * @return string|null
     */
    public function getPriceWithoutSaleFormat(): ?string
    {
        return CurrencyHelper::getPriceFormat($this->status, $this->id, $this->priceWithoutSale);
    }

    public function getFullPrice(): float
    {
        $price = $this->priceWithoutSale + $this->getPriceAdditionalService();

        if (!empty($this->user) && ($this->user->isAgent() || $this->user->isSubAgent())) {
            if ($this->visaView->agent_type_price === $this->visaView::TYPE_AGENT_PRICE_FIX) {
                $price -= ($this->visaView->getAgentEarn($this->price, $this->user->id) * $this->people_count);
            } else {
                $price -= $this->visaView->getAgentEarn($this->price, $this->user->id);
            }
        }
        return $price;
    }

    public function getClientFullPrice(): float
    {
        $price = $this->price + $this->getPriceAdditionalService();

        return $price;
    }

    public function getPriceFormat()
    {
        return CurrencyHelper::getPriceFormat($this->status, $this->id, $this->fullPrice);
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

    public function getVisaOrderFiles()
    {
        return $this->hasMany(VisaOrderFile::class, ['visa_order_id' => 'id']);
    }

    public function getUserDocsFiles()
    {
        return $this->hasMany(UserDocs::class, ['order_id' => 'id'])->where(['order_type' => 'visa']);
    }

    /**
     * Цена за трансфер
     *
     * @return float
     */
    public function getPriceTransfer(): float
    {
        return Options::findOne(['name' => Options::OPTION_NAME_VISA_TRANSFER_AMOUNT])->value ?? 0;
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
                self::$countStatusIsChanged = self::find()->joinWith('visaView')
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status' => [
                            self::STATUS_WAIT_MODERATOR, self::STATUS_CONFIRMED, self::STATUS_WAIT_PAID,
                        ]
                    ])
                    ->andWhere(['is', 'visa_view.is_deleted', new \yii\db\Expression('null')])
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
        return $modelAdditionalService->getOrderPrice('visa', $this->id);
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

    public function getOrderInvoiceLastForPay()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
            'lastNumber' => true,
        ]);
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
            'typeOrder' => OrderInvoices::TYPE_ORDER_VISA,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
        ]);
    }

    public function getOrderInvoicePaid()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_VISA,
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
            ->where(['type' => OrderComment::TYPE_VISA])
            ->inverseOf('orderVisa');
    }
}
