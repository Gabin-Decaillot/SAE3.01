import { ResultSetHeader, RowDataPacket } from "mysql2";
import { Database } from "../config/database";
import { Drone } from "../interface/drone";
import { MissionDAO } from "./missionDAO";

export class DroneDAO {
    private static select: string = "SELECT id_drone, nom, modele, description FROM drone";

    public static async getAll(): Promise<Drone[]> {
        return Database.execute<Drone[]>(this.select + ";");
    }

    public static async create(nom: string, modele: string, description: string): Promise<void> {
        const sql = "INSERT INTO drone (nom, modele, description) VALUES (?, ?, ?);";
        await Database.execute<ResultSetHeader>(sql, [nom, modele, description]);
    }

    public static async getById(id: number): Promise<Drone | null> {
        const sql = this.select + " WHERE id_drone = ?;";
        return Database.executeOne<Drone>(sql, [id]);
    }

    public static async aMission(id: number): Promise<boolean> {
        const missions = await MissionDAO.getByDrone(id);
        return missions.length > 0;
    }

    public static async update(id: number, nom: string, modele: string, description: string): Promise<void> {
        const sql = "UPDATE drone SET nom = ?, modele = ?, description = ? WHERE id_drone = ?;";
        await Database.execute<ResultSetHeader>(sql, [nom, modele, description, id]);
    }

    public static async delete(id: string): Promise<void> {
        const sql = "DELETE FROM drone WHERE id_drone = ?";
        await Database.execute<ResultSetHeader>(sql, [id]);
    }
}