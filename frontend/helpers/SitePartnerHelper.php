<?php

namespace frontend\helpers;

use Yii;
use yii\web\View;

class SitePartnerHelper
{
    private static $partners = [
        'partner_umrahconnect' => 'umrahconnect',
        'partner_safartravel' => 'ourtest',
    ];

    public static function getDomainName()
    {
        return Yii::$app->request->getHostName();
    }

    public static function viewRender(View $obj, $path, array $items = []): string
    {
        $dir = self::getDir();

        if (!empty($dir)) {
            return $obj->render("@frontend/views/site_partners/{$dir}/" . $path, $items);
        }

        return $obj->render("@frontend/views/" . $path, $items);
    }

    public static function viewCommonRender(View $obj, $path, array $items = []): string
    {
        $dir = self::getDir();

        if (!empty($dir)) {
            return $obj->render("@common/site_partners/{$dir}/" . $path, $items);
        }

        return $obj->render("@common/" . $path, $items);
    }

    public static function loadStyle(): string
    {
        $dir = self::getDir();
        $dir = str_replace('partner_', '', $dir);

        if (!empty($dir)) {
            return '<link rel="stylesheet" href="/site_partners/css/' . $dir . '.css?v=' . filemtime(Yii::getAlias('@frontend/web/site_partners/css/' . $dir . '.css')) . '">' . "\n";
        }

        return '';
    }

    private static function getDir(): string
    {
        $domain = self::getDomainName();

        $dir = '';
        foreach (self::$partners as $key => $partner) {
            if (strpos($domain, $partner) !== false) {
                $dir = $key;
                break;
            }
        }

        return $dir;
    }
}

