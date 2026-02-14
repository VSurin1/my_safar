<?php

namespace common\models\hotel;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * @property string $title
 */
class Param extends \yii\db\ActiveRecord
{

    const HOTEL_PARAM = 1;
    const ROOM_PARAM = 2;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'params';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['icon', 'title'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['icon', 'title', 'key'], 'string', 'max' => 255],
            [['param_category_id'], 'integer'],
            ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'icon' => 'иконка',
            'title' => 'Название',
            'param_category_id' => 'Категория',
        ];
    }


    public function getParamCategory()
    {
        return $this->hasOne(ParamCategory::className(), ['id' => 'param_id']);
    }

    public static function getArrayForDropdown($type = Param::HOTEL_PARAM)
    {
        $params = Param::find()
            ->where(['type' => $type])
            ->all();
        $array = [];
        foreach ($params as $param) {
            $array[$param->id] = $param->title;
        }
        return $array;
    }
}