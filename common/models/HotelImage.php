<?php

namespace common\models;

use yii\web\UploadedFile;

/**
 * This is the model class for table "hotel_image".
 *
 * @property int $id
 * @property int $hotel_id
 * @property string $link
 */
class HotelImage extends \yii\db\ActiveRecord
{
    const SCENARIO_UPLOAD_FILE = 'upload';
    const SCENARIO_CREATE = 'create';

    /**
     * @var UploadedFile[]
     */
    public $imageFiles;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_image';
    }

    public function scenarios()
    {
        return [
            self::SCENARIO_UPLOAD_FILE => ['imageFiles'],
            self::SCENARIO_CREATE => ['hotel_id', 'link'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
         //   [['hotel_id', 'link'], 'required', 'message' => 'Значение не может быть пустым'],
            [['hotel_id'], 'integer'],
            [['link'], 'string', 'max' => 255],
            [['imageFiles'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg', 'maxFiles' => 300],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'hotel_id' => 'Отель',
            'imageFiles' => 'Фото',
        ];
    }

    public function upload($id)
    {

        $this->scenario = self::SCENARIO_UPLOAD_FILE;
        if ($this->validate() && !empty($id)) {
            $path = '../../frontend/web/uploads/hotels/' . $id . '/gallery';
            if (is_dir($path)) {
                $this->rrmdir($path);
            }
            self::deleteAll(['hotel_id' => $id]);
            if (!file_exists($path)) {
                if(!file_exists('../../frontend/web/uploads/hotels/' . $id)) {
                    mkdir('../../frontend/web/uploads/hotels/' . $id);
                }

                mkdir($path);
            }

            foreach ($this->imageFiles as &$file) {
                $fileName = $file->baseName . '__' . md5($file->baseName) . '__' . time() . '.' . $file->extension;
                $file->saveAs($path . '/' . $fileName);

                $model = new self(['hotel_id' => $id, 'link' => $fileName, 'scenario' => self::SCENARIO_CREATE]);

                $model->save();

            }

            return true;
        }
        return false;
    }

    private function rrmdir($src) {
        $dir = opendir($src);
        while(false !== ( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                $full = $src . '/' . $file;
                if ( is_dir($full) ) {
                    $this->rrmdir($full);
                }
                else {
                    unlink($full);
                }
            }
        }
        closedir($dir);
        rmdir($src);
    }
}
