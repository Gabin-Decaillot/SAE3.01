<?php
$titre = "Utilisateurs";
$actif = "users";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-wrap items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 text-[26px] font-semibold tracking-tight">Utilisateurs</h1>
        <p class="m-0 text-sm text-muted">Créer des comptes, attribuer un rôle, désactiver un accès</p>
    </div>
    <a href="edit.php?op=a" class="inline-flex min-h-11 items-center gap-2 rounded-[10px] bg-accent px-4.5 text-sm font-semibold text-white no-underline hover:bg-accent-dark hover:text-white">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Nouvel utilisateur</a>
</header>

<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<section class="overflow-x-auto rounded-[14px] border border-stone-200 bg-white">
    <table class="w-full min-w-190 border-collapse text-sm">
        <thead>
            <tr class="bg-page text-left text-xs text-muted">
                <th class="px-5 py-3 font-medium">Nom</th>
                <th class="font-medium">Identifiant</th>
                <th class="font-medium">E-mail</th>
                <th class="font-medium">Rôle</th>
                <th class="font-medium">Statut</th>
                <th class="pr-5"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): $actifU = (bool)$u["actif"]; ?>
            <tr class="border-t border-stone-100 <?= $actifU ? "" : "text-stone-500" ?>">
                <td class="px-5 py-3 font-medium"><?= htmlspecialchars($u["prenom"] . " " . $u["nom"]) ?></td>
                <td class="font-mono text-[13px]"><?= htmlspecialchars($u["login"]) ?></td>
                <td><?= htmlspecialchars($u["email"]) ?></td>
                <td><?= $u["code_role"] === "admin" ? "Administrateur" : "Opérateur" ?></td>
                <td><span class="rounded-full px-2.5 py-0.75 text-xs font-semibold <?= $actifU ? "bg-green-100 text-green-800" : "bg-stone-100 text-muted" ?>"><?= $actifU ? "Actif" : "Désactivé" ?></span></td>
                <td class="whitespace-nowrap pr-5 text-right">
                    <a href="edit.php?op=m&id_utilisateur=<?= (int)$u["id_utilisateur"] ?>" class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-[13px] font-medium text-accent no-underline hover:bg-accent-soft">Modifier</a>
                    <a href="delete.php?id_utilisateur=<?= (int)$u["id_utilisateur"] ?>" onclick="return confirm('Supprimer cet utilisateur ?')" class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-[13px] font-medium text-red-700 no-underline hover:bg-red-50">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require(PATH . "/view/partials/bottom.php"); ?>
