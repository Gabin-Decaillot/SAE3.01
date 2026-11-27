import { getPhaseVol } from "../scenario/scenarioVol";
import { simulerBME280, BME280Valeurs } from "../capteurs/bme280";
import { simulerMPU6050, MPU6050Valeurs } from "../capteurs/mpu6050";
import { Sequence } from "./sequence";
import { creerMesure, creerLot, Mesure } from "../communication/formateur";
import { envoyerPrelevement } from "../communication/apiClient";

function sleep(ms: number): Promise<void> {
    return new Promise(r => setTimeout(r, ms));
}

export async function demarrerSimulation(): Promise<void> {
    const startTime = Date.now();
    const sequence = new Sequence();

    let prochaineAcquisBME = 0;
    let prochaineAcquisMPU = 0;

    let prochaineTransmiBME = Number(process.env.PERIODE_TRANSMISSION_BME);
    let prochaineTransmiMPU = Number(process.env.PERIODE_TRANSMISSION_MPU);

    const queueBME: Mesure<BME280Valeurs>[] = [];
    const queueMPU: Mesure<MPU6050Valeurs>[] = [];

    console.log("========== DEBUT DE LA SIMULATION ==========");
    console.log("Durée de la mission : ", process.env.DUREE_MISSION, "ms");


    while (Date.now() - startTime < Number(process.env.DUREE_MISSION)) {
        const tempsEcoule = Date.now() - startTime;
        console.log("Temps = ", tempsEcoule);

        const phase = getPhaseVol(tempsEcoule);

        if (tempsEcoule >= prochaineAcquisBME) {
            const BmeMesure = creerMesure(sequence.next("MPU6050"), simulerBME280(phase));
            queueBME.push(BmeMesure);
            prochaineAcquisBME += Number(process.env.PERIODE_ACQUISITION_BME);
        }

        if (tempsEcoule >= prochaineAcquisMPU) {
            const MpuMesure = creerMesure(sequence.next("BME280"), simulerMPU6050(phase));
            queueMPU.push(MpuMesure);
            prochaineAcquisMPU += Number(process.env.PERIODE_ACQUISITION_MPU);
        }

        if (tempsEcoule >= prochaineTransmiBME && queueBME.length > 0) {
            const prelev = creerLot<BME280Valeurs>(Number(process.env.ID_MISSION), "BME280", queueBME);
            await envoyerPrelevement(prelev);
            prochaineTransmiBME += Number(process.env.PERIODE_TRANSMISSION_BME);
        }

        if (tempsEcoule >= prochaineTransmiMPU && queueMPU.length > 0) {
            const prelev = creerLot<MPU6050Valeurs>(Number(process.env.ID_MISSION), "MPU6050", queueMPU);
            await envoyerPrelevement(prelev);
            prochaineTransmiMPU += Number(process.env.PERIODE_TRANSMISSION_MPU);
        }

        await sleep(10);
    }

    if (queueBME.length > 0) {
        await envoyerPrelevement(creerLot(Number(process.env.ID_MISSION), "BME280", queueBME));
    }
    if (queueMPU.length > 0) {
        await envoyerPrelevement(creerLot(Number(process.env.ID_MISSION), "MPU6050", queueMPU));
    }

    console.log("========== FIN DE LA SIMULATION ==========");

}