import { RowDataPacket } from "mysql2";

export interface Drone extends RowDataPacket {
    id_drone: number;
    nom: string;
    modele: string;
    description: string;
}