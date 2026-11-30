import { RowDataPacket } from "mysql2";

export interface Prelevement extends RowDataPacket {
    id_prelevement: number;
    num_sequence: number;
    instant_acquisition: string;
    id_session: number;
}