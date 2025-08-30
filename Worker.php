<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('ApplicationCreatorInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Worker extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    public $func, $webinars;

    public function LeadProofs(): void
    {
        $func = 'Техническая поддержка клиентов';
    }

    public function getSpeakerProofs(): void 
    {
        $webinars = 'Проводит вебинары по работе с программным обеспечением';
    }

    public function getInfo(): void
    {
        echo "{$name}, {$surname}, должность: {$job_title}, ставка: {$salary}. {$func}. {$webinars}.";
    }
}