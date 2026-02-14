<?php

namespace common\models\excursion;

use common\models\Excursion;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use Yii;

/**
 * This is the model class for table "excursion_gallery".
 *
 * @property int $id
 * @property int $excursion_id
 * @property string $src
 *
 * @property Excursion $excursion
 */
class ExcursionGallery extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    private $pathFile = '../../frontend/web/uploads/excursion';

    private $linkFile = 'uploads/excursion';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'excursion_gallery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['excursion_id'], 'required'],
            [['excursion_id'], 'integer'],
            [['src'], 'string', 'max' => 255],
            [['excursion_id'], 'exist', 'skipOnError' => true, 'targetClass' => Excursion::className(), 'targetAttribute' => ['excursion_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'excursion_id' => 'Excursion ID',
            'src' => 'Src',
        ];
    }

    /**
     * Gets query for [[Excursion]].
     * @return \yii\db\ActiveQuery
     */
    public function getExcursion()
    {
        return $this->hasOne(Excursion::className(), ['id' => 'excursion_id']);
    }

    public function upload()
    {
        $folder = __DIR__ . '/../' . $this->pathFile . '/' . $this->excursion_id;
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
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->excursion_id . '/' . $this->src;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->excursion_id . '/' . $this->src;
    }

    public static function getExcursionGallery($excursion_id){

        $gallery = ExcursionGallery::find()
            ->where(['excursion_id' => $excursion_id])
            ->all();

        return $gallery;
    }
}