<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('ApplicationCreatorInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Tester extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface
{
    public $func, $webinars;

    public function getApplicationCreatorProofs(): void
    {
        $func = 'Тестирует программное обеспечение';
    }

    public function getSpeakerProofs(): void 
    {
        $webinars = 'Проводит вебинары по основным ошибкам в работе приложений';
    }

    public function getInfo(): void
    {
        echo "{$name}, {$surname}, должность: {$job_title}, ставка: {$salary}. {$func}. {$webinars}.";
    }
}