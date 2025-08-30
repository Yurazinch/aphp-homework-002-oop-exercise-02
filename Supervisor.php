<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('LeadInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Supervisor extends Employee implements LeadInterface, WebinarSpeakerInterface 
{
    public $func, $webinars;

    public function LeadProofs(): void
    {
        $func = 'Руководит работой компании';
    }

    public function getSpeakerProofs(): void 
    {
        $webinars = 'Проводит вебинары по личной эффективности';
    }

    public function getInfo(): void
    {
        echo "{$name}, {$surname}, должность: {$job_title}, ставка: {$salary}. {$func}. {$webinars}.";
    }
}