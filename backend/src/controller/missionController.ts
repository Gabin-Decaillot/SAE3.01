import { Request, Response } from "express";
import { MissionDAO } from "../dao/missionDAO";
import { Mission, MissionNom } from "../interface/mission";

export class MissionController {
    public static async all(req: Request, res: Response) {
        const missions: MissionNom[] = await MissionDAO.getAllNom();
        res.json(missions);
    }

    public static async create(req: Request, res: Response) {
        console.log(req.body);

        const { nom, description, date_prevue, id_drone, id_utilisateur, code_statut } = req.body;

        if (nom.length === 0 || description.length === 0 || date_prevue.length === 0 || id_utilisateur.length === 0 || id_drone.length === 0 || code_statut.length === 0) {
            res.status(422).json({ error: "Veuillez remplir tous les champs." });
            return;
        }

        MissionDAO.create(nom, description, date_prevue, id_utilisateur, id_drone, code_statut);
        res.json({ message: "Drone ajouté avec succès." });
    }

    public static async getById(req: Request, res: Response) {
        const id = Number(req.params.id);

        if (Number.isNaN(id)) {
            return res.status(400).json({ error: "Id invalide." });
        }

        const mission: Mission | null = await MissionDAO.getById(id);

        if (!mission) {
            return res.status(404).json({ error: "Mission introuvable." });
        }

        res.json({ "mission": mission });
    }

    public static async update(req: Request, res: Response) {
        const id = Number(req.params.id);

        const { nom, description, date_prevue, id_utilisateur, id_drone, code_statut } = req.body;

        if (Number.isNaN(id)) {
            res.status(422).json({ error: "Id invalide." });
            return;
        }

        const drone = await MissionDAO.getById(id);

        if (!drone) {
            return res.status(409).json({ error: "Drone invalide." });
        }

        if (nom.length === 0 || description.length === 0 || date_prevue.length === 0 || id_utilisateur.length === 0 || id_drone.length === 0 || code_statut.length === 0) {
            return res.status(422).json({ error: "Veuillez saisir tous les champs" });
        }

        MissionDAO.update(id.toString(), nom, description, date_prevue, id_utilisateur, id_drone, code_statut);

        res.json({ message: "Mission mise à jour avec succès." });
    }

    public static async enregistrerMesure(req: Request, res: Response) {
        const { id_mission, code_composant, mesures } = req.body;

        // Créer prélev en BDD en récupérant l'ID
        // Pour chaque valeur, créer une mesure en BDD avec id_prelev et l'id de la grandeur
        console.log(mesures);
        res.json({});
    }

    public static async delete(req: Request, res: Response) {
        const id = req.params.id as string;
        await MissionDAO.delete(id);
        res.status(200).json({ message: "Mission supprimée avec succès." });
    }
}