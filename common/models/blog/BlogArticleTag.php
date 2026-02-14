<?php

namespace common\models\blog;

/**
 * This is the model class for table "{{%blog_article_tag}}".
 *
 * @property int $article_id
 * @property int $tag_id
 *
 * @property BlogTag $tag
 */
class BlogArticleTag extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%blog_article_tag}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['article_id', 'tag_id'], 'required'],
            [['article_id', 'tag_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'article_id' => 'Article ID',
            'tag_id' => 'Tag ID',
        ];
    }

    public function getTag(): \yii\db\ActiveQuery
    {
        return $this->hasOne(BlogTag::class, ['id' => 'tag_id']);
    }

}
