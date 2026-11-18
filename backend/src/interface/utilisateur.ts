import { RowDataPacket } from "mysql2";

export interface Utilisateur extends RowDataPacket {
    id_utilisateur: number;
    nom: string;
    prenom: string;
    email: string;
    login: string;
    password_hash: string;
    code_role: string;
    actif: string;
}