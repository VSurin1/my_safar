<?php

namespace common\models;

use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "colors".
 *
 * @property int $id
 * @property string $first_highlighted_color
 * @property string $background_first_highlighted_color
 * @property string $second_highlighted_color
 * @property string $first_title_in_main_page_color
 * @property string $title_color
 * @property string $svg_color
 */
class Colors extends ActiveRecord
{
    private $pathCss = '../../frontend/web/css/common';
    public static function tableName()
    {
        return 'colors';
    }

    public function rules()
    {
        return [
            [['first_highlighted_color', 'background_first_highlighted_color', 'second_highlighted_color', 'first_title_in_main_page_color', 'title_color', 'svg_color'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_highlighted_color' => 'Первый цвет выделяющихся элементов',
            'second_highlighted_color' => 'Второй цвет выделяющихся элементов',
            'first_title_in_main_page_color' => 'Цвет первого заголовка на главной странице',
            'title_color' => 'Цвет заголовков',
            'svg_color' => 'Цвет svg картинок',
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $this->generateCssFile();
    }

    public function hexToRgb($hex) {
        $hex = ltrim($hex, '#');

        if (strlen($hex) == 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return "$r, $g, $b";
    }

    protected function generateCssFile()
    {
        $cssContent = <<<CSS
        :root {
            --red-color: {$this->first_highlighted_color};
            --background-red-color: rgba({$this->background_first_highlighted_color}, 0.2);
            --second-background-red-color: rgba({$this->background_first_highlighted_color}, 0.05);
            --second-red-color: {$this->second_highlighted_color};
            --first-title-color: {$this->first_title_in_main_page_color};
            --title-color: {$this->title_color};
            --main-background-color-opacity: rgba({$this->background_first_highlighted_color}, 0.7);
            --main-background-color-second-opacity: rgba({$this->background_first_highlighted_color}, 0.8);
            --svg-color: {$this->svg_color};
        }

        h1, h2, h3 {
            color: var(--title-color) !important;
        }
        CSS;

        $cssFilePath = '../../frontend/web/css/common/style.css';
        file_put_contents($cssFilePath, $cssContent);

        $zoneIds = [
            '7b39129729923a05c3181553ac913e2f',
            'c5d6a19d00150d9552c160e7db41eef6',
        ];

        foreach ($zoneIds as $zoneId) {
            $this->clearCloudflare($zoneId);
        }
    }

    private function clearCloudflare($zoneId)
    {
        $apiToken = getenv('CLOUDFLARE_TOKEN_1');

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.cloudflare.com/client/v4/zones/$zoneId/purge_cache");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);

        $data = json_encode([
            'purge_everything' => true
        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $headers = [
            "Authorization: Bearer $apiToken",
            "Content-Type: application/json"
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        curl_exec($ch);
        
        curl_close($ch);
    }

    private function cloudflareGetZoneId()
    {
        $apiToken = getenv('CLOUDFLARE_TOKEN_1');

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.cloudflare.com/client/v4/zones");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPGET, 1);

        $headers = [
            "Authorization: Bearer $apiToken",
            "Content-Type: application/json"
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            $currentSite = Yii::$app->params['frontSite'];
            $zoneId = false;
            $zones = json_decode($response, true);

            if (isset($zones['success']) && $zones['success']) {
                foreach ($zones['result'] as $zone) {
                    echo '<pre>';
                    print_r($zone);
                    echo '</pre>';
                    if (str_replace('https://', '', $currentSite) === $zone['name']) {
                        $zoneId = $zone['id'];
                    }
                }
                die;
            }
        }

        curl_close($ch);

        return $zoneId;
    }
}