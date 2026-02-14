<?php

namespace common\models\site;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

/**
 * This is the model class for table "{{%site_template}}".
 *
 * @property int $id
 * @property string $name
 * @property string|null $img
 * @property string|null $site_link
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Site[] $sites
 */
class SiteTemplate extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'site_template';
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
            [['name', 'created_at', 'updated_at'], 'required'],
            [['created_at', 'updated_at'], 'integer'],
            [['name', 'img', 'site_link'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Название',
        ];
    }

    /**
     * Gets query for [[Sites]].
     *
     * @return \yii\db\ActiveQuery|\common\models\site\query\SiteQuery
     */
    public function getSites()
    {
        return $this->hasMany(Site::className(), ['template_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\site\query\SiteTemplateQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\site\query\SiteTemplateQuery(get_called_class());
    }
}
