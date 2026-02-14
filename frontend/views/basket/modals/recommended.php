<div class="recommendation-for-passport">
    <div class="recommendation__box">
        <div class="recommendation__header">
            <div class="recommendation__close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"
                     aria-hidden="true" data-test-id="icon" style="display: inline-block;">
                    <path d="M6 19.5 4.5 18l6-6-6-6L6 4.5l6 6 6-6L19.5 6l-6 6 6 6-1.5 1.5-6-6z"></path>
                </svg>
                <span>Закрыть</span>
            </div>
        </div>
        <div class="recommendation__content">
            <div class="recommendation__info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"
                     aria-hidden="true" data-test-id="icon" style="display: inline-block;">
                    <path fill="#FFC562"
                          d="M7.884 6.86c1.358-2.263 2.036-3.394 2.914-3.778a3 3 0 0 1 2.404 0c.877.384 1.556 1.515 2.914 3.778l3.522 5.87c1.428 2.38 2.142 3.57 2.05 4.548a3 3 0 0 1-1.211 2.14c-.793.582-2.18.582-4.955.582H8.478c-2.775 0-4.163 0-4.955-.582a3 3 0 0 1-1.212-2.14c-.09-.979.623-2.168 2.05-4.548z"></path>
                    <path fill="#000" d="M13 13.5V8h-2v5.5zM12 17a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path>
                </svg>
                <span>
                    Не удалось распознать паспорт. Пожалуйста, проверьте корректность формата паспорта и попробуйте еще раз.
                </span>
            </div>
            <h3 class="recommendation__title">
                Рекоменлации для загрузки паспорта:
            </h3>
            <div class="recommendation__items">
                <div class="recommendation__item">
                    <img src="/img/site/basket/modals/recommended/p1.png" alt="photo" class="recommendation__img">
                    <div class="recommendation__title">
                        Горизонтальный формат
                    </div>
                    <div class="recommendation__description">
                        📐 Изображение должно быть ориентировано по широкой стороне
                        Чтобы данные на паспорте отображались корректно и без искажений, загружайте фото в
                        горизонтальной (альбомной) ориентации. Вертикальные или повернутые снимки могут быть отклонены
                        системой.
                    </div>
                </div>
                <div class="recommendation__item">
                    <img src="/img/site/basket/modals/recommended/p2.jpg" alt="photo" class="recommendation__img">
                    <div class="recommendation__title">
                        Качественное фото
                    </div>
                    <div class="recommendation__description">
                        📸 Четкость — залог успешной проверки
                        Фотография должна быть хорошо освещена, без бликов, теней и размытостей. Убедитесь, что все
                        данные читаемы: не допускается размытость, засветка или перекрытие информации.
                    </div>
                </div>
                <div class="recommendation__item">
                    <img src="/img/site/basket/modals/recommended/p3.png" alt="photo" class="recommendation__img">
                    <div class="recommendation__title">
                        Разрешённый формат
                    </div>
                    <div class="recommendation__description">
                        🗂️ Загружайте файл в поддерживаемом формате
                        Принимаются только изображения в форматах <b>jpeg или png</b>. Другие форматы (например, PDF,
                        HEIC
                        или GIF) не поддерживаются системой и не будут приняты.
                    </div>
                </div>
            </div>
            <div class="recommendation__mark">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"
                     aria-hidden="true" class="s__lKebAhvT6kUBcJGT" data-test-id="icon" style="display: inline-block;">
                    <path d="M9 5.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0M8.75 11.5v-4h-1.5v4z"></path>
                    <path fill-rule="evenodd"
                          d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m0-1.5a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11"
                          clip-rule="evenodd"></path>
                </svg>
                <span>
                Если ошибка повторяется, ознакомьтесь с нашими рекомендациями или обратитесь в службу поддержки.
                </span>
            </div>
        </div>
    </div>
</div>

<?php

$this->registerCssFile('@web/css/basket/modals/recommended.css', [
    'depends' => [\yii\web\YiiAsset::class],
]);

$this->registerJsFile('@web/js/basket/modals/recommended.js', [
    'depends' => [\yii\web\YiiAsset::class],
    'position' => \yii\web\View::POS_END
]);