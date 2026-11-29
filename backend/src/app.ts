import express, { Request, type Express, Response, NextFunction } from 'express';
import userRoutes from "./routes/utilisateur.js";
import authRoutes from './routes/auth.js';
import droneRoutes from './routes/drone.js';
import missionsRoutes from './routes/mission.js';
import genRoutes from './routes/generateur.js';

const app: Express = express();

app.use(express.json());

// app.use((req, res, next) => {
//     console.log('Method:', req.method);
//     console.log('Content-Type:', req.headers['content-type']);
//     console.log('Body:', req.body);
//     next();
//   });

app.use("/users", userRoutes);
app.use("/auth", authRoutes);
app.use("/drones", droneRoutes);
app.use("/missions", missionsRoutes);
app.use("/generateur", genRoutes);
app.get("/statuts_mission/", (_: Request, res: Response) => {
    res.json(["prevue", "en_cours", "annulee", "terminee"]);
});


app.listen(process.env.PORT, (call) => {
    console.log(call);
});

console.log(`API ON, port = ${process.env.PORT}`)

export default app;