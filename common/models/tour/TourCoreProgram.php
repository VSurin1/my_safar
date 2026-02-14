<?php

namespace common\models\tour;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\TourCore;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "tour_core_program".
 *
 * @property int $id
 * @property int $tour_core_id
 * @property string $title
 * @property string $desc
 * @property string $img
 *
 * @property TourCore $tourCore
 */
class TourCoreProgram extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    private $pathFile = '../../frontend/web/uploads/tour_core';

    private $linkFile = 'uploads/tour_core';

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
    public static function tableName()
    {
        return 'tour_core_program';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_core_id', 'title', 'desc'], 'required', 'message' => 'Значение не может быть пустым'],
            [['tour_core_id'], 'integer'],
            [['desc'], 'string'],
            [['img'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 255],
            [['tour_core_id'], 'exist', 'skipOnError' => true, 'targetClass' => TourCore::className(), 'targetAttribute' => ['tour_core_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_core_id' => 'Tour Core ID',
            'title' => 'Title',
            'desc' => 'Desc',
            'img' => 'Img'
        ];
    }

    /**
     * Gets query for [[TourCore]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTourCore()
    {
        return $this->hasOne(TourCore::className(), ['id' => 'tour_core_id']);
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile . '/' . $this->tour_core_id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->img = $fileName;
    }

    public function deleteImage()
    {
        $path = __DIR__ . '/../' . $this->getImgPath();
        if (file_exists($path)) {
            FileHelper::unlink($path);
        }
    }

    public function getImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->tour_core_id . '/' . $this->img;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->tour_core_id . '/' . $this->img;
    }
}
