<?php

namespace common\models;

use common\helpers\CurrencyHelper;
use Yii;
use yii\base\Exception;
use yii\db\ActiveRecord;
use yii\web\ForbiddenHttpException;

/**
 * @property Excursion $excursion
 * @property User $user
 */
class ExcursionRequest extends ActiveRecord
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
        return '{{%excursion_requests}}';
    }

    public function rules()
    {
        return [
            [
                [
                    'excursion_id',
                    'date',
                    'users',
                    'email',
                    'phone',
                    'user_id'
                ],
                'required',
                'message' => 'Значение не может быть пустым'
            ],
            [['users', 'name', 'email', 'phone'], 'string', 'max' => 255],
            [['excursion_id', 'status'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'excursion_id' => 'Экскурсия',
            'date' => 'Дата',
            'users' => 'Учасники',
            'name' => 'Имя',
            'email' => 'Почта',
            'phone' => 'Телефон',
            'status' => 'Статус'
        ];
    }

    public function getExcursion()
    {
        return $this->hasOne(Excursion::class, ['id' => 'excursion_id']);
    }

    public function getStatuses()
    {
        $result = [
            self::STATUS_CANCEL => 'Отменена',
            self::STATUS_WAIT_CONFIRM_EMAIL => 'Ждет подтверждения email',
            self::STATUS_WAIT_MODERATOR => 'В работе',
            self::STATUS_CONFIRMED => 'Подтверждена',
            self::STATUS_PAID => 'Оплачен',
            self::STATUS_DONE => 'Выполнен',
            self::STATUS_WAIT_PAID => 'Ожидает оплату',
        ];

        return !empty($result[$this->status]) ? $result[$this->status] : '';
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

    public function paid($type = UserTransaction::TYPE_PAID)
    {
        if ($this->status == self::STATUS_WAIT_PAID) {
            $this->status = self::STATUS_PAID;
            if ($this->save(false)) {
                $modelUserTransaction = new UserTransaction([
                    'user_id' => Yii::$app->user->identity->id,
                    'type' => $type,
                    'amount' => $this->fullPrice,
                ]);

                $modelUserTransaction->save();

                $currency = CurrencyHelper::getSessionCurrency();
                $modelExchangeRate = ExchangeRate::findOne(['slug' => $currency]);

                $modelUserTransactionCurrency = new UserTransactionCurrency([
                    'transaction_id' => $modelUserTransaction->id,
                    'amount' => $this->fullPrice * $modelExchangeRate->rate,
                    'rate' => $modelExchangeRate->rate,
                    'currency' => $currency
                ]);
                $modelUserTransactionCurrency->save();
            } else {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_CONFIRMED] . '" может быть оплачена.');
        }
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getPrice()
    {
        return $this->excursion->price;
    }

    public function getFullPrice(): float
    {
        return $this->excursion->getPriceByDate($this->date);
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
                    ->joinWith('excursion')
                    ->where([
                        'user_id' => Yii::$app->user->id,
                        'status' => [
                            self::STATUS_WAIT_MODERATOR, self::STATUS_CONFIRMED, self::STATUS_WAIT_PAID,
                        ]
                    ])
                    ->andWhere(['is', 'excursion.is_deleted', new \yii\db\Expression('null')])
                    ->count();
            }

            return self::$countOrderIsWorking;
        }

        return false;
    }

}