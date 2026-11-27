import { demarrerSimulation } from "./simulation/simulateur";

async function main(): Promise<void> {
    try {
        await demarrerSimulation();
    }
    catch (error) {
        console.log("La simulation a échoué : " + (error as Error).message);
        process.exitCode = 1;
    }
}

main();