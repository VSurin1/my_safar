<?php

use yii\db\Migration;

/**
 * Class m240611_165256_create_manage_subscription_permissions
 */
class m240611_165256_create_manage_subscription_permissions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $authManager = Yii::$app->authManager;

        $manageMinimalSubscription = $authManager->createPermission('backend-manage-minimal-subscription');
        $manageMinimalSubscription->description = 'Управление минимальной подпиской';
        $authManager->add($manageMinimalSubscription);

        $manageAverageSubscription = $authManager->createPermission('backend-manage-average-subscription');
        $manageAverageSubscription->description = 'Управление средней подпиской';
        $authManager->add($manageAverageSubscription);

        $manageMaximumSubscription = $authManager->createPermission('backend-manage-maximum-subscription');
        $manageMaximumSubscription->description = 'Управление максимальной подпиской';
        $authManager->add($manageMaximumSubscription);

        $manageUniqueSubscription = $authManager->createPermission('backend-manage-unique-subscription');
        $manageUniqueSubscription->description = 'Управление уникальной подпиской';
        $authManager->add($manageUniqueSubscription);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $authManager = Yii::$app->authManager;

        $authManager->remove($authManager->getPermission('backend-manage-minimal-subscription'));
        $authManager->remove($authManager->getPermission('backend-manage-average-subscription'));
        $authManager->remove($authManager->getPermission('backend-manage-maximum-subscription'));
        $authManager->remove($authManager->getPermission('backend-manage-unique-subscription'));
    }
}