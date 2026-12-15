
import express from "express";
import cors from "cors";

const app = express();
app.use(cors());
app.use(express.json());
const PORT = 3000;

const locations = {
  "Atelier Central": { x: 0, y: 0 },
  "Village des Lutins": { x: 3, y: 4 },
  "Forêt Boréale": { x: -4, y: 2 },
  "Montagne Glacée": { x: 5, y: -3 },
  "Port des Traîneaux": { x: -2, y: -4 }
};

function distance(a, b) {
  return Math.sqrt((a.x-b.x)**2 + (a.y-b.y)**2);
}

app.get("/api/locations", (req, res) => {
  res.json(Object.keys(locations));
});

app.post("/api/route", async (req, res) => {
  const { from, to } = req.body;
  const premium = isPremium(req);
  if (!locations[from] || !locations[to]) {
    return res.status(400).json({ error: "Lieu inconnu" });
  }

  if (!premium) {
    await new Promise(resolve => setTimeout(resolve, 1500));
  }
  const dist = distance(locations[from], locations[to]).toFixed(2);
  const result = {
    from,
    to,
    distance: `${dist} km`,
    duration: `${Math.ceil(dist * 2)} minutes`,
    path: [from, to],
    premium
  };

  if(!premium) {
    result.advertisement = "Découvrez les cadeaux des lutins !";
  }

  res.json(result);
});

app.listen(PORT, () => {
  console.log(`ElfCloud RoutePlanner API running on http://localhost:${PORT}`);
});


function isPremium(req) {
  const premiumInQuery = req.query.premium === "true";
  const premiumInHeader = req.get("x-elf-premium")?.toLowerCase() === "true";

  const cookies = (req.headers.cookie ?? "").split(";");
  const premiumInCookie = cookies.some(cookies => cookies.trim() === "premium=true");

  return premiumInQuery || premiumInHeader || premiumInCookie;
}