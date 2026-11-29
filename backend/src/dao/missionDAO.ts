import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";
import { Mission, MissionNom } from "../interface/mission";

export class MissionDAO {
    private static select: string = "SELECT id_mission, nom, description, date_prevue, id_drone, id_utilisateur, code_statut FROM mission";

    public static async create(nom: string, description: string, date_prevue: string, id_utilisateur: number, id_drone: number, code_statut: string): Promise<void> {
        const sql = "INSERT INTO mission (nom, description, date_prevue, id_utilisateur, id_drone, code_statut) VALUES (?, ?, ?, ?, ?, ?);";
        await Database.execute<ResultSetHeader>(sql, [nom, description, date_prevue, id_utilisateur, id_drone, code_statut]);
    }

    public static async getAll(): Promise<Mission[]> {
        return Database.execute<Mission[]>(this.select);
    }

    public static async getAllNom(): Promise<MissionNom[]> {
        return Database.execute<MissionNom[]>("SELECT m.id_mission, m.nom, m.description, m.date_prevue, d.nom as nom_drone, CONCAT(u.nom, ' ', u.prenom) as nom_utilisateur, m.code_statut FROM mission m JOIN drone d ON m.id_drone=d.id_drone JOIN utilisateur u ON m.id_utilisateur=u.id_utilisateur;");
    }

    public static async getById(id: number): Promise<Mission | null> {
        return Database.executeOne<Mission>(this.select + " WHERE id_mission = ?;", [id]);
    }

    public static async getByDrone(id: number): Promise<Mission[]> {
        const sql = this.select + " WHERE id_drone = ?;";
        return Database.execute<Mission[]>(sql, [id]);
    }

    public static async update(id_mission: string, nom: string, description: string, date_prevue: string, id_utilisateur: number, id_drone: number, code_statut: string): Promise<void> {
        const sql = "UPDATE mission SET nom = ?, description = ?, date_prevue = ?, id_utilisateur = ?, id_drone = ?, code_statut = ? WHERE id_mission = ?;";
        await Database.execute<ResultSetHeader>(sql, [nom, description, date_prevue, id_utilisateur, id_drone, code_statut, id_mission]);
    }

    public static async delete(id: string): Promise<void> {
        const sql = "DELETE FROM mission WHERE id_mission = ?;";
        await Database.execute<ResultSetHeader>(sql, [id]);
    }
}