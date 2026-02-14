<?php

namespace common\models\site\traits;

trait SiteConstTrait {
    public static $status_connecting = 1; // Идет подключение
    public static $status_request_information = 2; // Запрос информации
    public static $status_declined = 3; // Отменен администрацией
    public static $status_working = 4; // В работе
    public static $status_deleted = 5; // Удален

    public static $type_tour = 1; // Туры
    public static $type_excursion = 2; // Экскурсии
    public static $type_hotel = 3; // Отели
    public static $type_transfer = 4; // Трансфер
    public static $type_vise = 5; // Виза
    public static $type_all = 6; // Все типы
}