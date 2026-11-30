import { RowDataPacket } from "mysql2";

export interface Grandeur extends RowDataPacket {
    id_grandeur: number;
    code_grandeur: string;
}