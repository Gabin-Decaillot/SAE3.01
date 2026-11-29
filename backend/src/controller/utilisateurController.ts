import { Request, Response } from 'express';
import { UtilisateurDAO } from '../dao/utilisateurDAO';
import { Utilisateur } from '../interface/utilisateur';

export class UtilisateurController {
    public static async all(req: Request, res: Response) {
        const users: Utilisateur[] = await UtilisateurDAO.getAll();
        res.json(users);
    }

    public static async getById(req: Request, res: Response) {
        const id = Number(req.params.id);

        if (Number.isNaN(id)) {
            return res.status(400).json({ error: "Id invalide." });
        }

        const utilisateur: Utilisateur | null = await UtilisateurDAO.getById(id);

        if (!utilisateur) {
            return res.status(404).json({ error: "Utilisateur introuvable." });
        }

        res.json(utilisateur);
    }

    public static async delete(req: Request, res: Response) {
        const id = req.params.id as string;
        await UtilisateurDAO.delete(id);
        res.status(200).json({ message: "Utilisateur supprimé avec succès." });
    }
}