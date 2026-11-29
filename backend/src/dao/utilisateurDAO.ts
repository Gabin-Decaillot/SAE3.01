import { ResultSetHeader } from "mysql2";
import { Database } from "../config/database";
import { Utilisateur } from "../interface/utilisateur";

export class UtilisateurDAO {
    private static select: string = "SELECT id_utilisateur, nom, prenom, email, login, password_hash, code_role, actif FROM utilisateur";

    public static async getAll(): Promise<Utilisateur[]> {
        return Database.execute<Utilisateur[]>(this.select);
    }

    public static async getById(id: number): Promise<Utilisateur | null> {
        return Database.executeOne<Utilisateur>(this.select + " WHERE id_utilisateur = ?;", [id]);
    }

    public static async getByLogin(login: string): Promise<Utilisateur | null> {
        return Database.executeOne<Utilisateur>(this.select + " WHERE login = ?;", [login]);
    }

    public static async create(nom: string, prenom: string, email: string, login: string, password_hash: string): Promise<Utilisateur | null> {
        const sql = "INSERT INTO utilisateur (nom, prenom, email, login, password_hash, code_role, actif) VALUES (?, ?, ?, ?, ?, ?, ?);";
        const result = await Database.execute<ResultSetHeader>(sql, [nom, prenom, email, login, password_hash, "op", 1]);
        return UtilisateurDAO.getById(result.insertId);
    }

    public static async update(id_utilisateur: string, nom: string, prenom: string, email: string, login: string, password_hash: string): Promise<void> {
        const sql = "UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, login = ?, password_hash = ? WHERE id_utilisateur = ?;";
        await Database.execute<ResultSetHeader>(sql, [nom, prenom, email, login, password_hash, id_utilisateur]);
    }

    public static async delete(id: string): Promise<void> {
        const sql = "DELETE FROM drone WHERE id_drone = ?";
        await Database.execute<ResultSetHeader>(sql, [id]);
    }
}