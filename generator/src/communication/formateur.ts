export interface Mesure<T> {
    instant_acquisition: string;
    valeurs: T;
}

export interface LotMesures<T> {
    id_mission: number;
    num_sequence: number;
    code_composant: "BME280" | "MPU6050";
    mesures: Mesure<T>[];
}

export function creerMesure<T>(valeurs: T): Mesure<T> {
    return {
        instant_acquisition: new Date().toISOString(),
        valeurs
    };
}

export function creerLot<T>(numSequence: number, idMission: number, composant: "BME280" | "MPU6050", mesures: Mesure<T>[]): LotMesures<T> {
    return {
        num_sequence: numSequence,
        id_mission: idMission,
        code_composant: composant,
        mesures: mesures
    }
}
