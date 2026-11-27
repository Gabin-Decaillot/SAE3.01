export class Sequence {
    private compteurs: Map<string, number> = new Map();

    next(composant: string): number {
        const actuel = this.compteurs.get(composant) ?? 0;
        const next = actuel + 1;

        this.compteurs.set(composant, next);
        return next;
    }

    reset(): void {
        this.compteurs.clear();
    }
}