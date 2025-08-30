<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('LeadInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Manager extends Employee implements LeadInterface , WebinarSpeakerInterface
{
    public function LeadProofs(): string
    {
        $func = 'Управляет продажами программного обеспечения';
        return $func;
    }

    public function getSpeakerProofs(): string 
    {
        $webinars = 'Проводит вебинары по работе с клиентами';
        return $webinars;
    }

    public function getInfo(): string
    {
        echo "{$this->name}, {$this->surname}, должность: {$this->job_title}, ставка: {$this->salary}. {$func}. {$webinars}.";
    }
}