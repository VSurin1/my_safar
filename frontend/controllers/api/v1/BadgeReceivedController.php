<?php

namespace frontend\controllers\api\v1;

use common\models\Order;
use common\services\order\Badge;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;

class BadgeReceivedController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $post = Yii::$app->request->getRawBody();
        $post = json_decode($post, true);

        if (!empty($post['error']) && !empty($post['status']) && $post['status'] === 'failed') {
            $data['orderId'] = (int)$post['orderId'];
            $this->deleteDir($data);
            return false;
        }

        $orderId = $post['0']['orderId'] ?? false;
        if ($orderId && $orderId < 1) {
            return false;
        }

        $path = Yii::getAlias('@backend/web/uploads/orders/'.$orderId.'/badges');
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
            sleep(1);
        }

        foreach ($post as $item) {
            $this->saveBadge($item);
        }

        $modelOrder = Order::findOne($post[0]['orderId']);

        Badge::generateZip($modelOrder);
    }

    private function saveBadge(array $data)
    {
        $url = $data['badgeUrl'];
        $filename = $data['clientId'] . '_' . basename($url);

        $savePath = Yii::getAlias('@backend/web/uploads/orders/'.$data['orderId'].'/badges/' . $filename);

        $content = file_get_contents($url);

        if ($content !== false) {
            file_put_contents($savePath, $content);
        }
    }

    private function deleteDir(array $data)
    {
        $path = Yii::getAlias('@backend/web/uploads/orders/'.$data['orderId'].'/badges');

        if (!is_dir($path)) {
            echo "Директория не существует: $path";
            return;
        }

        if (!is_writable($path)) {
            echo "$path не доступен для удаления";
            return;
        }

        $this->deleteDirRecursive($path);
    }

    private function deleteDirRecursive(string $dir)
    {
        $items = scandir($dir);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') continue;

            $path = $dir . '/' . $item;
            if (is_dir($path)) {
                $this->deleteDirRecursive($path);
            } else {
                unlink($path);
            }
        }

        rmdir($dir);
    }
}