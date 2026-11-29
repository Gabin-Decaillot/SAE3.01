<?php
// Variables attendues : $user (utilisateur connecté), $titre (string), $actif (clé du menu : users | drones | missions | mesures | graphique)
$actif = $actif ?? "";
$estAdmin = $user->getRole() === Role::ADMIN;
$accueil = URL . "/controller/" . $user->getRole()->value . "/index.php";
$initiales = strtoupper(mb_substr($user->getPrenom(), 0, 1) . mb_substr($user->getNom(), 0, 1));
$lien = fn(string $cle, string $href, string $label) =>
    '<a href="' . $href . '" class="flex min-h-9.5 items-center rounded-lg px-3 text-sm no-underline '
    . ($actif === $cle ? 'bg-accent-soft font-semibold text-accent' : 'text-stone-700 hover:bg-stone-100')
    . '">' . $label . '</a>';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vol-Tige · <?= htmlspecialchars($titre) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="<?= URL ?>/assets/css/style.css">
</head>
<body class="m-0 flex min-h-screen flex-wrap bg-page font-sans text-ink">
    <nav aria-label="Navigation principale" class="flex min-h-full flex-[1_1_248px] flex-col gap-6 border-r border-stone-200 bg-white px-3 py-5 md:max-w-65">
        <a href="<?= $accueil ?>" class="flex items-center gap-2.5 px-2.5 text-ink no-underline">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#87513E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8 8l2.2 2.2M16 8l-2.2 2.2M8 16l2.2-2.2M16 16l-2.2-2.2"/><rect x="10" y="10" width="4" height="4" rx="1"/></svg>
            <span class="text-lg font-semibold tracking-tight">Vol-Tige</span>
        </a>
        <div class="flex flex-col gap-0.5">
            <?php if ($estAdmin): ?>
                <p class="m-0 mb-1.5 px-2.5 text-[11px] font-semibold uppercase tracking-wider text-muted">Administration</p>
                <?= $lien("users", URL . "/controller/admin/users/index.php", "Utilisateurs") ?>
                <?= $lien("drones", URL . "/controller/admin/drones/index.php", "Drones") ?>
                <?= $lien("missions", URL . "/controller/admin/missions/index.php", "Missions") ?>
            <?php else: ?>
                <p class="m-0 mb-1.5 px-2.5 text-[11px] font-semibold uppercase tracking-wider text-muted">Espace opérateur</p>
                <?= $lien("missions", URL . "/controller/op/missions.php", "Missions") ?>
                <?= $lien("mesures", URL . "/controller/op/mesures.php", "Dernières mesures") ?>
                <?= $lien("graphique", URL . "/controller/op/graphique.php", "Graphique") ?>
            <?php endif; ?>
        </div>
        <div class="mt-auto flex items-center gap-2.5 border-t border-stone-200 p-2.5">
            <span aria-hidden="true" class="flex size-8 items-center justify-center rounded-full bg-accent-soft text-[13px] font-semibold text-accent"><?= htmlspecialchars($initiales) ?></span>
            <div class="flex min-w-0 flex-1 flex-col">
                <span class="text-[13px] font-medium"><?= htmlspecialchars($user->getPrenom() . " " . $user->getNom()) ?></span>
                <span class="text-xs text-muted"><?= $estAdmin ? "Administrateur" : "Opérateur" ?></span>
            </div>
            <a href="<?= URL ?>/controller/auth/logout.php" aria-label="Se déconnecter" class="flex size-9 items-center justify-center rounded-lg text-muted hover:bg-stone-100">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/></svg>
            </a>
        </div>
    </nav>
    <main class="flex min-w-0 max-w-275 flex-[999_1_560px] flex-col gap-5 px-10 py-8">
