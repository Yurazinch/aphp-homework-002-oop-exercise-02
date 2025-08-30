<?php

declare(strict_types=1);

require_once ('Manager.php');
require_once ('Programer.php');
require_once ('Supervisor.php');
require_once ('Tester.php');
require_once ('Worker.php');

$manager = new Manager('Иван', 'Иванов', 'менеджер', 1000);
$programer = new Programer('Олег', 'Олегов', 'программист', 2000);
$supervisor = new Supervisor('Сергей', 'Сергеев', 'директор', 10000);
$tester = new Tester('Петр', 'Петров', 'тестировщик', 1000);
$worker = new Worker('Андрей', 'Андреев', 'работник', 800);

$firm[] = $manager->getInfo();
$firm[] = $programer->getInfo();
$firm[] = $supervisor->getInfo();
$firm[] = $tester->getInfo();
$firm[] = $worker->getInfo();

foreach($firm as $person) {
    echo ($person);
}