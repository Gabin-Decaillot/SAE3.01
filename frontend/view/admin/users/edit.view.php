<?php
$modif = ($op === "m");
$titre = $modif ? "Modifier un utilisateur" : "Nouvel utilisateur";
$actif = "users";
// Valeur d'un champ : POST (après erreur) sinon valeur existante sinon vide
$val = fn(string $k) => htmlspecialchars((string)($_POST[$k] ?? $utilisateur[$k] ?? ""));
$roleVal = $_POST["role"] ?? $utilisateur["code_role"] ?? "op";
$actifVal = (string)($_POST["actif"] ?? (isset($utilisateur) ? (int)$utilisateur["actif"] : 1));
$champ = "min-h-11 rounded-[10px] border border-stone-300 bg-white px-3 text-sm font-normal text-ink focus:outline-2 focus:outline-accent";
$label = "flex flex-col gap-1.5 text-[13px] font-medium text-muted";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-col gap-1">
    <h1 class="m-0 text-[26px] font-semibold tracking-tight"><?= $titre ?></h1>
    <p class="m-0 text-sm text-muted"><?= $modif ? "Laissez le mot de passe vide pour le conserver." : "Le compte sera créé avec un mot de passe provisoire." ?></p>
</header>

<?php if (!empty($msgRetour)): ?>
    <div role="alert" class="rounded-xl bg-red-100 px-4 py-3.5 text-sm text-red-800"><?= htmlspecialchars($msgRetour) ?></div>
<?php endif; ?>

<form action="edit.php?op=<?= $op ?><?= $modif ? "&id_utilisateur=" . urlencode($id_user) : "" ?>" method="POST"
      class="flex flex-col gap-4 rounded-[14px] border border-stone-200 bg-white p-5">
    <div class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3.5">
        <label class="<?= $label ?>" for="prenom">Prénom
            <input class="<?= $champ ?>" type="text" name="prenom" id="prenom" required value="<?= $val("prenom") ?>"></label>
        <label class="<?= $label ?>" for="nom">Nom
            <input class="<?= $champ ?>" type="text" name="nom" id="nom" required value="<?= $val("nom") ?>"></label>
        <label class="<?= $label ?>" for="email">E-mail
            <input class="<?= $champ ?>" type="email" name="email" id="email" required value="<?= $val("email") ?>"></label>
        <label class="<?= $label ?>" for="login">Identifiant
            <input class="<?= $champ ?>" type="text" name="login" id="login" required autocomplete="off" value="<?= $val("login") ?>"></label>
        <label class="<?= $label ?>" for="password"><?= $modif ? "Nouveau mot de passe" : "Mot de passe provisoire" ?>
            <input class="<?= $champ ?>" type="password" name="password" id="password" autocomplete="new-password" <?= $modif ? "" : "required" ?>></label>
        <label class="<?= $label ?>" for="role">Rôle
            <select class="<?= $champ ?>" name="role" id="role">
                <option value="op" <?= $roleVal === "op" ? "selected" : "" ?>>Opérateur</option>
                <option value="admin" <?= $roleVal === "admin" ? "selected" : "" ?>>Administrateur</option>
            </select></label>
        <label class="<?= $label ?>" for="actif">Statut
            <select class="<?= $champ ?>" name="actif" id="actif">
                <option value="1" <?= $actifVal === "1" ? "selected" : "" ?>>Actif</option>
                <option value="0" <?= $actifVal === "0" ? "selected" : "" ?>>Désactivé</option>
            </select></label>
    </div>
    <div class="flex justify-end gap-2.5">
        <a href="index.php" class="inline-flex min-h-11 items-center rounded-[10px] border border-stone-300 bg-white px-4.5 text-sm font-medium text-ink no-underline hover:bg-stone-50">Annuler</a>
        <input type="submit" name="submit" value="<?= $modif ? "Enregistrer" : "Créer le compte" ?>"
               class="min-h-11 cursor-pointer rounded-[10px] bg-accent px-4.5 text-sm font-semibold text-white hover:bg-accent-dark">
    </div>
</form>
<?php require(PATH . "/view/partials/bottom.php"); ?>
