<?php

namespace common\models\hotel;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Hotel;
use Yii;

/**
 * This is the model class for table "{{%hotel_restaurant}}".
 *
 * @property int $id
 * @property int $hotel_id
 * @property string $title
 * @property string $desc
 * @property string $image
 *
 */
class HotelRestaurant extends \yii\db\ActiveRecord
{

    public $restImage;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'hotel_restaurant';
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
        //    [['hotel_id', 'title', 'description'], 'required'],
            [['hotel_id'], 'integer'],
            [['description'], 'string'],
            [['title', 'image'], 'string', 'max' => 255],
            [['hotel_id'], 'exist', 'skipOnError' => true, 'targetClass' => Hotel::class, 'targetAttribute' => ['hotel_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'title' => 'Название',
            'description' => 'Описание',
            'image' => 'Изображение',
        ];
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHotel()
    {
        return $this->hasOne(Hotel::class, ['id' => 'hotel_id']);
    }

    public function getImage()
    {
        return $this->image ? Yii::$app->params['frontSite'] . '/uploads/hotels/' . $this->hotel_id . '/' . $this->image : null;
    }


    public function upload($id)
    {
        if ($this->validate() && !empty($id)) {
            $path = '../../frontend/web/uploads/hotels/' . $id;
//            if (is_dir($path)) {
//                $this->rrmdir($path);
//            }
//            self::deleteAll(['hotel_id' => $id]);
            if (!file_exists($path)) {
                mkdir($path);
            }

            foreach ($this->restImage as &$file) {
                $fileName = $file->baseName . '__' . md5($file->baseName) . '__' . time() . '.' . $file->extension;
                $file->saveAs($path . '/' . $fileName);

               // $model = new self(['hotel_id' => $id, 'image' => $fileName]);

                $this->image = $fileName;
                $this->save();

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