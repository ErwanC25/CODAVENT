<?php

use Workshop\Workshop;

const TIKO = 'Tiko';
const LUMA = 'Luma';
const BRUM = 'Brum';

it('timeline should contain all business events', function () {
    $workshop = new Workshop();

    $workshop->login(TIKO);
    $workshop->assemble(TIKO, 1, 'train');
    $workshop->login(LUMA);
    $workshop->packageToys(LUMA, 3, 'poupées');
    $workshop->login(BRUM);
    $workshop->repair(BRUM, 'traîneau');
    $workshop->logout(TIKO);

    $events = $workshop->events();
    expect($workshop->events())->toHaveCount(7);
    expect($events[6]->timestamp()->getTimezone()->getName())
        -> toBe(date_default_timezone_get());
});

it('timeline should be readable for humans', function () {
    $workshop = new Workshop();

    $workshop->login(TIKO);
    $workshop->assemble(TIKO, 1, 'train');
    $workshop->logout(TIKO);

    $lines = array_map(
        fn ($e) => (string) $e,
        $workshop->events()
    );

    expect($lines[0])->toContain('Tiko s’est connecté')
        ->and($lines[1])->toContain('Tiko a assemblé 1 train')
        ->and($lines[2])->toContain('Tiko s’est déconnecté');
});

