<?php

namespace common\models;

use Yii;

class SeoPages extends \yii\db\ActiveRecord
{
    const PAGE_HOME = 'home';
    const PAGE_ABOUT_US = 'about-us';
    const PAGE_INSTALLMENT = 'installment';
    const PAGE_AGENT = 'agent';
    const HEAD_CONTENT = 'head';
    const BODY_CONTENT = 'body';


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'seo_pages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['page', 'page_title', 'page_keywords', 'page_og_type',
                'page_og_title', 'page_og_description', 'page_og_url', 'page_og_image',
                'page_og_site_name'], 'string', 'max' => 255],
            [['page_description'], 'string'],
            [['page_title', 'page_description', 'page_keywords', 'page_og_type',
                'page_og_title', 'page_og_description', 'page_og_url', 'page_og_image',
                'page_og_site_name'], 'default', 'value' => '']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'page' => 'Название страницы',
            'page_title' => 'Мета заголовок страницы',
            'page_description' => 'Мета описание(meta name="description")',
            'page_keywords' => 'Мета ключи(meta name="keywords")',
            'page_og_type' => 'Мета тип вида(meta property="og:type")',
            'page_og_title' => 'Мета заголовок вида(meta property="og:title")',
            'page_og_description' => 'Мета описание вида(meta property="og:title")',
            'page_og_url' => 'Мета урл вида(meta property="og:url")',
            'page_og_image' => 'Мета картинка вида(meta property="og:image")',
            'page_og_site_name' => 'Мета сайт вида(meta property="og:site_name")',
        ];
    }

}
