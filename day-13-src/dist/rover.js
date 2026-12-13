"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.execute = exports.toString = exports.createRover = exports.Direction = void 0;
var Direction;
(function (Direction) {
    Direction["N"] = "North";
    Direction["S"] = "South";
    Direction["E"] = "East";
    Direction["W"] = "West";
})(Direction || (exports.Direction = Direction = {}));
const createRover = () => ({ location: { x: 0, y: 0 }, direction: Direction.N });
exports.createRover = createRover;
const turnLeft = (rover) => {
    const order = [Direction.N, Direction.W, Direction.S, Direction.E];
    const newDirection = order[(order.indexOf(rover.direction) + 1) % 4];
    return { location: rover.location, direction: newDirection };
};
const turnRight = (rover) => {
    const order = [Direction.N, Direction.E, Direction.S, Direction.W];
    const newDirection = order[(order.indexOf(rover.direction) + 1) % 4];
    return { location: rover.location, direction: newDirection };
};
const deltas = {
    [Direction.N]: { x: 0, y: 1 },
    [Direction.S]: { x: 0, y: -1 },
    [Direction.E]: { x: 1, y: 0 },
    [Direction.W]: { x: -1, y: 0 },
};
const moveForward = (rover) => {
    return {
        location: {
            x: rover.location.x + deltas[rover.direction].x,
            y: rover.location.y + deltas[rover.direction].y,
        }, direction: rover.direction
    };
};
const moveBackward = (rover) => {
    return {
        location: {
            x: rover.location.x - deltas[rover.direction].x,
            y: rover.location.y - deltas[rover.direction].y,
        }, direction: rover.direction
    };
};
const teleport = (rover) => ({ location: { x: 0, y: 0 }, direction: rover.direction });
const isSafeAt = (location) => (location.x + location.y) % 4 === 0;
const scan = (rover) => isSafeAt(rover.location) ? "SAFE" : "DANGER";
const toString = (rover) => `(${rover.location.x}, ${rover.location.y}) ${rover.direction}`;
exports.toString = toString;
const commandMap = {
    L: r => turnLeft(r),
    R: r => turnRight(r),
    M: r => moveForward(r),
    B: r => moveBackward(r),
    S: r => r,
    T: r => teleport(r),
};
function commandExists(command) {
    return command in commandMap;
}
const executeCommand = (rover, command) => commandExists(command)
    ? commandMap[command](rover)
    : rover;
const execute = (rover, commands) => {
    const finalRover = [...commands].reduce(executeCommand, rover);
    return {
        rover: finalRover,
        lastScan: scan(finalRover),
    };
};
exports.execute = execute;
