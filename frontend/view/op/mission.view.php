<?php
require_once(PATH . "/view/partials/helpers.php");
$titre = "Détail de mission";
$actif = "missions";
$enCours = $mission["statut"] === "En cours";
$gen = $mission["generateur"] ?? null;        // ["actif" => bool, "sequence" => int, "t" => secondes écoulées]
$t = (int)($gen["t"] ?? 0);
$genActif = !empty($gen["actif"]);

// Phases de la séquence de référence (durées en secondes, total 120 s)
$phases = [["Décollage", 10], ["Montée", 20], ["Vol stabilisé · manœuvres", 50], ["Descente", 20], ["Atterrissage", 10]];
$debut = 0;
$barres = [];
foreach ($phases as [$nom, $duree]) {
    $fin = $debut + $duree;
    $barres[] = [$nom, $duree, !$genActif ? "bg-stone-200" : ($t >= $fin ? "bg-accent" : ($t >= $debut ? "bg-[#D6B8A8]" : "bg-stone-200"))];
    $debut = $fin;
}
$duree = (int)($mission["duree_reference"] ?? 120);
$info = "flex flex-col gap-1";
$carte = "flex flex-col gap-3 rounded-[14px] border border-stone-200 bg-white p-5";
require(PATH . "/view/partials/top.php");
?>
<nav aria-label="Fil d’Ariane" class="text-[13px] text-muted"><a href="missions.php" class="text-accent hover:text-accent-dark">Missions</a> / M-<?= (int)$mission["id_mission"] ?></nav>

<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><?= h($erreur) ?></div>
<?php endif; ?>

<header class="flex flex-wrap items-start justify-between gap-4">
    <div class="flex flex-col gap-2">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="m-0 text-[26px] font-semibold tracking-tight"><?= h($mission["nom"]) ?></h1>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= classeStatut($mission["statut"]) ?>"><?= h($mission["statut"]) ?></span>
        </div>
        <p class="m-0 max-w-[60ch] text-sm leading-normal text-muted"><?= h($mission["description"]) ?></p>
    </div>
    <?php if (in_array($mission["statut"], ["Terminée", "Annulée"], true)): ?>
        <span class="text-sm text-muted">Mission <?= mb_strtolower($mission["statut"]) ?></span>
    <?php else: ?>
        <form action="mission.php?id_mission=<?= (int)$mission["id_mission"] ?>" method="POST">
            <input type="hidden" name="action" value="<?= $enCours ? "stop" : "start" ?>">
            <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-[10px] border-0 px-5 text-sm font-semibold text-white <?= $enCours ? "bg-red-700 hover:bg-red-800" : "bg-accent hover:bg-accent-dark" ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><?= $enCours ? '<rect x="6" y="6" width="12" height="12" rx="2" fill="currentColor"/>' : '<path d="M8 5v14l11-7z" fill="currentColor"/>' ?></svg>
                <?= $enCours ? "Arrêter l’acquisition" : "Démarrer l’acquisition" ?>
            </button>
        </form>
    <?php endif; ?>
</header>

<dl class="m-0 grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-4 rounded-[14px] border border-stone-200 bg-white p-5">
    <div class="<?= $info ?>"><dt class="text-[13px] text-muted">Drone</dt><dd class="m-0 text-[15px] font-medium"><?= h($mission["drone"]) ?><?= !empty($mission["modele"]) ? " · " . h($mission["modele"]) : "" ?></dd></div>
    <div class="<?= $info ?>"><dt class="text-[13px] text-muted">Opérateur</dt><dd class="m-0 text-[15px] font-medium"><?= h($mission["operateur"]) ?></dd></div>
    <div class="<?= $info ?>"><dt class="text-[13px] text-muted">Date prévue</dt><dd class="m-0 font-mono text-[15px] font-medium"><?= formatDate($mission["date_prevue"]) ?></dd></div>
    <div class="<?= $info ?>"><dt class="text-[13px] text-muted">Durée de référence</dt><dd class="m-0 font-mono text-[15px] font-medium"><?= $duree ?> s</dd></div>
</dl>

<section class="<?= $carte ?>">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h2 class="m-0 text-base font-semibold">Acquisition simulée</h2>
        <span class="text-[13px] text-muted"><?= $genActif ? "Générateur actif · séquence n°" . (int)($gen["sequence"] ?? 0) . " · t = " . $t . " s" : "Générateur à l’arrêt" ?></span>
    </div>
    <div class="grid gap-0.75" style="grid-template-columns: 10fr 20fr 50fr 20fr 10fr 10fr">
        <?php foreach ($barres as [$nom, $d, $classe]): ?>
            <div class="flex min-w-0 flex-col gap-1.5">
                <div class="h-2 rounded-sm <?= $classe ?>"></div>
                <span class="truncate text-[11px] text-muted"><?= $nom ?></span>
            </div>
        <?php endforeach; ?>
        <div></div>
    </div>
</section>

<div class="flex flex-wrap gap-4">
    <section class="<?= $carte ?> flex-[1_1_300px]">
        <h2 class="m-0 text-base font-semibold">Seuils d’alerte</h2>
        <?php foreach ($mission["seuils"] ?? [] as $s): ?>
            <div class="flex justify-between gap-3 text-sm">
                <span><?= h($s["grandeur"]) ?><?php if (!empty($s["composant"])): ?> <span class="text-muted">(<?= h($s["composant"]) ?>)</span><?php endif; ?></span>
                <span class="font-mono"><?= formatNombre($s["seuil_min"]) ?> à <?= formatNombre($s["seuil_max"]) ?> <?= h($s["unite"]) ?></span>
            </div>
        <?php endforeach; ?>
        <?php if (empty($mission["seuils"])): ?><p class="m-0 text-sm text-muted">Aucun seuil défini pour cette mission.</p><?php endif; ?>
    </section>
    <section class="<?= $carte ?> flex-[1_1_300px] gap-2">
        <h2 class="m-0 mb-1 text-base font-semibold">Consulter</h2>
        <a href="mesures.php?id_mission=<?= (int)$mission["id_mission"] ?>" class="flex min-h-10 items-center justify-between text-sm font-medium text-accent no-underline hover:text-accent-dark">Dernières mesures<span aria-hidden="true">→</span></a>
        <a href="graphique.php?id_mission=<?= (int)$mission["id_mission"] ?>" class="flex min-h-10 items-center justify-between text-sm font-medium text-accent no-underline hover:text-accent-dark">Graphique<span aria-hidden="true">→</span></a>
    </section>
</div>
<?php require(PATH . "/view/partials/bottom.php"); ?>
