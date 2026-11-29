<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vol-Tige · Connexion</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="m-0 min-h-screen flex items-center justify-center bg-page px-4 py-6 font-sans text-ink">
    <main class="w-full max-w-95 flex flex-col gap-7">
        <div class="flex flex-col items-center gap-3 text-center">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#87513E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8 8l2.2 2.2M16 8l-2.2 2.2M8 16l2.2-2.2M16 16l-2.2-2.2"/><rect x="10" y="10" width="4" height="4" rx="1"/></svg>
            <h1 class="m-0 text-2xl font-semibold tracking-tight">Connexion à Vol-Tige</h1>
            <p class="m-0 text-sm text-muted">Suivi des vols simulés de drones</p>
        </div>

        <?php if (isset($msgRetour) && $msgRetour !== ""): ?>
            <div role="alert" class="rounded-[10px] bg-red-100 px-3.5 py-3 text-sm text-red-800"><?= htmlspecialchars($msgRetour) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="flex flex-col gap-4">
            <label for="login" class="flex flex-col gap-1.5 text-sm font-medium">Identifiant
                <input type="text" name="login" id="login" autocomplete="username"
                       value="<?= isset($_POST["login"]) ? htmlspecialchars($_POST["login"]) : "" ?>"
                       class="min-h-11 rounded-[10px] border border-line bg-white px-3 text-[15px] font-normal text-ink focus:outline-2 focus:outline-accent">
            </label>
            <label for="password" class="flex flex-col gap-1.5 text-sm font-medium">Mot de passe
                <input type="password" name="password" id="password" autocomplete="current-password"
                       class="min-h-11 rounded-[10px] border border-line bg-white px-3 text-[15px] font-normal text-ink focus:outline-2 focus:outline-accent">
            </label>
            <input type="submit" value="Se connecter"
                   class="min-h-11 cursor-pointer rounded-[10px] bg-accent text-[15px] font-semibold text-white hover:bg-accent-dark">
        </form>

        <p class="m-0 text-center text-[13px] text-muted">
            Les comptes sont créés par un administrateur.
        </p>
    </main>
</body>
</html>
