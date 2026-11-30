import { Request, Response } from "express";
import { MissionDAO } from "../dao/missionDAO";
import { Mission, MissionNom } from "../interface/mission";
import { PrelevementDAO } from "../dao/prelevementDAO";
import { GrandeurDAO } from "../dao/grandeurDAO";
import { Grandeur } from "../interface/grandeur";
import { MesureDAO } from "../dao/mesureDAO";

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
        const { lot, session_id } = req.body;
        const { num_sequence, _, code_composant, mesures } = lot;

        // Créer prélev en BDD en récupérant l'ID
        // Pour chaque valeur, créer une mesure en BDD avec id_prelev et l'id de la grandeur

        console.log(session_id);


        const grandeursCode = new Map<string, number>();
        const grandeurs: Grandeur[] = await GrandeurDAO.getCodes(code_composant);

        for (const g of grandeurs) {
            grandeursCode.set(g.code_grandeur, g.id_grandeur);
        }

        const idPrelev = await PrelevementDAO.create(num_sequence, code_composant, session_id);
        for (const m of mesures) {
            const instant = m["instant_acquisition"];

            const valeurs = Object.entries(m["valeurs"]);

            for (const v of valeurs) {
                console.log(Number(v[1]));
                await MesureDAO.create(Number(v[1]), instant, idPrelev, grandeursCode.get(v[0]) ?? -1);
            }
        }

        return res.status(200).json({});
    }

    public static async delete(req: Request, res: Response) {
        const id = req.params.id as string;
        await MissionDAO.delete(id);
        res.status(200).json({ message: "Mission supprimée avec succès." });
    }
}