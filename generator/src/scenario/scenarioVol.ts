import { PhaseVol } from "../scenario/phaseVol.js";

interface PhaseInterval {
    debut: number,
    fin: number,
    phase: PhaseVol
}

const phases: PhaseInterval[] = [
    { debut: 0, fin: 10, phase: PhaseVol.DECOLLAGE },
    { debut: 10, fin: 40, phase: PhaseVol.MONTEE },
    { debut: 40, fin: 85, phase: PhaseVol.STABLE },
    { debut: 85, fin: 100, phase: PhaseVol.MANOEUVRES },
    { debut: 100, fin: 115, phase: PhaseVol.DESCENTE },
    { debut: 115, fin: 120, phase: PhaseVol.ATTERRISAGE }
]

export function getPhaseVol(tempsMs: number): PhaseVol {
    const tempsS = tempsMs / 1000;
    const interval = phases.find(p => tempsS >= p.debut && tempsS < p.fin);
    return interval?.phase ?? PhaseVol.ATTERRISAGE;
}