<?php

declare(strict_types = 1);

use GQS\Parser;

require __DIR__ . '/vendor/autoload.php';

$inputPath = $argv[1] ?? null;

if($inputPath === null) {
    fwrite(STDERR, "Indique le chemin du fichier gqs.txt.\n");
    exit(1);
}

$lines = file($inputPath, FILE_IGNORE_NEW_LINES);

if($lines === false) {
    fwrite(STDERR, "Impossible de lire le fichier : {$inputPath}\n");
    exit(1);
}

$total = 0;
$validCount = 0;
$invalidLines = [];

foreach ($lines as $index => $line) {
    try {
        $total += Parser::toDecimal($line);
        $validCount++;
    }
    catch(InvalidArgumentException) {
        $invalidLines[] = [
            "number" => $index + 1,
            "text" => $line,
        ];
    }
}

if($validCount === 0) {
    fwrite(STDERR, "Aucune ligne GQS valide à calculer. \n");
    exit(1);
}

$average = $total / $validCount;

echo("Moyenne des GQS valides : " . number_format($average, 1, '.', '') . PHP_EOL . PHP_EOL);

echo count($invalidLines) . " ligne à corriger :" . PHP_EOL;

foreach($invalidLines as $invalidLine) {
    echo("    Ligne {$invalidLine['number']} : {$invalidLine['text']}" . PHP_EOL);
}