<?php


namespace frontend\models;


use frontend\models\form\SignupAgentForm;
use backend\models\form\registry\RegistryAgentForm;

class AgentContact extends \common\models\AgentContact
{
    /**
     * @param $signup SignupAgentForm
     * @return self
     */
    public static function createFromSignup($signup)
    {
        $agentContact = new AgentContact();
        $agentContact->city_id = $signup->city_id;
        $agentContact->legal_name = $signup->legal_name;
        return $agentContact;
    }

    /**
     * @param $registry RegistryAgentForm
     * @return self
     */
    public static function createFromRegistryUser($registry)
    {
        $agentContact = new AgentContact();
        $agentContact->city_id = $registry->city_id;
        $agentContact->legal_name = $registry->legal_name;
        return $agentContact;
    }
}