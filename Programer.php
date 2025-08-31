<?php

declare(strict_types=1);

require_once ('Employee.php');
require_once ('ApplicationCreatorInterface.php');
require_once ('WebinarSpeakerInterface.php');

class Programer extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface
{
    public function getApplicationCreatorProofs(): string
    {
        return 'Разрабатывает программное обеспечение';
    }

    public function getSpeakerProofs(): string 
    {
        return 'Проводит вебинары по языкам программирования';
    }

    public function getInfo(): void
    {
        echo "Должность: {$this->job_title}, {$this->name} {$this->surname}, ставка: {$this->salary}.\n";
        echo "{$this->getApplicationCreatorProofs()}.\n";
        echo "{$this->getSpeakerProofs()}.\n";
        echo "-----\n";
    }
}