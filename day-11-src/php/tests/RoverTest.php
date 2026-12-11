<?php

use Rover\Rover;

beforeEach(function () {
    $this->rover = new Rover();
});

function assertResultForCommands(
    string $commands,
    string $expectedDirection,
    ?string $expectedLastScan,
    int $expectedX,
    int $expectedY
): void
{
    $result = test()->rover->execute($commands);

    expect($result)->toBe([
        "position" => [
            "x" => $expectedX,
            "y" => $expectedY,
        ],
        "direction" => $expectedDirection,
        "lastScan" => $expectedLastScan
    ]);
}

it("should start at origin facing North", function () {
    assertResultForCommands(
        "",
        "N",
        null,
        0,
        0
    );
});

it("should move forward when facing North", function () {
    assertResultForCommands(
        "M",
        "N",
        "DANGER",
        0,
        1
    );
});

it("should turn right and move east", function () {
    assertResultForCommands(
        "RM",
        "E",
        "DANGER",
        1,
        0
    );
});

it("should turn left and move west", function () {
    assertResultForCommands(
        "LM",
        "W",
        "DANGER",
        -1,
        0
    );
});

it("should move backward correctly when facing North", function () {
    assertResultForCommands(
        "B",
        "N",
        "DANGER",
        0,
        -1
    );
});

it("should follow a complex sequence of commands", function () {
    assertResultForCommands(
        "MMRMMLM",
        "N",
        "DANGER",
        2,
        3
    );
});

it("teleportation should reset position to origin", function () {
    assertResultForCommands(
        "MMRMMT",
        "E",
        "SAFE",
        0,
        0
    );
});

it("scanning should not change the position", function () {
    assertResultForCommands(
        "MMS",
        "N",
        "DANGER",
        0,
        2
    );
});