<?php

use common\models\favicon\FaviconItems;
use yii\helpers\Json;

$modelFaviconItems = FaviconItems::find()->all();
$customData = [];

foreach ($modelFaviconItems as $item) {
    $customData[] = [
        'title' => $item->title,
        'favicon' => $item->getFaviconLink(),
    ];
}

$customDataJson = Json::encode($customData);

$this->registerJs("
     function changeTitles() {
        const customData = $customDataJson;

        if (!customData.length) return;

        const {title: originalPageTitle} = document;
        const faviconElement = document.querySelector('link[rel*=\'icon\']');
        const originalFaviconURL = faviconElement.href;

        const blinkEventInterval = 1000;
        let currentIndex = 0;
        let blinkEvent = null;

        document.addEventListener('visibilitychange', function () {
            const isPageActive = !document.hidden;

            if (!isPageActive) {
                blinkEvent = setInterval(blink, blinkEventInterval);
            } else {
                clearInterval(blinkEvent);
                document.title = originalPageTitle;
                faviconElement.href = originalFaviconURL;
                currentIndex = 0;
            }
        });

        function blink() {
            const {title, favicon} = customData[currentIndex];
            document.title = title || originalPageTitle;
            faviconElement.href = favicon || originalFaviconURL;
            currentIndex = (currentIndex + 1) % customData.length;
        }
    }

    changeTitles();
");