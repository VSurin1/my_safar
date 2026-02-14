<?php


namespace common\models;


use yii\base\Model;

class RBAC extends Model
{
    const ROLE_GUEST = 'guest';
    const ROLE_USER = 'user';
    const ROLE_AGENT = 'agent';
    const ROLE_MANAGER = 'manager';
    const ROLE_TOP_MANAGER = 'top-manager';
    const ROLE_ACCOUNTANT = 'accountant';
    const ROLE_ADMIN = 'admin';
    const ROLE_DEVELOPER = 'developer';
    const ROLE_OWNER = 'owner';
    const ROLE_WRITER = 'writer';
    const ROLE_SUB_AGENT = 'sub-agent';

    const PERMISSION_BACKEND_LOGIN = 'backend-login';
    const PERMISSION_BACKEND_DASHBOARD = 'backend-dashboard';
    const PERMISSION_BACKEND_REQUESTS = 'backend-requests';
    const PERMISSION_BACKEND_MANAGE_TOUR = 'backend-manage-tour';
    const PERMISSION_BACKEND_MANAGE_TRANSFER = 'backend-manage-transfer';
    const PERMISSION_BACKEND_MANAGE_VISA = 'backend-manage-visa';
    const PERMISSION_BACKEND_MANAGE_EXCURSION = 'backend-manage-excursion';
    const PERMISSION_BACKEND_REVIEWS = 'backend-reviews';
    const PERMISSION_BACKEND_CHATS = 'backend-chats';
    const PERMISSION_BACKEND_NEWSLETTERS = 'backend-newsletters';
    const PERMISSION_BACKEND_REFERRAL = 'backend-referral';
    const PERMISSION_BACKEND_USERS = 'backend-users';
    const PERMISSION_BACKEND_PAGES = 'backend-pages';
    const PERMISSION_BACKEND_PARTNER_PROGRAM = 'backend-partner-program';
    const PERMISSION_BACKEND_EDIT_RULES = 'backend-edit-rules';
    const PERMISSION_BACKEND_BLOG = 'backend-blog';
    const PERMISSION_BACKEND_AVIA = 'backend-avia';
    const PERMISSION_BACKEND_MANAGE_MINIMAL_SUBSCRIPTION = 'backend-manage-minimal-subscription';
    const PERMISSION_BACKEND_MANAGE_AVERAGE_SUBSCRIPTION = 'backend-manage-average-subscription';
    const PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION = 'backend-manage-maximum-subscription';
    const PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION = 'backend-manage-unique-subscription';

    const PERMISSION_MANAGE_RBAC = 'manage-rbac';
    const PERMISSION_MANAGE_AIRPORT = 'manage-airport';
    const PERMISSION_MANAGE_PLACE_CLASS = 'manage-place-class';
    const PERMISSION_MANAGE_PLANE_FLIGHT = 'manage-plane-flight';
    const PERMISSION_MANAGE_HOTEL = 'manage-hotel';
    const PERMISSION_MANAGE_TRANSFER = 'manage-transfer';
    const PERMISSION_MANAGE_LANGUAGE = 'manage-language';
    const PERMISSION_MANAGE_STATION = 'manage-station';
    const PERMISSION_MANAGE_SETTINGS = 'manage-settings';
    const PERMISSION_MANAGE_VISA = 'manage-visa';
    const PERMISSION_MANAGE_EXCURSION = 'manage-excursion';
    const PERMISSION_MANAGE_USER = 'manage-user';
    const PERMISSION_MANAGE_ADMIN = 'manage-admin';
    const PERMISSION_MANAGE_MANAGER = 'manage-manager';
    const PERMISSION_MANAGE_WRITER = 'manage-writer';
    const PERMISSION_MANAGE_TOUR = 'manage-tour';
    const PERMISSION_MANAGE_DISCOUNT = 'manage-discount';
    const PERMISSION_MANAGE_SOURCE = 'manage-source';
    const PERMISSION_BAN = 'ban';
}
