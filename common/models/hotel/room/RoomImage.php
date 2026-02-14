<?php

namespace common\models\hotel\room;

use common\models\HotelRoom;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class RoomImage extends ActiveRecord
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
        return 'room_image';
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
            [['room_id', 'link'], 'required', 'message' => 'Значение не может быть пустым'],
            [['room_id'], 'integer'],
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

    public function getRoom()
    {
        return $this->hasOne(HotelRoom::class, ['id' => 'room_id']);
    }

    public function getRoomModel()
    {
        return HotelRoom::find()
            ->where(['id' => $this->room_id])
            ->one();
    }

    public function upload($id, $hotelID)
    {
        $this->scenario = self::SCENARIO_UPLOAD_FILE;
        if ($this->validate() && !empty($id)) {
            $path = '../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/' . $id . '/gallery';

            if (is_dir($path)) {
                $this->rrmdir($path);
            }
            self::deleteAll(['room_id' => $id]);
            if (!file_exists($path)) {
                if(!file_exists('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/')) {
                mkdir('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/');
                }

                if(!file_exists('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/'. $id)) {
                    mkdir('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/' . $id );
                }

                if(!file_exists('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/'. $id . '/gallery')) {
                    mkdir('../../frontend/web/uploads/hotels/'. $hotelID .'/rooms/' . $id . '/gallery');
                }

               // mkdir($path);
            }

            foreach ($this->imageFiles as &$file) {
                $fileName = $file->baseName . '__' . md5($file->baseName) . '__' . time() . '.' . $file->extension;
                $file->saveAs($path . '/' . $fileName);

                $model = new self(['room_id' => $id, 'link' => $fileName, 'scenario' => self::SCENARIO_CREATE]);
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