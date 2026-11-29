import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";
import { Utilisateur } from "../interface/utilisateur";
import { Generateur } from "../interface/generateur";

export class GenerateurDAO {
    private static select: string = "SELECT id_generateur, nom, jeton, actif, derniere_utilisation FROM identifiant_generateur";

    public static async getByLogin(login: string): Promise<Generateur | null> {
        return Database.executeOne<Generateur>(this.select + " WHERE nom = ? AND actif=1;", [login]);
    }
}