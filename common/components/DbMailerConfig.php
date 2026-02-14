<?php
namespace common\components;

use Yii;
use yii\base\Component;

class DbMailerConfig extends Component
{
    public function getMailerConfig()
    {
        $settings = (new \yii\db\Query())
            ->select(['key', 'value'])
            ->from('module_settings')
            ->where(['module_id' => 3])
            ->all();

        $mailerConfig = [];
        foreach ($settings as $setting) {
            $mailerConfig[$setting['key']] = $setting['value'];
        }

        return $mailerConfig;
    }
}