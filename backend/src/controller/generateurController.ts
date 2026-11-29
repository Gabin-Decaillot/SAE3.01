import { Request, Response } from "express";
import bcrypt from 'bcrypt';
import jwt from 'jsonwebtoken';
import { GenerateurDAO } from "../dao/generateurDAO";

export class GenerateurController {
    public static async login(req: Request, res: Response) {
        console.log(req.body);

        const { username, password } = req.body;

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

        const token = jwt.sign({ id: gen.id_generateur }, process.env.JWT_SECRET!, {
            expiresIn: "30m"
        });

        return res.json({ token: token });
    }
}