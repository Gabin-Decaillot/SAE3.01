import { Request, Response } from "express";
import { Drone } from "../interface/drone";
import { DroneDAO } from "../dao/droneDAO";
import jwt from "jsonwebtoken";
import { Utilisateur } from "../interface/utilisateur";

export class DroneController {
    public static async all(req: Request, res: Response) {
        const drones: Drone[] = await DroneDAO.getAll();
        res.json(drones);
    }

    public static async create(req: Request, res: Response) {
        const { nom, modele, description } = req.body;

        if (nom.length === 0 || modele.length === 0 || description.length === 0) {
            res.status(422).json({ error: "Veuillez remplir tous les champs." });
            return;
        }

        DroneDAO.create(nom, modele, description);
        res.json({ message: "Drone ajouté avec succès." });
    }

    public static async getById(req: Request, res: Response) {
        const id = Number(req.params.id);

        if (Number.isNaN(id)) {
            return res.status(400).json({ error: "Id invalide." });
        }

        const drone: Drone | null = await DroneDAO.getById(id);

        if (!drone) {
            return res.status(404).json({ error: "Utilisateur introuvable." });
        }

        res.json({ "drone": drone });
    }

    public static async update(req: Request, res: Response) {
        const id = Number(req.params.id);

        const { nom, modele, description } = req.body;

        if (Number.isNaN(id)) {
            res.status(422).json({ error: "Id invalide." });
            return;
        }

        const drone = await DroneDAO.getById(id);

        if (!drone) {
            return res.status(409).json({ error: "Drone invalide." });
        }

        if (nom.length === 0 || modele.length === 0 || description.length === 0) {
            return res.status(422).json({ error: "Veuillez saisir tous les champs" });
        }

        DroneDAO.update(id, nom, modele, description);

        res.json({ message: "Drone mis à jour avec succès." });
    }

    public static async delete(req: Request, res: Response) {
        const id = req.params.id as string;

        if (await DroneDAO.aMission(Number(id)))
            return res.status(403).json({ error: "Ce drone est assigné à une mission." });

        await DroneDAO.delete(id);
        res.status(200).json({ message: "Drone supprimé avec succès." });
    }
}