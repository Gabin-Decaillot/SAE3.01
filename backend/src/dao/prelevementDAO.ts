import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";

export class PrelevementDAO {
    public static async create(numSequence: number, code_composant: string, id_session: number): Promise<number> {
        const sql = "INSERT INTO prelevement (num_sequence, code_composant, id_session) VALUES (?, ?, ?);";
        const res = await Database.execute<ResultSetHeader>(sql, [numSequence, code_composant, id_session]);
        return res.insertId;
    }
}