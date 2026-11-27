export interface Mesure<T> {
    num_sequence: number;
    instant_acquisition: string;
    valeurs: T;
}

export interface LotMesures<T> {
    id_mission: number;
    code_composant: "BME280" | "MPU6050";
    mesures: Mesure<T>[];
}

export function creerMesure<T>(numSequence: number, valeurs: T): Mesure<T> {
    return {
        num_sequence: numSequence,
        instant_acquisition: new Date().toISOString(),
        valeurs
    };
}

export function creerLot<T>(idMission: number, composant: "BME280" | "MPU6050", mesures: Mesure<T>[]): LotMesures<T> {
    return {
        id_mission: idMission,
        code_composant: composant,
        mesures: mesures
    }
}
