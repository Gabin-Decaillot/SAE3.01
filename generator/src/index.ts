import { demarrerSimulation } from "./simulation/simulateur";

async function main(): Promise<void> {
    // try {
    //     await demarrerSimulation(3);
    // }
    // catch (error) {
    //     console.log("La simulation a échoué : " + (error as Error).message);
    //     process.exitCode = 1;
    // }

    await demarrerSimulation(3);
}

main();