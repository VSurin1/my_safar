<?php

namespace common\models\blog;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\blog\query\BlogTagQuery;
use Yii;
use yii\helpers\ArrayHelper;
use common\helpers\TextHelper;

/**
 * This is the model class for table "{{%blog_tag}}".
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 */
class BlogTag extends \yii\db\ActiveRecord
{
    const SCENARIO_CREATE = 'create';

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_CREATE] = ['title'];

        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'blog_tag';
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
            [['title', 'slug'], 'required'],
            [['title'], 'required', 'on' => self::SCENARIO_CREATE],
            [['title', 'slug'], 'string', 'max' => 255],
            [['slug'], 'unique'],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord || empty($this->slug)) {
                $this->slug = TextHelper::generateSlug($this->title);
            }
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'title' => 'Название',
            'slug' => 'URL',
        ];
    }

    /**
     * {@inheritdoc}
     * @return BlogTagQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new BlogTagQuery(get_called_class());
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown(): array
    {
        $query = self::find()
            ->select(['title', 'id'])
            ->indexBy('id')
            ->asArray();

        return ArrayHelper::getColumn($query->all(), 'title');
    }

    public function getLinkTag()
    {
        return Yii::$app->params['frontSite'] . '/blog/?tag=' . $this->slug;
    }

}
