<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('ApplicationCreatorInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Worker extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    public $func, $webinars;

    public function LeadProofs(): string
    {
        return 'Техническая поддержка клиентов';
    }

    public function getSpeakerProofs(): string 
    {
        return 'Проводит вебинары по работе с программным обеспечением';
    }

    public function getInfo(): void
    {
        echo "Должность: {$this->job_title}: {$this->name} {$this->surname}, ставка: {$this->salary}.\n";
        echo "{$this->LeadProofs()}.\n";
        echo "{$this->getSpeakerProofs()}.\n";
        echo "-----\n";
    }
}