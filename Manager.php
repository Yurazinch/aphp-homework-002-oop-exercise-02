<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('LeadInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Manager extends Employee implements LeadInterface , WebinarSpeakerInterface
{
    public function LeadProofs(): string
    {
        return 'Управляет продажами программного обеспечения';
    }

    public function getSpeakerProofs(): string 
    {
        return 'Проводит вебинары по работе с клиентами';
    }

    public function getInfo(): void
    {
        echo "Должность: {$this->job_title}, {$this->name} {$this->surname}, ставка: {$this->salary}.\n";
        echo "{$this->LeadProofs()}.\n";
        echo "{$this->getSpeakerProofs()}.\n";
        echo "-----"."\n";
    }
}