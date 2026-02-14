<?php

namespace common\models\guide;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\Tour;
use common\models\TourCore;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * @property int $id
 * @property string $leader_group
 * @property string $leader_group_photo
 * @property int $leader_group_work_experience
 * @property string $leader_group_desc
 * @property int $status
 * @property int $verified
 * @property integer|null $is_deleted
 *
 * @property string $social_facebook_link
 * @property string $social_instagram_link
 * @property string $social_x_link
 * @property string $social_linkedin_link
 * @property string $social_telegram_link
 * @property string $social_website_link
 * @property string $whatsapp
 *
 */
class Guide extends ActiveRecord
{
    const STATUS_WITHOUT = 0;
    const STATUS_PRO= 1;
    const STATUS_TOP = 2;

    const NOT_VERIFIED = 0;
    const VERIFIED = 1;
    const IS_DELETED = 1;

    public $galleryFiles;

    public static function tableName()
    {
        return 'guides';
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

    public function rules()
    {
        return [
            [['leader_group', 'leader_group_work_experience', 'leader_group_desc',
                 'status', 'verified', 'guide_phone', 'number_of_trips'], 'required'],
            [['leader_group', 'leader_group_desc', 'social_facebook_link', 'social_instagram_link', 'social_x_link', 'social_linkedin_link', 'social_dribbble_link', 'social_telegram_link', 'social_website_link', 'manager_phone', 'guide_phone', 'whatsapp'], 'string'],
            [['leader_group_work_experience', 'status', 'verified', 'number_of_trips', 'is_deleted'], 'integer'],
            [['leader_group_work_experience'], 'integer', 'min' => 0],
            [['leader_group_rating'], 'number', 'min' => 0, 'max' => 5],
            [['languages', 'position', 'email'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['guide_phone'], 'match', 'pattern' => '/^(?:\+\d{1,4})?\d{10,}$/'],
            [['galleryFiles'], 'file', 'extensions' => 'jpg, jpeg, png', 'maxFiles' => 20],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'leader_group' => 'Имя гида',
            'leader_group_photo' => 'Аватар гида',
            'leader_group_work_experience' => 'Стаж гида',
            'leader_group_rating' => 'Рейтинг гида',
            'leader_group_desc' => 'Описание гида',
            'status' => 'Статус',
            'verified' => 'Верификация гида',
            'social_facebook_link' => 'Facebook Линк',
            'social_instagram_link' => 'Instagram Линк',
            'social_x_link' => 'X(Twitter) Линк',
            'social_linkedin_link' => 'Linkedin Линк',
            'social_dribbble_link' => 'TikTok Линк',
            'social_telegram_link' => 'Telegram для гида',
            'social_website_link' => 'Website Линк',
            'statusLabel' => 'Статус',
            'verifiedLabel' => 'Верификация гида',
            'number_of_trips' => 'Количество поездок',
            'manager_phone' => 'Телефон менеджера',
            'guide_phone' => 'Телефон гида',
            'whatsapp' => 'WhatsApp для гида',
            'galleryFiles' => 'Галерея',
            'languages' => 'Языки',
            'position' => 'Должность',
            'email' => 'Email',
        ];
    }

    public function getGuideItems()
    {
        return $this->hasMany(GuideItem::class, ['guide_id' => 'id']);
    }

    public function getTour()
    {
        return $this->hasMany(Tour::class, ['guide_id' => 'id']);
    }

    public function getTourCore()
    {
        return $this->hasMany(TourCore::class, ['guide_id' => 'id']);
    }

    public function getLeaderGroupPhoto()
    {
        return $this->leader_group_photo ? Yii::$app->params['frontSite']  . '/uploads/guides/' . $this->id . '/' . $this->leader_group_photo : null;
    }

    public function getStatusLabel()
    {
        return self::getStatuses()[$this->status];
    }

    public function getVerifiedLabel()
    {
        return self::getVerified()[$this->verified];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_WITHOUT => 'Нет статуса',
            self::STATUS_PRO => 'Pro',
            self::STATUS_TOP => 'Top',
        ];
    }

    public static function getVerified()
    {
        return [
            self::NOT_VERIFIED => 'Не проверен',
            self::VERIFIED => 'Проверен',
        ];
    }

    /**
     * @param bool $withDeleted Default get all items
     * @return array|string[]
     */
    public static function getArrayForDropdown($withDeleted = true)
    {
        $request = self::find();
        if ($withDeleted === false) {
            $request->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);
        }

        $arrayGuides = ArrayHelper::map($request->all(), 'id', 'leader_group');
        
        $optionWithoutGuide = [0 => 'Без туроператора'];

        $updatedArrayGuides = $optionWithoutGuide + $arrayGuides;

        return $updatedArrayGuides;
    }

    public static function getArrayForDropdownWithImage()
    {
        $models = self::find()->all();
        $data = [];
        foreach ($models as $model) {
            $data[$model->id] = [
                'text' => $model->leader_group,
                'image' => $model->leader_group_photo, // URL-адреса зображення
            ];
        }
        return $data;
    }

    public function getGalleryArray()
    {
        return $this->gallery ? json_decode($this->gallery, true) : [];
    }

    public function addToGallery($filename)
    {
        $gallery = $this->getGalleryArray();
        $gallery[] = $filename;
        $this->gallery = json_encode($gallery);
    }

    public function removeFromGallery($filename)
    {
        $gallery = array_filter($this->getGalleryArray(), fn($item) => $item !== $filename);
        $this->gallery = json_encode(array_values($gallery));
    }

    public function getGalleryUrls()
    {
        return array_map(fn($img) => Yii::$app->params['frontSite'] . '/uploads/guides/' . $this->id . '/' . $img, $this->getGalleryArray());
    }

}