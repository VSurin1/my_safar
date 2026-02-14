<?php

namespace common\models\blog;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\helpers\TextHelper;
use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "{{%blog_settings}}".
 *
 * @property int $id
 * @property string $title_page
 * @property string $desc
 * @property string $author
 * @property string $img
 */
class BlogSettings extends \yii\db\ActiveRecord
{
    const TYPE_MAIN = 1;

    /**
     * @var UploadedFile|string|null
     */
    public $imageFile = null;

    private string $dirSettings;

    private string $linkSettings;

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->dirSettings = Yii::getAlias('@frontend/web/uploads/blog/settings/');
        $this->linkSettings = Yii::$app->params['frontSite'] . '/uploads/blog/settings/';
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'blog_settings';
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
            [['title_page', 'author', 'type'], 'required'],
            [['title_page', 'author', 'img'], 'string', 'max' => 255],
            [['desc'], 'string'],
            [['type'], 'integer'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'title_page' => 'Заголовок',
            'desc' => 'Описание',
            'author' => 'Автор',
            'imageFile' => 'Фото автора',
        ];
    }

    public function upload(): BlogSettings
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');

        if ($this->imageFile && $this->validate()) {
            FileHelper::createDirectory($this->dirSettings);

            $this->img = TextHelper::generateSlug($this->imageFile->baseName) . '-' . time();
            $this->img = $this->img . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs($this->dirSettings . $this->img, false);
        }

        return $this;
    }

    public function getAvatar()
    {
        if ($this->img && is_file($this->dirSettings . $this->img)) {
            return $this->linkSettings . $this->img;
        }

        return false;
    }
}
