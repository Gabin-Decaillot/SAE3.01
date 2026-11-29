<?php
$titre = "Drones";
$actif = "drones";
require(PATH . "/view/partials/top.php");
$n = count($drones);
?>
<header class="flex flex-wrap items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 text-[26px] font-semibold tracking-tight">Drones</h1>
        <p class="m-0 text-sm text-muted"><?= $n ?> drone<?= $n > 1 ? "s" : "" ?> enregistré<?= $n > 1 ? "s" : "" ?></p>
    </div>
    <a href="edit.php?op=a" class="inline-flex min-h-11 items-center gap-2 rounded-[10px] bg-accent px-4.5 text-sm font-semibold text-white no-underline hover:bg-accent-dark hover:text-white">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Ajouter un drone</a>
</header>

<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><strong class="font-semibold">Suppression impossible.</strong> <?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<section class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-3">
    <?php foreach ($drones as $d): ?>
        <article class="flex flex-col gap-2.5 rounded-[14px] border border-stone-200 bg-white px-5 py-4.5">
            <div class="flex items-baseline justify-between gap-2">
                <h2 class="m-0 text-base font-semibold"><?= htmlspecialchars($d["nom"]) ?></h2>
                <span class="text-[13px] text-muted"><?= htmlspecialchars($d["modele"]) ?></span>
            </div>
            <p class="m-0 text-sm leading-normal text-stone-700"><?= htmlspecialchars($d["description"]) ?></p>
            <div class="mt-1 flex gap-1">
                <a href="edit.php?op=m&id_drone=<?= (int)$d["id_drone"] ?>" class="inline-flex min-h-9 items-center rounded-lg bg-stone-100 px-2.5 text-[13px] font-medium text-ink no-underline hover:bg-stone-200">Modifier</a>
                <a href="delete.php?id_drone=<?= (int)$d["id_drone"] ?>" onclick="return confirm('Supprimer ce drone ?')" class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-[13px] font-medium text-red-700 no-underline hover:bg-red-50">Supprimer</a>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php require(PATH . "/view/partials/bottom.php"); ?>
