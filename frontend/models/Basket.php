<?php

namespace frontend\models;

use Yii;
use yii\helpers\Json;
use yii\db\ActiveQuery;
use common\models\User;
use yii\db\ActiveRecord;
use common\models\BasketItem;

/**
 * This is the model class for table "{{%basket}}".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|BasketItem $class
 * @property string $data_source
 * @property-read BasketItem $data
 *
 * @property User $user
 */
class Basket extends ActiveRecord
{
    private $_data;
    public $localId = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%basket}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['data_source', 'class'], 'required'],
            [['data_source', 'class'], 'string'],
            [['localId'], 'integer'],
            ['user_id', 'default', 'value' => Yii::$app->user->id],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'data_source' => 'Data',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id'])->inverseOf('baskets');
    }

    /**
     * @return BasketItem
     */
    public function getData()
    {
        if (!$this->_data) {
            $this->_data = $this->class::loadFromBasket(Json::decode($this->data_source), ($this->id ? $this->id : $this->localId));
        }
        return $this->_data;
    }
}
