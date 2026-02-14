<?php

namespace common\models\blog;

/**
 * This is the model class for table "{{%blog_article_category}}".
 *
 * @property int $article_id
 * @property int $category_id
 *
 * @property BlogCategory $category
 */
class BlogArticleCategory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%blog_article_category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['article_id', 'category_id'], 'required'],
            [['article_id', 'category_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'article_id' => 'Article ID',
            'category_id' => 'Category ID',
        ];
    }

    public function getCategory(): \yii\db\ActiveQuery
    {
        return $this->hasOne(BlogCategory::class, ['id' => 'category_id']);
    }
}
