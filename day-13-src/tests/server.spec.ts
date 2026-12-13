// @ts-ignore
import request from "supertest";
import "../src/server";

const BASE_URL = "http://localhost:3000";

describe("Rover HTTP server", () => {
    it("POST /execute → 200 OK sur commande", async () => {
        const response = await request(BASE_URL)
            .post("/execute")
            .send({"commands": "MMR"})
            .set("Content-Type", "application/json");

        expect(response.status).toBe(200);
        expect(response.body).toEqual({
            direction: "East",
            location: {
                x: 0,
                y: 2
            }
        });
    });

    it("POST /execute → 404 HTML si payload invalide", async () => {
        const response = await request(BASE_URL)
            .post("/execute")
            .send({commands: 123});

        expect(response.status).toBe(404);
        expect(response.text).toContain("<html");
    });

    it("Route inconnue → 404 ludique", async () => {
        const response = await request(BASE_URL).get("/unknown");

        expect(response.status).toBe(404);
        expect(response.text).toContain("<html");
    });
});
