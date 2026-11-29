<?php
require_once(PATH . "/view/partials/helpers.php");
$titre = "Graphique";
$actif = "graphique";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-wrap items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 text-[26px] font-semibold tracking-tight">Graphique</h1>
        <p class="m-0 text-sm text-muted">Évolution d’une grandeur pendant la mission</p>
    </div>
    <?php require(PATH . "/view/partials/choix_mission.php"); ?>
</header>

<section class="flex flex-col gap-4 rounded-[14px] border border-stone-200 bg-white p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div role="tablist" aria-label="Grandeur affichée" class="flex flex-wrap gap-1.5">
            <?php foreach ($serie["grandeurs"] ?? [] as $g): $sel = (int)$g["id_grandeur"] === $id_grandeur; ?>
                <a role="tab" aria-selected="<?= $sel ? "true" : "false" ?>" href="graphique.php?id_mission=<?= (int)$id_mission ?>&grandeur=<?= (int)$g["id_grandeur"] ?>"
                   class="inline-flex min-h-9 items-center rounded-full border px-3.5 text-[13px] font-medium no-underline <?= $sel ? "border-ink bg-ink text-white" : "border-stone-300 bg-white text-stone-700 hover:bg-stone-50" ?>"><?= h($g["libelle"]) ?></a>
            <?php endforeach; ?>
        </div>
        <button type="button" data-refresh-toggle class="inline-flex min-h-9 cursor-pointer items-center gap-2 rounded-full border border-stone-200 bg-white px-3 text-[13px] font-medium text-stone-700">
            <span data-dot class="size-2 rounded-full bg-green-600"></span><span data-label>Actualisation auto · 2 s</span>
        </button>
    </div>
    <div id="donnees" class="flex flex-col gap-4">
        <?php require(PATH . "/view/op/graphique_donnees.view.php"); ?>
    </div>
</section>
<script src="<?= URL ?>/assets/js/refresh.js"></script>
<?php require(PATH . "/view/partials/bottom.php"); ?>
