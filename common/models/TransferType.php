<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "{{%transfer_type}}".
 *
 * @property int $id
 * @property string $title
 * @property float $price
 * @property int $place_count
 * @property int|null $partner_id
 * @property string|null $img
 * @property integer|null $is_deleted
 *
 * @property Transfer[] $transfers
 */
class TransferType extends ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    private $pathFile = '../../frontend/web/uploads/transfer-type';

    private $linkFile = 'uploads/transfer-type';


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_type';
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
            [
                ['title', 'place_count', 'price', 'type', 'desc', 'flight_code', 'pick_up', 'desc_second'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['place_count'], 'integer', 'min' => 0, 'max' => 255],
            [['title', 'type', 'desc', 'flight_code', 'pick_up', 'desc_second'], 'string', 'max' => 255],
            [['title'], 'unique'],
            [['price'], 'number'],
            [['partner_id', 'is_deleted'], 'integer'],
            [['img'], 'file'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'place_count' => 'Кол-во мест',
            'price' => 'Цена',
            'type' => 'Тип',
            'desc' => 'Описание',
            'flight_code' => 'Номер рейса',
            'pick_up' => 'Время трансфера',
            'desc_second' => 'Дополнительное описание',
            'partner_id' => 'Партнер',
            'img' => 'Картинка трансфера'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransfers()
    {
        return $this->hasMany(Transfer::class, ['transfer_type_id' => 'id'])->inverseOf('transferType');
    }

    public function upload()
    {
        $folder = __DIR__ . '/' . $this->pathFile . '/' . $this->id;
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }

        $fileName = md5($this->imageFile->baseName) . '__' . time() . '.' . $this->imageFile->extension;
        $this->imageFile->saveAs($folder . '/' . $fileName);
        $this->img = $fileName;
    }

    public function getImgLink()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->linkFile . '/' . $this->id . '/' . $this->img;
    }

    public function getImgPath()
    {
        return $this->pathFile . '/' . $this->id . '/' . $this->img;
    }

    /**
     * @return array
     */
    public static function getArrayForDropdown($withDeleted = true)
    {
        $types = self::find()
            ->select(['title', 'id', 'place_count'])
            ->indexBy('id')
            ->asArray();

        if ($withDeleted === false) {
            $types->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        $types = array_map(function ($type) {
            return $type['title'] . ' (' . Yii::$app->i18n->format('{n, plural, =0{# мест} =1{# место} one{# место} few{# места} many{# мест} other{# мест}}', ['n' => $type['place_count']], 'ru_RU') . ')';
        }, $types->all());

        return $types;
    }

    /**
     * @param bool $withDeleted Default get all items
     * @return string[]
     */
    public static function getArrayForDropdownForPartner($withDeleted = true)
    {
        $request = self::find()
            ->select(['title', 'id', 'place_count'])
            ->where(['partner_id' => Yii::$app->user->id])
            ->indexBy('id')
            ->asArray();

        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        $types = $request->all();

        $types = array_map(function ($type) {
            return $type['title'] . ' (' . Yii::$app->i18n->format('{n, plural, =0{# мест} =1{# место} one{# место} few{# места} many{# мест} other{# мест}}', ['n' => $type['place_count']], 'ru_RU') . ')';
        }, $types);
        return $types;
    }
}
