<?php

namespace common\services\order;

use common\models\Order;
use Yii;

class Badge
{
    public static function isGenerated(Order $order)
    {
        $dir = Yii::getAlias('@backend/web/uploads/orders/'.$order->id.'/badges');

        if (is_dir($dir)) {
            $files = array_diff(scandir($dir), ['.', '..']);

            return count($files) == (count($order->orderTourist) + 1) ? 1 : 0;
        }

        return false;
    }

    public static function getLinkQrArchive(Order $order): string
    {
        return '/uploads/orders/'.$order->id.'/badges/files.zip';
    }

    public static function generateZip(Order $order)
    {
        $zip = new \ZipArchive();

        $dir = Yii::getAlias('@backend/web/uploads/orders/'.$order->id.'/badges');

        $zipPath = Yii::getAlias($dir . '/files.zip');

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            exit("error\n");
        }

        $files = array_diff(scandir($dir), ['.', '..', 'files.zip']);

        foreach ($files as $fileName) {
            $zip->addFile($dir . '/' . $fileName, $fileName);
        }

        $zip->close();

        echo "ZIP-файл создан: $zipPath\n";
    }
}