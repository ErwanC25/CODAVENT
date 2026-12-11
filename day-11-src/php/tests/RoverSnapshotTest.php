<?php

use Rover\Rover;

it("should always produce the same final state for the same inputs", function () {
    $commands = file_get_contents(__DIR__ . "/resources/commands");

    $rover = new Rover();
    $result = $rover->execute($commands);

    expect($result)->toBe([
        "position" => [
            "x" => 24,
            "y" => 4,
        ],
        "direction" => "E",
        "lastScan" => "SAFE"
    ]);
});
