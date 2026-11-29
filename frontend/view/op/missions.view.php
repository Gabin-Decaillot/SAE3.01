<?php
require_once(PATH . "/view/partials/helpers.php");
$titre = "Missions";
$actif = "missions";
$champ = "min-h-11 rounded-[10px] border border-stone-300 bg-white px-3 text-sm font-normal text-ink focus:outline-2 focus:outline-accent";
$label = "flex flex-col gap-1.5 text-[13px] font-medium text-muted";
$n = count($missions);

// Lien d'un chip de statut : on garde les autres critères
$lienStatut = fn(string $s) => "missions.php?" . http_build_query(array_merge($filtres, ["statut" => $s]));
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-col gap-1">
    <h1 class="m-0 text-[26px] font-semibold tracking-tight">Missions</h1>
    <p class="m-0 text-sm text-muted"><?= $n ?> mission<?= $n > 1 ? "s" : "" ?> · cliquez sur une mission pour l’ouvrir</p>
</header>

<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><?= h($erreur) ?></div>
<?php endif; ?>

<form action="missions.php" method="GET" aria-label="Critères de recherche" class="flex flex-col gap-3">
    <input type="hidden" name="statut" value="<?= h($filtres["statut"]) ?>">
    <div class="flex flex-wrap items-end gap-3">
        <label class="<?= $label ?> flex-[2_1_240px]" for="q">Mot-clé
            <input class="<?= $champ ?>" type="search" name="q" id="q" placeholder="Nom ou description de mission" value="<?= h($filtres["q"]) ?>"></label>
        <label class="<?= $label ?> flex-[1_1_160px]" for="drone">Drone
            <select class="<?= $champ ?>" name="drone" id="drone">
                <option value="">Tous les drones</option>
                <?php foreach ($drones as $d): ?>
                    <option value="<?= (int)$d["id_drone"] ?>" <?= (string)$filtres["drone"] === (string)$d["id_drone"] ? "selected" : "" ?>><?= h($d["nom"]) ?></option>
                <?php endforeach; ?>
            </select></label>
        <label class="<?= $label ?> flex-[1_1_150px]" for="du">Du
            <input class="<?= $champ ?>" type="date" name="du" id="du" value="<?= h($filtres["du"]) ?>"></label>
        <label class="<?= $label ?> flex-[1_1_150px]" for="au">Au
            <input class="<?= $champ ?>" type="date" name="au" id="au" value="<?= h($filtres["au"]) ?>"></label>
        <input type="submit" value="Rechercher" class="min-h-11 cursor-pointer rounded-[10px] bg-accent px-4.5 text-sm font-semibold text-white hover:bg-accent-dark">
    </div>
    <div role="group" aria-label="Statut" class="flex flex-wrap gap-1.5">
        <?php foreach ($statuts as $s): $sel = $s === $filtres["statut"]; ?>
            <a href="<?= h($lienStatut($s)) ?>" aria-pressed="<?= $sel ? "true" : "false" ?>"
               class="inline-flex min-h-9 items-center rounded-full border px-3.5 text-[13px] font-medium no-underline <?= $sel ? "border-ink bg-ink text-white" : "border-stone-300 bg-white text-stone-700 hover:bg-stone-50" ?>"><?= $s ?></a>
        <?php endforeach; ?>
    </div>
</form>

<section aria-label="Résultats" class="overflow-hidden rounded-[14px] border border-stone-200 bg-white">
    <?php foreach ($missions as $m): ?>
        <a href="mission.php?id_mission=<?= (int)$m["id_mission"] ?>"
           class="flex flex-wrap items-center gap-x-6 gap-y-2 border-b border-stone-100 px-5 py-4 text-ink no-underline last:border-b-0 hover:bg-stone-50">
            <div class="flex min-w-0 flex-[2_1_220px] flex-col gap-0.5">
                <span class="text-[15px] font-medium"><?= h($m["nom"]) ?></span>
                <span class="text-[13px] text-muted">M-<?= (int)$m["id_mission"] ?> · <?= h($m["drone"]) ?> · <?= h($m["operateur"]) ?></span>
            </div>
            <span class="flex-[1_1_140px] font-mono text-[13px] text-stone-700"><?= formatDate($m["date_prevue"]) ?></span>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= classeStatut($m["statut"]) ?>"><?= h($m["statut"]) ?></span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#A8A29E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
        </a>
    <?php endforeach; ?>
    <?php if ($n === 0): ?>
        <p class="m-0 px-5 py-8 text-center text-sm text-muted">Aucune mission ne correspond à ces critères.</p>
    <?php endif; ?>
</section>
<?php require(PATH . "/view/partials/bottom.php"); ?>
