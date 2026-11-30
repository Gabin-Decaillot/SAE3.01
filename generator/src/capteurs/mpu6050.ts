import { PhaseVol } from "../scenario/phaseVol";

export interface MPU6050Valeurs {
    accelerationX: number;
    accelerationY: number;
    accelerationZ: number;

    gyroX: number;
    gyroY: number;
    gyroZ: number;
}

function ajouterBruit(valeur: number, amplitude: number): number {
    return valeur + (Math.random() * 2 - 1) * amplitude;
}

export function simulerMPU6050(phase: PhaseVol): MPU6050Valeurs {
    let accelerationX = 0;
    let accelerationY = 0;
    let accelerationZ = 0;

    let gyroX = 0;
    let gyroY = 0;
    let gyroZ = 0;

    switch (phase) {
        case PhaseVol.DECOLLAGE:
            accelerationZ = 11;
            break;

        case PhaseVol.MONTEE:
            accelerationX = 0.5;
            accelerationY = 0.3;
            accelerationZ = 10.5;
            break;

        case PhaseVol.STABLE:
            accelerationX = 0.3;
            accelerationY = 0.3;
            accelerationZ = 0.3;
            break;

        case PhaseVol.MANOEUVRES:
            accelerationX = 1.5;
            accelerationY = 1;
            accelerationZ = 0.3;

            gyroX = 5;
            gyroY = 8;
            gyroZ = 3;
            break;

        case PhaseVol.DESCENTE:
            accelerationZ = 9.5;
            accelerationX = 0.3;
            break;

        case PhaseVol.ATTERRISAGE:
            accelerationZ = 1;
            break;
    }

    return {
        accelerationX: Number(ajouterBruit(accelerationX, 0.15).toFixed(3)),
        accelerationY: Number(ajouterBruit(accelerationY, 0.15).toFixed(3)),
        accelerationZ: Number(ajouterBruit(accelerationZ, 0.15).toFixed(3)),

        gyroX: Math.abs(Number(ajouterBruit(gyroX, 0.5).toFixed(3))),
        gyroY: Math.abs(Number(ajouterBruit(gyroY, 0.5).toFixed(3))),
        gyroZ: Math.abs(Number(ajouterBruit(gyroZ, 0.5).toFixed(3))),
    }
}