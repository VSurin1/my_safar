<?php
namespace common\models\hotel\room;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * @property string $title
 */
class Bed extends ActiveRecord
{
    public static function tableName()
    {
        return 'beds';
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

    public function rules()
    {
        return [
            [['title', 'capacity'], 'required'],
            [['title', 'icon'], 'string', 'max' => 255],
            [['capacity'], 'integer']
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'capacity' => 'Вместимость',
            'icon' => 'Иконка (Название класа)'
        ];
    }

    public static function getArrayForDropdown()
    {
        return ArrayHelper::getColumn(self::find()->select(['title', 'id'])->indexBy('id')->asArray()->all(), 'title');
    }

}