"use strict";
var __importDefault = (this && this.__importDefault) || function (mod) {
    return (mod && mod.__esModule) ? mod : { "default": mod };
};
Object.defineProperty(exports, "__esModule", { value: true });
// @ts-ignore
const express_1 = __importDefault(require("express"));
// @ts-ignore
const path_1 = __importDefault(require("path"));
const rover_1 = require("./rover");
const app = (0, express_1.default)();
const PORT = process.env.PORT ?? 3000;
const PUBLIC = "public";
const PAGE_404 = "404.html";
app.use(express_1.default.json());
app.use(express_1.default.static(path_1.default.join(__dirname, PUBLIC)));
let rover = (0, rover_1.createRover)();
app.post("/execute", (request, response) => {
    try {
        const { commands } = request.body;
        const result = (0, rover_1.execute)(rover, commands);
        rover = result.rover;
        return response.status(200).json(rover);
    }
    catch {
        return response
            .status(404)
            .sendFile(path_1.default.join(__dirname, PUBLIC, PAGE_404));
    }
});
app.use((_req, res) => res.status(404).sendFile(path_1.default.join(__dirname, PUBLIC, PAGE_404)));
app.listen(PORT, () => console.log(`Rover listening on port ${PORT}`));
