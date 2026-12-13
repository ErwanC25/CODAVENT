// @ts-ignore
import express, {Request, Response} from "express";
// @ts-ignore
import path from "path";
import {createRover, execute} from "./rover";

const app = express();
const PORT = process.env.PORT ?? 3000;

const PUBLIC = "public";
const PAGE_404 = "404.html";

app.use(express.json());
app.use(express.static(path.join(__dirname, PUBLIC)));

let rover = createRover();

app.post("/execute", (request: Request, response: Response) => {
    try {
        const {commands} = request.body;
        const result = execute(rover, commands);
        rover = result.rover;

        return response.status(200).json(rover);
    } catch {
        return response
            .status(404)
            .sendFile(path.join(__dirname, PUBLIC, PAGE_404));
    }
});

app.use((_req, res) =>
    res.status(404).sendFile(path.join(__dirname, PUBLIC, PAGE_404)));

app.listen(PORT, () => console.log(`Rover listening on port ${PORT}`));