import { PhaseVol } from "../scenario/phaseVol";

export interface BME280Valeurs {
    temperature: number;
    pression: number;
    humidite: number;
}

function ajouterBruit(valeur: number, amplitude: number): number {
    return valeur + (Math.random() * 2 - 1) * amplitude;
}

export function simulerBME280(phase: PhaseVol): BME280Valeurs {
    let temperature = 22;
    let pression = 1013;
    let humidity = 55;

    switch (phase) {
        case PhaseVol.DECOLLAGE:
            temperature = 22;
            pression = 1012;
            break;

        case PhaseVol.MONTEE:
            temperature = 21;
            pression = 1008;
            break;

        case PhaseVol.STABLE:
            temperature = 20.5;
            pression = 1005;
            break;

        case PhaseVol.MANOEUVRES:
            temperature = 20.5;
            pression = 1005;
            break;

        case PhaseVol.DESCENTE:
            temperature = 21;
            pression = 1019;
            break;

        case PhaseVol.ATTERRISAGE:
            temperature = 22;
            pression = 1013;
            break;
    }

    return {
        temperature: Number(ajouterBruit(temperature, 0.2).toFixed(2)),
        pression: Number(ajouterBruit(pression, 0.5).toFixed(2)),
        humidite: Number(ajouterBruit(humidity, 1).toFixed(2))
    }
}