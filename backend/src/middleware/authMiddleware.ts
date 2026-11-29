import { NextFunction, Request, Response } from "express";
import jwt from "jsonwebtoken";
import { UtilisateurDAO } from "../dao/utilisateurDAO";

export class AuthMiddleware {
    public static async isAuth(req: Request, res: Response, next: NextFunction) {
        const token = req.headers["authorization"] ?? "";

        try {
            const decode = jwt.verify(token, process.env.JWT_SECRET as string) as { id: string };

            const user = await UtilisateurDAO.getById(Number(decode.id));
            if (!user) return res.status(401).json({ error: "Utilisateur introuvable" });
            req.user = user;
            next();
        }
        catch {
            return res.status(401).json({ noToken: "Authentification invalide." });
        }
    }

    public static autoriseRoles(...roles: string[]) {
        return (req: Request, res: Response, next: NextFunction) => {
            if (!req.user)
                return res.status(401).json({ error: "Authentification requise." });

            if (!roles.includes(req.user.code_role)) {
                return res.status(403).json({ error: "Opération non autorisée." });
            }

            next()
        };
    }
}