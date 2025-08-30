<?php
declare(strict_types=1);
//namespace Employee;

abstract class Employee
{
    protected $name, $surname, $job_title, $salary;

    function __construct(string $name, string $surname, string $job_title, int $salary) {
        $this->name = $name;
        $this->surname = $surname;
        $this->job_title = $job_title;
        $this->salary = $salary;
    }

    abstract public function getInfo(): void;
}