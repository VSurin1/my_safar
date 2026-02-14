<?php


namespace frontend\models;


use frontend\models\form\SignupAgentForm;
use Yii;

class AgentGeneralInformation extends \common\models\AgentGeneralInformation
{
    /**
     * @param $signup SignupAgentForm
     * @return self
     */
    public static function createFromSignup($signup)
    {
        $agentGeneralInformation = new AgentGeneralInformation();
        $agentGeneralInformation->inn = $signup->inn;
        $agentGeneralInformation->full_name_head = $signup->full_name_head;
        $agentGeneralInformation->legal_address = $signup->legal_address;
        $agentGeneralInformation->economic_activities_code = $signup->economic_activities_code;
        $agentGeneralInformation->site = $signup->site;
        $agentGeneralInformation->ogrn = $signup->ogrn;
        $agentGeneralInformation->registry_number = $signup->registry_number;
        $agentGeneralInformation->agent_percentage = Yii::$app->settings->get('default_agent_percentage', 'agent', 0);
        return $agentGeneralInformation;
    }
}