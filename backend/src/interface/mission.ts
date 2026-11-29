import { RowDataPacket } from "mysql2";

export interface MissionNom extends RowDataPacket {
    id_mission: number;
    nom: string;
    description: string;
    date_prevue: string;
    nom_utilisateur: string;
    nom_drone: string;
    code_statut: string;
}

export interface Mission extends RowDataPacket {
    id_mission: number;
    nom: string;
    description: string;
    date_prevue: string;
    id_drone: number;
    id_utilisateur: number;
    code_statut: string;
}