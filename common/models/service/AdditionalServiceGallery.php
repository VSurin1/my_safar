<?php

namespace common\models\service;

use common\models\service\AdditionalService;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "additional_service_gallery".
 *
 * @property int $id
 * @property int $additional_service_id
 * @property string $src
 *
 * @property AdditionalService $additionalService
 */
class AdditionalServiceGallery extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    private $pathFile = '../../frontend/web/uploads/additional_service';

    private $linkFile = 'uploads/additional_service';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'additional_service_gallery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['additional_service_id'], 'required'],
            [['additional_service_id'], 'integer'],
            [['src'], 'string', 'max' => 255],
            [['additional_service_id'], 'exist', 'skipOnError' => true, 'targetClass' => AdditionalService::className(), 'targetAttribute' => ['additional_service_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'additional_service_id' => 'Additional Service ID',
            'src' => 'Src',
        ];
    }

    /**
     * Gets query for [[AdditionalService]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdditionalService()
    {
        return $this->hasOne(AdditionalService::className(), ['id' => 'additional_service_id']);
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile . '/' . $this->additional_service_id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->src = $fileName;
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
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->additional_service_id . '/' . $this->src;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->additional_service_id . '/' . $this->src;
    }
}
