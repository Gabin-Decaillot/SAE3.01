<?php
$modif = ($op === "m");
$titre = $modif ? "Modifier un drone" : "Ajouter un drone";
$actif = "drones";
$val = fn(string $k) => htmlspecialchars((string)($_POST[$k] ?? $drone[$k] ?? ""));
$champ = "min-h-11 rounded-[10px] border border-stone-300 bg-white px-3 text-sm font-normal text-ink focus:outline-2 focus:outline-accent";
$label = "flex flex-col gap-1.5 text-[13px] font-medium text-muted";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-col gap-1">
    <h1 class="m-0 text-[26px] font-semibold tracking-tight"><?= $titre ?></h1>
</header>

<?php if (!empty($msgRetour)): ?>
    <div role="alert" class="rounded-xl bg-red-100 px-4 py-3.5 text-sm text-red-800"><?= htmlspecialchars($msgRetour) ?></div>
<?php endif; ?>

<form action="edit.php?op=<?= $op ?><?= $modif ? "&id_drone=" . urlencode($id_drone) : "" ?>" method="POST"
      class="flex flex-col gap-4 rounded-[14px] border border-stone-200 bg-white p-5">
    <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3.5">
        <label class="<?= $label ?>" for="nom">Nom
            <input class="<?= $champ ?>" type="text" name="nom" id="nom" maxlength="15" required value="<?= $val("nom") ?>"></label>
        <label class="<?= $label ?>" for="modele">Modèle
            <input class="<?= $champ ?>" type="text" name="modele" id="modele" maxlength="15" required value="<?= $val("modele") ?>"></label>
    </div>
    <label class="<?= $label ?>" for="description">Description
        <input class="<?= $champ ?>" type="text" name="description" id="description" maxlength="40" value="<?= $val("description") ?>"></label>
    <div class="flex justify-end gap-2.5">
        <a href="index.php" class="inline-flex min-h-11 items-center rounded-[10px] border border-stone-300 bg-white px-4.5 text-sm font-medium text-ink no-underline hover:bg-stone-50">Annuler</a>
        <input type="submit" name="submit" value="<?= $modif ? "Enregistrer" : "Ajouter" ?>"
               class="min-h-11 cursor-pointer rounded-[10px] bg-accent px-4.5 text-sm font-semibold text-white hover:bg-accent-dark">
    </div>
</form>
<?php require(PATH . "/view/partials/bottom.php"); ?>
