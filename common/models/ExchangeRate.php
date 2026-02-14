<?php

namespace common\models;

use Exception;
use Yii;
use yii\db\ActiveRecord;
use yii\db\Transaction;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "{{%exchange_rate}}".
 *
 * @property int $id
 * @property string $title
 * @property float $rate
 * @property int $default_currency
 *
 * @property ExchangeRateDynamic[] $exchangeRateDynamics
 * @property Country[] $countries
 */
class ExchangeRate extends ActiveRecord
{
    const RATE_USD = 1;

    /**
     * @var Transaction|null
     * @access private
     */
    private $_transaction = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%exchange_rate}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'rate'], 'required', 'message' => 'Значение не может быть пустым'],
            [['rate'], 'number', 'min' => 0],
            [['title'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 50],
            [['title'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'rate' => 'количество за один USD',
        ];
    }

    public function beforeSave($insert)
    {
        if (!$insert && $this->oldAttributes['default_currency'] == 1) {
            Yii::$app->session->setFlash('error', ['title' => 'Ошибка', 'body' => 'Невозможно изменить основную валюту.']);
            return false;
        }
        $beforeSave = parent::beforeSave($insert);
        if ($beforeSave) {
            $db = $this->getDB();
            $this->_transaction = $db->beginTransaction();
        }

        return $beforeSave;
    }

    /**
     * @inheritDoc
     * @throws \yii\db\Exception
     */
    public function afterSave($insert, $changedAttributes)
    {

        try {
            ExchangeRateDynamic::log($this, $changedAttributes, $insert);
        } catch (Exception $e) {
            $this->_transaction->rollBack();
            throw $e;
        }


        if ($this->_transaction && $this->_transaction->isActive) {
            $this->_transaction->commit();
        }
        parent::afterSave($insert, $changedAttributes);
    }

    public function beforeDelete()
    {
        if ($this->default_currency == 1) {
            Yii::$app->session->setFlash('error', ['title' => 'Ошибка', 'body' => 'Невозможно удалить основную валюту.']);
            return false;
        }
        return parent::beforeDelete();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExchangeRateDynamics()
    {
        return $this->hasMany(ExchangeRateDynamic::class, ['exchange_rate_title' => 'title'])->inverseOf('exchangeRate');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountries()
    {
        return $this->hasMany(Country::class, ['exchange_rate_id' => 'id'])->inverseOf('exchangeRate');
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }
}
