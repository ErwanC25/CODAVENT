<?php

require __DIR__ . '/vendor/autoload.php';

use Workshop\Workshop;

// Lutins
const TIKO = 'Tiko';
const LUMA = 'Luma';
const BRUM = 'Brum';

$workshop = new Workshop();

// Luma se connecte
$workshop->login(LUMA);

// Simule un petit délai pour la réparation
usleep(500_000); // 0.5 sec
$workshop->repair(BRUM, 'traîneau');

// Tiko se connecte
$workshop->login(TIKO);

// Encore un petit délai
usleep(500_000); // 0.5 sec
$workshop->assemble(TIKO, 1, 'train');

// Tiko se déconnecte
$workshop->logout(TIKO);

// Affichage des événements
foreach ($workshop->events() as $event) {
    echo $event->__toString() . PHP_EOL;
}