<?php

namespace common\models;

use common\helpers\CurrencyHelper;
use common\helpers\tour\TourPriceHelper;
use common\models\service\AdditionalService;
use common\models\service\additional_service\OrdersAddServiceStandard;
use common\models\service\additional_service\OrdersAddServiceTrain;
use common\models\service\additional_service\OrdersAddServiceTransfer;
use common\models\user\UserDocs;
use common\models\voucher\VoucherLogo;
use common\services\invoice\PdfInvoiceService;
use frontend\models\PartnerTeamMember;
use managers\frontend\models\PartnerPaymentSettings;
use common\models\partners\PaUserTransaction;
use Mpdf\MpdfException;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\Type\PdfTypeException;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\base\Exception;
use yii\behaviors\AttributeBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Sendpulse\RestApi\ApiClient;
use Sendpulse\RestApi\Storage\FileStorage;
use common\models\user\UserNotice;
use frontend\models\form\SignupUserForm;
use partners\frontend\models\search\PaUserTransactionSearch;

/**
 * This is the model class for table "{{%order}}".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $email
 * @property string|null $verification_token
 * @property int|null $status
 * @property int|null $status_is_changed
 * @property string|null $token
 * @property float $price_source
 * @property float $price
 * @property float|null $admin_price
 * @property float|null $admin_price_with_sale
 * @property string|null $admin_price_date
 * @property string|null $admin_price_comment
 * @property float $price_with_sale
 * @property string|null $currency
 * @property float $rate
 * @property integer $agent_percentage
 * @property string|null $comment
 * @property string|null $ticket_number
 * @property int|null $fast_order_disable
 * @property string|null $cancel_message
 * @property int $tour_core_id
 * @property int|null $order_from_widget
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $note
 * @property int $prepayment_percentage
 * @property bool $is_show_modal_success_order
 *
 * @property User $user
 * @property-read string $textStatus
 * @property OrderItem[] $orderItems
 * @property OrderPackage[] $orderPackage
 * @property OrderTourist[] $orderTourist
 * @property OrderCustomer[] $orderCustomer
 * @property OrderNote[] $orderNote
 * @property OrdersAddServiceStandard[] $orderAdditionalStandardServices
 * @property OrdersAddServiceTrain[] $orderAdditionalTrainServices
 * @property OrdersAddServiceTransfer[] $orderAdditionalTransferServices
 * @property int $countUser
 * @property OrderFile[] $orderFiles
 * @property float $orderPrice
 * @property float $pricePackage
 * @property float $pricePackageUsd
 * @property float $priceAdditionalService
 * @property UserDocs[] $userDocsFiles
 * @property OrderInvoices $orderInvoiceLastForPay
 * @property OrderInvoices $orderInvoiceAllForPay
 * @property OrderInvoices $orderInvoiceAllForPaid
 * @property OrderInvoices $orderInvoiceLastForPaid
 * @property OrderInvoices $orderInvoiceForPay
 * @property OrderInvoices $orderInvoiceForPay2
 * @property OrderInvoices $orderInvoicePaid
 * @property OrderInvoices $orderInvoicePaid2
 * @property OrderComment $orderComment
 */
class Order extends ActiveRecord
{
    const SCENARIO_GUEST = 'guest';
    const SCENARIO_USER = 'user';
    const SCENARIO_ADMIN_CHANGE_PRICE = 'admin_change_price';

    const STATUS_CANCEL = 0;
    const STATUS_WAIT_CONFIRM_EMAIL = 1;
    const STATUS_WAIT_MODERATOR = 2;
    const STATUS_CONFIRMED = 3;
    const STATUS_DONE = 4;
    const STATUS_PAID = 5;
    const STATUS_WAIT_PAID = 6;

    const ORDER_FROM_WIDGET = 1;

    private static $countStatusIsChanged;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order}}';
    }

    public function scenarios()
    {
        return [
            self::SCENARIO_DEFAULT => [],
            self::SCENARIO_ADMIN_CHANGE_PRICE => ['admin_price_with_sale', 'admin_price', 'admin_price_comment'],
            self::SCENARIO_GUEST => ['comment', 'prepayment_percentage', 'tour_core_id'],
            self::SCENARIO_USER => ['comment', 'prepayment_percentage', 'tour_core_id'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'user_id',
                'updatedByAttribute' => false,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['user_id']
                ]
            ],
            [
                'class' => AttributeBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => 'agent_percentage',
                ],
                'value' => function ($event) {
                    return (
                        !Yii::$app->user->isGuest
                        && (Yii::$app->user->identity->isAgent() || Yii::$app->user->identity->isSubAgent())
                        ? Yii::$app->user->identity->agentGeneralInformation->agent_percentage
                        : null
                    );
                },
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['email', 'trim', 'on' => self::SCENARIO_GUEST],
            [
                ['email', 'tour_core_id'],
                'required',
                'on' => self::SCENARIO_GUEST,
                'message' => 'Значение не может быть пустым',
            ],
            ['email', 'email', 'on' => self::SCENARIO_GUEST],
            ['email', 'string', 'max' => 255, 'on' => self::SCENARIO_GUEST],
            [['comment', 'cancel_message'], 'string', 'max' => 255],
            [['note'], 'string'],
            [
                [
                    'ticket_number',
                    'fast_order_disable',
                    'tour_core_id',
                    'status_is_changed',
                    'order_from_widget',
                    'prepayment_percentage',
                ],
                'integer'
            ],
            ['prepayment_percentage', 'required', 'message' => Yii::t('app', 'Выберите пожалуйста процент оплаты')],
            [
                'prepayment_percentage',
                function ($attribute) {
                    $allowedValues = [100, 70, 30];

                    if (
                        !empty(current(Yii::$app->basket->getFromAny())->data->tourModel->tourAirline)
                        && current(Yii::$app->basket->getFromAny())->data->tourModel->tourCore->is_flight
                    ) {
                        $tourAirline = current(Yii::$app->basket->getFromAny())->data->tourModel->tourAirline[0];
                        $timeDeparture = $tourAirline->time_departure;
                        $dayUntilDeparture = \common\helpers\DateHelper::getDaysUntil($timeDeparture);

                        if ($dayUntilDeparture >= 7) {
                            $allowedValues = [100, 70, 30];
                        } elseif ($dayUntilDeparture >= 5) {
                            $allowedValues = [100, 70];
                        } else {
                            $allowedValues = [100];
                        }
                    }

                    if (!in_array($this->$attribute, $allowedValues)) {
                        $this->addError($attribute, 'Error prepayment percentage');
                    }
                }
            ],
            [['is_show_modal_success_order'], 'safe'],
            [['admin_price_with_sale', 'admin_price', 'admin_price_comment', 'admin_price_date'], 'required', 'on' => self::SCENARIO_ADMIN_CHANGE_PRICE],
            [['admin_price_with_sale', 'admin_price'], 'number'],
            ['admin_price_comment', 'string', 'max' => 255],
            ['admin_price_date', 'date', 'format' => 'php:Y-m-d H:i:s'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'ID',
            'email' => 'E-mail',
            'status' => 'Статус',
            'price_source' => 'Цена в USD',
            'price' => 'Цена',
            'admin_price_with_sale' => 'Цена со скидкой в USD',
            'admin_price' => 'Цена в USD',
            'price_with_sale' => 'Цена со скидкой',
            'currency' => 'Валюта',
            'rate' => 'Курс валют',
            'comment' => 'Комментарий',
            'ticket_number' => 'Номер билета',
            'created_at' => 'Создан в',
            'updated_at' => 'Изминен в',
            'agent_percentage' => 'Процент агента',
            'cancel_message' => 'Причина отмены заявки',
            'tour_core_id' => 'Id тура',
            'note' => 'Примечание',
            'admin_price_comment' => 'Коментарий к цене',
        ];
    }

    public function beforeSave($insert)
    {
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

        if (!$insert && !$this->order_from_widget) {
            if (!empty($changedAttributes['status']) && ($changedAttributes['status'] != $this->status)) {
                $tourCoreId = current($this->orderItems)->model->tours['tour_core_id'];
                $modelTourCore = TourCore::findOne($tourCoreId);
                UserNotice::checkOrder($this->user, $this->id);

                if ($this->user->send_mail_tour) {
                    $user = User::find()->joinWith(['userDetail', 'roles'])
                        ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])->all();
                    $modelVoucherLogo = VoucherLogo::findOne(1);

                    foreach ($user as $item) {
                        $this->sendEmail(
                            'Сменился статус заявки на ' . $this->getTextStatus() . ' №' . $this->id,
                            $item->email,
                            '@common/mail/' . 'emailManagerTourOrder-html',
                            ['user' => $this->user, 'logo' => $modelVoucherLogo]
                        );
                    }
                }

                if (!$this->user || !$this->user->userDetail->phone) {
                    return true;
                }

                $phones = [$this->user->userDetail->phone];
                $params = [
                    'sender' => 'Jazeera travel',
                    'body' => "Сменился статус заявки '" . $modelTourCore->title . "'\nСтатус: " . $this->getTextStatus(),
                ];
                $additionalParams = [
                    'transliterate' => 1
                ];

                try {
                    $SPApiClient = new ApiClient(
                        Yii::$app->params['sendpulse.api.user_id'],
                        Yii::$app->params['sendpulse.api.secret'],
                        new FileStorage(Yii::getAlias('@frontend') . '/web/temp/')
                    );

                    $SPApiClient->sendSmsByList($phones, $params, $additionalParams);
                } catch (Exception $e) {

                }
            }
        } else {
            if ($this->user) {
                UserNotice::newOrder($this->user, $this->id);
            }
        }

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
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for guest view
     */
    public function generateViewToken()
    {
        $this->token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function getTextStatus()
    {
        return self::getStatuses()[$this->status];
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

    /**
     * Gets query for [[OrderItems]].
     *
     * @return ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id'])->inverseOf('order');
    }

    /**
     * Gets query for [[OrderTourist]].
     *
     * @return ActiveQuery
     */
    public function getOrderTourist()
    {
        return $this->hasMany(OrderTourist::class, ['order_id' => 'id']);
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

    public static function getCurentStatuses()
    {
        return [
            self::STATUS_CANCEL => Yii::t('app', 'Отменена'),
            self::STATUS_WAIT_MODERATOR => Yii::t('app', 'В работе'),
            self::STATUS_CONFIRMED => Yii::t('app', 'Подтверждена'),
            self::STATUS_PAID => Yii::t('app', 'Оплачен'),
            self::STATUS_DONE => Yii::t('app', 'Выполнен'),
            self::STATUS_WAIT_PAID => Yii::t('app', 'Ожидает оплату'),
        ];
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
     * Sends info email about new booking to admin
     * @return bool whether the email was sent
     */
    public function sendNewBookingEmail()
    {
        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'newOrder-html', 'text' => 'newOrder-text'],
                    [
                        'orderId' => $this->id,
                        'logo' => $modelVoucherLogo
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo(Yii::$app->params['adminEmail'])
                ->setSubject('Бронирование на сайте ' . Yii::$app->name)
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
     * @return bool
     * @throws \Exception
     */
    public function loadModelFromBasketAndSave($modelOrderCustomer)
    {
        /**
         * @var BasketItem[] $items
         */
        $items = ArrayHelper::getColumn(Yii::$app->basket->getFromAny(), 'data');

        $tourId = current($items)->getPrepareDataForOrder()['tours']->id;
        $modelTour = Tour::findOne($tourId);

        if (
            Model::validateMultiple($items)
            && $modelTour->number_of_seats >= (current($items)->number_of_adults + current($items)->number_of_children)
        ) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $modelTourPriceHelper = new TourPriceHelper($modelTour, [
                    'countAdults' => current($items)->number_of_adults,
                    'countChildren' => current($items)->number_of_children,
                    'countBaby' => current($items)->number_of_baby,
                    'idRoomTypePlacement' => current($this->orderPackage)->types_room ?? 0,
                    'visaId' => current($items)->tour_visa_id ?? 1,
                    'foodId' => current($items)->tour_food_id ?? 1,
                ]);

                if (!empty($this->user) && ($this->user->isAgent() || $this->user->isSubAgent())) {
                    $price = $modelTourPriceHelper->calculatePriceForAgent()->getPrice();
                    $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent()->getPrice();
                } else {
                    $price = $modelTourPriceHelper->calculatePrice()->getPrice();
                    $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
                }

                $price += $this->priceAdditionalService;
                $priceWithSale += $this->priceAdditionalService;

                $this->currency = Yii::$app->geo->currencyTitle;
                $this->rate = ExchangeRate::find()->select('rate')->where(['slug' => 'kgs'])->scalar();
                $this->price_source = array_sum(ArrayHelper::getColumn($items, 'price'));
                $this->price = $price;
                $this->price_with_sale = $priceWithSale;
                $this->status = self::STATUS_WAIT_MODERATOR;
                if ($modelTour->tourCore->is_flight == TourCore::IS_FLIGHT) {
                    $this->status = self::STATUS_WAIT_PAID;
                }

                if (Yii::$app->user->isGuest) {
                    $this->generateEmailVerificationToken();
                    $this->generateViewToken();

                    $modelSignupUserForm = new SignupUserForm();
                    $password = $modelSignupUserForm->randomPassword();
                    $modelSignupUserForm->email = $modelOrderCustomer->email;
                    $modelSignupUserForm->password = $password;
                    $modelSignupUserForm->password_repeat = $password;
                    $modelSignupUserForm->full_name = $modelOrderCustomer->full_name;
                    $fullNameInParts = explode(' ', $modelOrderCustomer->full_name);
                    $modelSignupUserForm->last_name = $fullNameInParts[0];
                    $modelSignupUserForm->first_name = $fullNameInParts[1];
                    $modelSignupUserForm->middle_name = $fullNameInParts[2];
                    $modelSignupUserForm->phone = $modelOrderCustomer->phone;
                    $this->user_id = $modelSignupUserForm->signup(false, false);
                }

                $success = $this->save(false);

                if ($success) {
                    $modelAdditionalService = new AdditionalService();
                    $modelAdditionalService->createOrder($this->id, 'tour');
                }

                foreach ($items as $item) {
                    (new OrderPackage([
                        'order_id' => $this->id,
                        'package_id' => $item->tourModel->tourCore->package_id,
                        'number_of_adults' => $item->number_of_adults,
                        'number_of_children' => $item->number_of_children,
                        'number_of_baby' => $item->number_of_baby,
                        'types_room' => $item->types_room,
                    ]))->save();

                    $this->link('orderItems', new OrderItem($item->dataForOrder));
                }

                if ($success && Yii::$app->user->isGuest) {
                    $modelVoucherLogo = VoucherLogo::findOne(1);

                    $this->sendEmail(
                        'Бронирование на сайте ' . Yii::$app->name,
                        $this->email,
                        'emailVerify-4-order-html',
                        [
                            'verification_token' => $this->verification_token,
                            'token' => $this->token,
                            'logo' => $modelVoucherLogo
                        ]
                    );

                    $modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                        ->setEmailAttribute($this)
                        ->setHtmlTemplate('emailTourOrderGuest-html')
                        ->sendEmail($this->user);
                } elseif ($success && !Yii::$app->user->isGuest) {
                    try {
                        $modelVoucherLogo = VoucherLogo::findOne(1);
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'user-new-order-html'],
                                ['modelOrder' => $this, 'user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo(Yii::$app->user->identity->email)
                            ->setSubject('Заказ на тур')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }

                    $user = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                        ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                        ->andFilterWhere(['{{%user}}.send_mail_tour' => '1'])
                        ->all();

                    foreach ($user as $item) {
                        try {
                            $modelVoucherLogo = VoucherLogo::findOne(1);

                            $resultSentMessage = Yii::$app
                                ->mailer
                                ->compose(
                                    ['html' => 'emailManagerTourOrder-html'],
                                    ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                                )
                                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                                ->setTo($item->email)
                                ->setSubject('Новый заказ тура')
                                ->send();

                            if (!$resultSentMessage) {
                                Yii::error('Failed to send email');
                            }
                        } catch (\Exception $e) {
                            Yii::error('Error sending email');
                        }
                    }
                }

                if (!$success) {
                    $transaction->rollBack();
                    return false;
                }

                $transaction->commit();
                if (!Yii::$app->user->isGuest) {
                    Yii::$app->basket->deleteBasketTourist(true);
                }
                Yii::$app->basket->flushAll();
                return true;

            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        }
        return false;
    }

    /**
     * This method change status to confirmed and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function confirm()
    {
        if ($this->status == Order::STATUS_WAIT_MODERATOR) {
            $this->status = Order::STATUS_WAIT_PAID;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }

            $this->minusTicket();
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_WAIT_MODERATOR] . '" может быть подтверждена.');
        }
    }

    /**
     * This method change status to confirmed and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function confirmEmail()
    {
        if ($this->status == Order::STATUS_WAIT_CONFIRM_EMAIL) {
            $this->status = Order::STATUS_WAIT_MODERATOR;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_WAIT_CONFIRM_EMAIL] . '" может быть подтверждена.');
        }
    }

    /**
     * This method change status to cancel and save the model
     * @return string
     * @throws Exception
     * @throws ForbiddenHttpException
     */
    public function cancel()
    {
        if (
            in_array($this->status, [
                Order::STATUS_WAIT_MODERATOR,
                Order::STATUS_WAIT_PAID,
                Order::STATUS_WAIT_CONFIRM_EMAIL,
                Order::STATUS_CONFIRMED,
            ])
        ) {
            $email = $this->user->email;
            $this->status = $this::STATUS_CANCEL;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }

            return $email;

        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_WAIT_MODERATOR] . '" может быть удалена.');
        }
    }

    /**
     * This method change status to done and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function done()
    {
        if ($this->status == Order::STATUS_PAID) {
            $this->status = Order::STATUS_DONE;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_PAID] . '" может быть завершена.');
        }
    }

    public function paid()
    {
        if ($this->status == Order::STATUS_CONFIRMED) {
            $this->status = Order::STATUS_PAID;
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if (
                    $this->user
                    && ($this->user->isAgent() || $this->user->isSubAgent())
                ) {
                    $sum = ($this->price_source / 100 * $this->agent_percentage);

                    $numberOfRowsAffected = Yii::$app->db
                        ->createCommand('UPDATE `agent_general_information` SET `balance`= `balance` + :enrollment WHERE `user_id` = :id', [
                            ':enrollment' => $sum,
                            ':id' => $this->user_id
                        ])
                        ->execute();

                    $log = new AgentBalanceLog([
                        'user_id' => $this->user_id,
                        'type' => AgentBalanceLog::TYPE_ENROLLMENT,
                        'change' => $sum,
                        'comment' => 'Зачисление с заказа №' . $this->id,
                    ]);

                    if ($numberOfRowsAffected != 1 || !$log->save(false)) {
                        $this->saveStatusError();
                    }

                }
                if (!$this->save(false)) {
                    $this->saveStatusError();
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_CONFIRMED] . '" может быть оплачена.');
        }
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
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

    public function getOrderPackage()
    {
        return $this->hasMany(OrderPackage::class, ['order_id' => 'id']);
    }

    public function getOrderCustomer()
    {
        return $this->hasMany(OrderCustomer::class, ['order_id' => 'id']);
    }

    public function getOrderNote()
    {
        return $this->hasMany(OrderNote::class, ['order_id' => 'id']);
    }

    /**
     * Получаем цену за заказ
     *
     * @return float|string
     */
    public function getPrice()
    {
        $modelTourPriceHelper = new TourPriceHelper(current($this->orderItems)->model->modelTour, [
            'countAdults' => current($this->orderItems)->model->prepareDataForOrder['number_of_adults'],
            'countChildren' => current($this->orderItems)->model->prepareDataForOrder['number_of_children'],
            'countBaby' => current($this->orderItems)->model->prepareDataForOrder['number_of_baby'],
            'idRoomTypePlacement' => current($this->orderPackage)->types_room,
            'visaId' => current($this->orderItems)->model->tour_visa_id ?? 1,
            'foodId' => current($this->orderItems)->model->tour_food_id ?? 1,
        ]);

        if (!empty($this->user) && ($this->user->isAgent() || $this->user->isSubAgent())) {
            $price = $modelTourPriceHelper->calculatePriceForAgent()->getPrice();
        } else {
            $price = $modelTourPriceHelper->calculateSalePrice()->getPrice();
        }

        return $price + $this->priceAdditionalService;
    }

    public function getPricePackage()
    {
        return $this->getPrice();
    }

    public function getPricePackageUsd()
    {
        return $this->getPrice();
    }

    public function getSaleAmount()
    {
        $price = 0;
        foreach ($this->orderPackage as $orderPackage) {
            $tour = Tour::findOne(current($this->orderItems)->model->tours['id']);
            $package = $orderPackage->package;
            if (!empty($tour)) {
                $package->setTour($tour);
                $package->loadPackageOrder($orderPackage);
            }
            $price += $package->originPrice;
        }

        return $price - $this->pricePackage;
    }

    /**
     * @return int
     */
    public function getCountUser()
    {
        $countUser = (int) array_sum(ArrayHelper::getColumn($this->orderPackage, 'number_of_adults'));
        $countUser += (int) array_sum(ArrayHelper::getColumn($this->orderPackage, 'number_of_children'));
        $countUser += (int) array_sum(ArrayHelper::getColumn($this->orderPackage, 'number_of_baby'));

        return $countUser;
    }

    public function getOrderFiles()
    {
        return $this->hasMany(OrderFile::class, ['order_id' => 'id']);
    }

    public function getUserDocsFiles()
    {
        return $this->hasMany(UserDocs::class, ['order_id' => 'id'])->where(['order_type' => 'tour']);
    }

    private function minusTicket()
    {
        $tourId = current($this->orderItems)->model->tours['id'];
        $modelTour = Tour::findOne(['id' => $tourId]);
        $modelTour->number_of_seats = $modelTour->number_of_seats - current($this->orderPackage)->number_of_adults - current($this->orderPackage)->number_of_children;
        $modelTour->save(false);
    }

    public function getOrderPrice()
    {
        return $this->getPrice();
    }

    public function getPriceAdditionalService()
    {
        $modelAdditionalService = new AdditionalService();
        return $modelAdditionalService->getOrderPrice('tour', $this->id);
    }

    public function getPriceFormat()
    {
        return CurrencyHelper::getPriceFormat($this->status, $this->id, $this->pricePackage);
    }

    public function getOrderAdditionalStandardServices()
    {
        return $this->hasMany(OrdersAddServiceStandard::class, ['order_id' => 'id'])->where(['order_type' => 'tour']);
    }

    public function getOrderAdditionalTrainServices()
    {
        return $this->hasMany(OrdersAddServiceTrain::class, ['order_id' => 'id'])->where(['order_type' => 'tour']);
    }

    public function getOrderAdditionalTransferServices()
    {
        return $this->hasMany(OrdersAddServiceTransfer::class, ['order_id' => 'id'])->where(['order_type' => 'tour']);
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
                self::$countStatusIsChanged = self::find()
                    ->leftJoin('order_item', 'order_item.order_id = order.id')
                    ->leftJoin('tour', 'tour.id = JSON_UNQUOTE(JSON_EXTRACT(order_item.data, "$.id"))')
                    ->leftJoin('tour_core', 'tour_core.id = tour.tour_core_id')
                    ->leftJoin('package', 'package.id = tour_core.package_id')
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status_is_changed' => 1,
                    ])
                    ->andWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')])
                    ->andWhere(['is', 'package.is_deleted', new \yii\db\Expression('null')])
                    ->count();
            }

            return self::$countStatusIsChanged;
        }

        return false;
    }

    /**
     * @param $email
     * @return self|null
     */
    public static function findByEmail($email): ?self
    {
        return static::findOne(['email' => $email, 'status' => [self::STATUS_PAID, self::STATUS_DONE]]);
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::class, ['id' => 'tour_core_id']);
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function paidFromPartnerWidget()
    {
        $modelPaUserTransaction = new PaUserTransactionSearch();

        if (
            $modelPaUserTransaction->getEarned([], false, Yii::$app->user->id) <= $this->orderPrice
        ) {
            Yii::$app->session->setFlash('error', 'Недостаточно средств.');

            return false;
        }

        $this->status = Order::STATUS_PAID;
        if (!$this->save(false)) {
            $this->saveStatusError();
        }

        $modelPartnerPaymentSettings = PartnerPaymentSettings::findOne([
            'type' => PartnerPaymentSettings::TYPE_WIDGET,
            'slug' => PartnerPaymentSettings::SLUG_PAYMENT_WIDGET,
        ]);

        $modelPaUserTransactionBonus = new PaUserTransaction([
            'partner_id' => Yii::$app->user->identity->id,
            'type' => PaUserTransaction::TYPE_COMMISSION_PARTNER_WIDGET,
            'status' => PaUserTransaction::STATUS_PAID,
            'amount' => 0,
            'commission' => $modelPartnerPaymentSettings->value,
            'order_id' => $this->id,
        ]);

        $modelPaUserTransactionOrder = new PaUserTransaction([
            'partner_id' => Yii::$app->user->identity->id,
            'type' => PaUserTransaction::TYPE_ORDER,
            'status' => PaUserTransaction::STATUS_PAID,
            'amount' => $this->price,
            'order_id' => $this->id,
        ]);

        return $modelPaUserTransactionBonus->save() && $modelPaUserTransactionOrder->save();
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

    public static function getOrdersCount()
    {
        $tourCount = (new Query())->from('order')->count();
        $excursionCount = (new Query())->from('excursion_requests')->count();
        $transfersCount = (new Query())->from('transfer_order')->count();
        $visaCount = (new Query())->from('visa_order')->count();
        $hotelOrdersCount = (new Query())->from('hotel_order')->count();

        return [
            'tourCount' => $tourCount,
            'excursionCount' => $excursionCount,
            'transfersCount' => $transfersCount,
            'visaCount' => $visaCount,
            'hotelCount' => $hotelOrdersCount,
        ];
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

    public function getOrderInvoiceLastForPaid()
    {
        $number = $this->orderInvoiceLastForPay->number ?? 1;

        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_PAID,
            'number' => $number,
        ]);
    }

    public function getOrderInvoiceAllForPay()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_FOR_PAY,
            ])
            ->all();
    }

    public function getOrderInvoiceAllForPaid()
    {
        return OrderInvoices::find()
            ->where([
                'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
                'object_id' => $this->id,
                'type' => OrderInvoices::TYPE_PAID,
            ])
            ->all();
    }

    public function getOrderInvoiceForPay()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
            'number' => 1,
        ]);
    }

    public function getOrderInvoiceForPay2()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_FOR_PAY,
            'number' => 2,
        ]);
    }

    public function getOrderInvoicePaid()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_PAID,
            'number' => 1,
        ]);
    }

    public function getOrderInvoicePaid2()
    {
        return OrderInvoices::getOrderInvoice([
            'typeOrder' => OrderInvoices::TYPE_ORDER_TOUR,
            'objectId' => $this->id,
            'type' => OrderInvoices::TYPE_PAID,
            'number' => 2,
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
            ->where(['type' => OrderComment::TYPE_TOUR])
            ->inverseOf('orderTour');
    }

    /**
     * @return ActiveQuery
     */
    public function getOrderAgentReport()
    {
        return $this->hasOne(OrderAgentReport::class, ['order_id' => 'id']);
    }

    public function getTouristStats(): int
    {
        $filtered = array_filter($this->orderTourist, function ($tourist) {
            return $tourist->person_category !== 'INF';
        });

        return count($filtered);
    }

    /**
     * @return void
     * @throws CrossReferenceException
     * @throws InvalidConfigException
     * @throws MpdfException
     * @throws PdfParserException
     * @throws PdfTypeException
     */
    public function createOrderInvoice()
    {
        $totalAmount = $this->getPrice();

        $totalAmountKgs = CurrencyHelper::convertCurrency($totalAmount, 'usd', 'kgs');
        $amountKgs = $totalAmountKgs * ($this->prepayment_percentage / 100);
        $amount = $totalAmount * ($this->prepayment_percentage / 100);

        $invoice = new OrderInvoices([
            'object_id' => $this->id,
            'type_order' => OrderInvoices::TYPE_ORDER_TOUR,
            'type' => OrderInvoices::TYPE_FOR_PAY,
            'number' => 1,
            'total_amount' => $totalAmountKgs,
            'amount' => $amountKgs,
            'total_amount_usd' => $totalAmount,
            'amount_usd' => $amount,
        ]);

        $invoice->save();

        $pdf = new PdfInvoiceService();
        $filePath = $pdf->generate($invoice, $amountKgs);
        $invoice->file = $filePath;
        $invoice->save();
    }

    public function getPriceUzs()
    {
        return CurrencyHelper::convertCurrency($this->price, 'usd', 'uzs');
    }

    public function getPriceWithSaleUzs()
    {
        return CurrencyHelper::convertCurrency($this->price_with_sale, 'usd', 'uzs');
    }
}
