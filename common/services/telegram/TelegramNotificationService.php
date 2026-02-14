<?php

namespace common\services\telegram;

use yii\base\InvalidConfigException;
use yii\httpclient\Client;
use yii\httpclient\Exception;

class TelegramNotificationService
{
    /**
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function sendMessage(array $data): bool
    {
        $client = new Client([
            'baseUrl' => getenv('NODE_JS'),
        ]);

        $data = json_encode($data);

        try {
            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl('send-notification')
                ->addHeaders([
                    'Authorization' => 'Bearer ' . getenv('TELEGRAM_TOKEN_BOT_1'),
                    'Content-Type' => 'application/json',
                ])
                ->setContent($data)
                ->send();

            return $response->isOk;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * @throws Exception
     * @throws InvalidConfigException
     */
    public function sendMessageToManagers(array $data)
    {
        if (empty(getenv('NOTIFICATION_MANAGERS_CHAT_ID'))) {
            return;
        }

        $notificationManagerIds = explode(', ', getenv('NOTIFICATION_MANAGERS_CHAT_ID'));
        if (empty($notificationManagerIds)) {
            return;
        }

        foreach ($notificationManagerIds as $notificationManagerId) {
            $this->sendMessage(
                array_merge($data, [
                    "type" => "telegram",
                    "chatId" => $notificationManagerId,
                ])
            );
        }
    }
}