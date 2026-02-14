<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\web\UploadedFile;
use Yii;

/**
 * This is the model class for table "contacts".
 *
 * @property int $id
 * @property string|null $link
 * @property int $type
 * @property string $value
 * @property string $typeAsText
 * @property string $img
 * @property int $active_icon
 *
 * @property string $imageLink
 * @property string $backendImageLink
 */
class Contacts extends \yii\db\ActiveRecord
{
    const TYPE_CONTACT_PHONE = 1;
    const TYPE_CONTACT_LINK = 2;
    const TYPE_CONTACT_TIME = 3;
    const TYPE_CONTACT_WHATSAPP = 4;
    const PATH_IMG = 'uploads/icons/popups/contacts';

    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'contacts';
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
            [['type', 'value'], 'required', 'message' => 'Значение не может быть пустым'],
            [['type', 'active_icon'], 'integer'],
            [['link', 'value', 'img'], 'string', 'max' => 255],
            [['imageFile'], 'file'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'link' => 'Ссылка',
            'type' => 'Тип',
            'value' => 'Контакт',
            'typeAsText' => 'Тип',
            'img' => 'Картинка',
            'imageFile' => 'Картинка',
            'active_icon' => 'Вывод иконки 24/7',
        ];
    }

    public static function getArrayTypesForDropdown(): array
    {
        return [
            self::TYPE_CONTACT_PHONE => 'Телефон',
            self::TYPE_CONTACT_LINK => 'Ссылка',
            self::TYPE_CONTACT_TIME => 'Время',
            self::TYPE_CONTACT_WHATSAPP => 'Whatsapp',
        ];
    }

    public function getTypeAsText(): string
    {
        return self::getArrayTypesForDropdown()[$this->type];
    }

    public function upload()
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
        if ($this->imageFile && $this->validate()) {
            $fileName = $this->imageFile->baseName . '__' . time() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs(Yii::getAlias('@frontend') . '/web/' . self::PATH_IMG . '/' . $fileName);
            $this->img = $fileName;
            $this->save();

            return true;
        }

        return $this->imageFile ? false : true;
    }

    public function getImageLink()
    {
        $url = '';
        if (isset(Yii::$app->params['passport_site_url'])) {
            $url = Yii::$app->params['passport_site_url'] . '/' . self::PATH_IMG . '/' . $this->img;
        }

        return $url;
    }

    public function getBackendImageLink()
    {
        $url = '';
        if (isset(Yii::$app->params['frontSite'])) {
            $url = Yii::$app->params['frontSite'] . '/' . self::PATH_IMG . '/' . $this->img;
        }

        return $url;
    }

    public static function getContact()
    {
        $contacts = Contacts::find()->all();

        return $contacts;
    }

}
