import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";

export class MesureDAO {
    public static async create(valeur: number, instant_acquisition: string, id_prelevement: number, id_grandeur: number): Promise<number> {
        const sql = "INSERT INTO mesure (valeur, instant_acquisition, id_prelevement, id_grandeur) VALUES (?, ?, ?, ?);";
        const res = await Database.execute<ResultSetHeader>(sql, [valeur, instant_acquisition, id_prelevement, id_grandeur]);
        return res.insertId;
    }
}