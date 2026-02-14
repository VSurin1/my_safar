<?php

namespace common\models\blog;

use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use common\helpers\TextHelper;
use common\behaviors\translator\TranslateChatGtpBehavior;

/**
 * This is the model class for table "{{%blog_article_content}}".
 *
 * @property int $id
 * @property int $article_id
 * @property string $data
 * @property int $type
 * @property int|null $enabled
 *
 * @property BlogArticle $article
 */
class BlogArticleContent extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile|string|null
     */
    public $imageFile = null;

    private string $dirBlogImage;

    private string $linkBlogImage;

    const TYPE_IMAGE_1 = 1;
    const TYPE_TEXT_1 = 2;
    const TYPE_TEXT_2 = 3;
    const TYPE_TEXT_3 = 4;
    const TYPE_IMAGE_2 = 5;
    const TYPE_TEXT_4 = 6;
    const TYPE_TEXT_5 = 7;
    const TYPE_TEXT_6 = 8;
    const TYPE_TEXT_7 = 9;
    const TYPE_TEXT_8 = 10;
    const TYPE_TEXT_9 = 11;
    const TYPE_TEXT_10 = 12;
    const TYPE_IMAGE_3 = 13;
    const TYPE_TEXT_11 = 14;
    const TYPE_TEXT_12 = 15;
    const TYPE_TEXT_13 = 16;
    const TYPE_TEXT_14 = 17;
    const TYPE_TEXT_15 = 18;
    const TYPE_IMAGE_4 = 19;
    const TYPE_IMAGE_5 = 20;

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->dirBlogImage = Yii::getAlias('@frontend/web/uploads/blog/articles/');
        $this->linkBlogImage = Yii::$app->params['frontSite'] . '/uploads/blog/articles/';
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'blog_article_content';
    }

    /**
     * {@inheritdoc}
     */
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
            [['article_id', 'type'], 'required'],
            [['article_id', 'type', 'enabled'], 'integer'],
            [['data'], 'string'],
            [['article_id'], 'exist', 'skipOnError' => true, 'targetClass' => BlogArticle::className(), 'targetAttribute' => ['article_id' => 'id']],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'article_id' => 'Article ID',
            'data' => 'Data',
            'type' => 'Type',
            'enabled' => 'Включено',
        ];
    }

    /**
     * Gets query for [[Article]].
     *
     * @return \yii\db\ActiveQuery|\common\models\blog\query\BlogArticleQuery
     */
    public function getArticle()
    {
        return $this->hasOne(BlogArticle::className(), ['id' => 'article_id']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\blog\query\BlogArticleContentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\blog\query\BlogArticleContentQuery(get_called_class());
    }

    public function create(self $model, $articleId, $name, $upload = false): bool
    {
        $model->article_id = $articleId;
        $result = $model->load(Yii::$app->request->post(), $name) && $model->save();
        if ($upload) {
            $model->upload($name)->update();
        }

        return $result;
    }

    public function upload($name): BlogArticleContent
    {
        $this->imageFile = UploadedFile::getInstanceByName($name.'[imageFile]');

        if ($this->imageFile && $this->validate()) {
            FileHelper::createDirectory($this->dirBlogImage . $this->article_id);

            $this->data = TextHelper::generateSlug($this->imageFile->baseName) . '-' . time();
            $this->data = $this->data . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($this->dirBlogImage . $this->article_id . '/' . $this->data, false);
        }

        return $this;
    }

    public function getImageLink()
    {
        $pathImage = $this->dirBlogImage . $this->article_id . '/' . $this->data;
        $linkImage = $this->linkBlogImage . $this->article_id . '/' . $this->data;

        if ($this->data && is_file($pathImage)) {
            return $linkImage;
        }

        return false;
    }

}
