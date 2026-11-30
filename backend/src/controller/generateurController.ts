import { Request, Response } from "express";
import bcrypt from 'bcrypt';
import jwt from 'jsonwebtoken';
import { GenerateurDAO } from "../dao/generateurDAO";
import { SessionGenDAO } from "../dao/sessionGenDAO";

export class GenerateurController {
    public static async login(req: Request, res: Response) {
        console.log(req.body);

        const { username, password, id_mission } = req.body;

        const gen = await GenerateurDAO.getByLogin(username);
        if (!gen) {
            res.status(401).json({ error: "Authtification du générateur invalide." });
            return;
        }

        const checkPassword = await bcrypt.compare(password, gen.jeton);
        if (!checkPassword) {
            res.status(401).json({ error: "Authtification du générateur invalide." });
            return;
        }

        const date = new Date();
        console.log(date.toISOString(), id_mission, gen.id_generateur);

        const sessionId = await SessionGenDAO.create(date.toISOString(), id_mission, gen.id_generateur);

        const token = jwt.sign({ id: sessionId }, process.env.JWT_SECRET!, {
            expiresIn: "30m"
        });

        return res.json({ token: token, session_id: sessionId });
    }
}