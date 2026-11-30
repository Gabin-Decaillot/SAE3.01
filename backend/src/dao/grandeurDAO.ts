import { Database } from "../config/database";
import { Grandeur } from "../interface/grandeur";

export class GrandeurDAO {
    public static async getCodes(composant: string) {
        const sql = "SELECT id_grandeur, code_grandeur FROM grandeur WHERE code_composant = ?;";
        return await Database.execute<Grandeur[]>(sql, [composant]);
    }
}