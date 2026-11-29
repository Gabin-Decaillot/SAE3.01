import { RowDataPacket } from "mysql2";

export interface Generateur extends RowDataPacket {
    id_generateur: number;
    nom: string;
    jeton: string;
    actif: boolean;
    derniere_utilisation: string;
}