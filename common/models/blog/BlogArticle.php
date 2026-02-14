<?php

namespace common\models\blog;

use common\helpers\TextHelper;
use Yii;
use yii\behaviors\TimestampBehavior;
use common\behaviors\translator\TranslateChatGtpBehavior;

/**
 * This is the model class for table "blog_article".
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property int $created_at
 * @property int $updated_at
 *
 * @property BlogArticleContent[] $blogArticleContents
 * @property BlogArticleCategory[] $articleCategory
 * @property BlogArticleTag[] $articleTag
 * @property string $dateArticle
 * @property string $linkArticle
 */
class BlogArticle extends \yii\db\ActiveRecord
{
    const SCENARIO_CREATE = 'create';

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_CREATE] = ['title'];

        return $scenarios;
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
    public static function tableName()
    {
        return 'blog_article';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'slug'], 'required'],
            [['title'], 'required', 'on' => self::SCENARIO_CREATE],
            [['created_at', 'updated_at'], 'integer'],
            [['title', 'slug'], 'string', 'min' => 2, 'max' => 255],
            ['slug', 'unique']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'title' => 'Заголовок',
        ];
    }

    /**
     * Gets query for [[BlogArticleContents]].
     *
     * @return \yii\db\ActiveQuery|\common\models\blog\query\BlogArticleContentQuery
     */
    public function getBlogArticleContents()
    {
        return $this->hasMany(BlogArticleContent::className(), ['article_id' => 'id'])->indexBy('type');
    }

    /**
     * Gets query for [[BlogArticleContent]].
     * @param $type
     */
    public function getBlogArticleContent($type)
    {
        $result = $this->hasOne(BlogArticleContent::className(), ['article_id' => 'id'])
            ->where(['type' => $type])->one();

        return !empty($result)
            ? $result
            : new BlogArticleContent(['article_id' => $this->id, 'type' => $type, 'data' => null]);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\blog\query\BlogArticleQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\blog\query\BlogArticleQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArticleCategory(): \yii\db\ActiveQuery
    {
        return $this->hasMany(BlogArticleCategory::class, ['article_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArticleTag(): \yii\db\ActiveQuery
    {
        return $this->hasMany(BlogArticleTag::class, ['article_id' => 'id']);
    }

    public function getDateArticle($format = 'F d, Y')
    {
        return date($format, $this->created_at);
    }

    public function getLinkArticle()
    {
        return Yii::$app->params['frontSite'] . '/blog/' . $this->slug . '/';
    }

    public function getImageMain()
    {
        return $this->blogArticleContents[BlogArticleContent::TYPE_IMAGE_1] ?? new BlogArticleContent();
    }

    public function getDescription()
    {
        return $this->blogArticleContents[BlogArticleContent::TYPE_TEXT_1] ?? new BlogArticleContent();
    }

}
