<?php
namespace common\models\guide;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\db\ActiveRecord;
use Yii;

/**
 * Class GuideItem
 *
 * @property int $id
 * @property int $guide_id
 * @property string $title
 *
 * @property Guide $guide
 */
class GuideItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'guides_items';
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
            [['guide_id', 'title'], 'required'],
            [['guide_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function getGuide()
    {
        return $this->hasOne(Guide::class, ['id' => 'guide_id']);
    }
}