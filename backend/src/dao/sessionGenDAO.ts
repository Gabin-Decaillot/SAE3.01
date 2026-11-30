import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";

export class SessionGenDAO {
    public static async create(date: string, idMission: number, idGen: number): Promise<number> {
        const sql = "INSERT INTO session_generation (date, id_mission, id_identifiant) VALUES (?, ?, ?);";
        const res = await Database.execute<ResultSetHeader>(sql, [date, idMission, idGen]);
        return res.insertId;
    }
}