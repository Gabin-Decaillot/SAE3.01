<?php
$titre = "Administration";
$actif = "";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-col gap-1">
    <h1 class="m-0 text-[26px] font-semibold tracking-tight">Bonjour <?= htmlspecialchars($user->getPrenom()) ?></h1>
    <p class="m-0 text-sm text-muted">Choisissez ce que vous souhaitez gérer.</p>
</header>
<section class="grid grid-cols-[repeat(auto-fill,minmax(260px,1fr))] gap-3">
    <a href="users/index.php" class="rounded-[14px] border border-stone-200 bg-white p-5 text-ink no-underline hover:border-accent">
        <h2 class="m-0 text-base font-semibold">Utilisateurs</h2>
        <p class="m-0 mt-1 text-sm text-muted">Créer des comptes, attribuer un rôle, désactiver un accès</p>
    </a>
    <a href="drones/index.php" class="rounded-[14px] border border-stone-200 bg-white p-5 text-ink no-underline hover:border-accent">
        <h2 class="m-0 text-base font-semibold">Drones</h2>
        <p class="m-0 mt-1 text-sm text-muted">Ajouter, modifier ou supprimer un drone</p>
    </a>
</section>
<?php require(PATH . "/view/partials/bottom.php"); ?>
