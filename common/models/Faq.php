<?php

namespace common\models;

use Yii;
use common\behaviors\translator\TranslateChatGtpBehavior;

/**
 * This is the model class for table "faq".
 *
 * @property int $id
 * @property string $title
 * @property string $desc
 * @property string $type
 */
class Faq extends \yii\db\ActiveRecord
{

    const TYPE_SITE = 1;
    const TYPE_APP = 2;

    private $categories = [
        1 => 'Вопросы для главной страницы',
        2 => 'Вход/Регистрация',
        3 => 'О нас',
        4 => 'Партнерам',
        5 => 'Агентам',
        6 => 'Виджеты',
        7 => 'Готовые сайты с виджетами',
        8 => 'Рассрочка'
    ];

    private $categoriesForApp = [
        9 => 'Умра',
        10 => 'Экскурсии',
        11 => 'Отель',
        12 => 'Трансфер',
        13 => 'Виза',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faq';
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
            [['title', 'desc', 'category'], 'required', 'message' => 'Значение не может быть пустым'],
            [['desc'], 'string'],
            [['category', 'type'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Заголовок',
            'desc' => 'Описание',
            'category' => 'Категория',
        ];
    }

    public static function getCategoriesForDropdown()
    {
        $model = new self();
        return $model->categories;
    }

    public static function getCategoriesForAppDropdown()
    {
        $model = new self();
        return $model->categoriesForApp;
    }
}
