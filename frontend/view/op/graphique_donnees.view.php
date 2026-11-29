<?php
require_once(PATH . "/view/partials/helpers.php");

$points = $serie["points"] ?? [];
$g = $serie["grandeur"] ?? [];
$unite = $g["unite"] ?? "";
$duree = max(1, (int)($serie["duree"] ?? 120));
$sMin = $serie["seuil_min"] ?? null;
$sMax = $serie["seuil_max"] ?? null;

$fmt = fn($v) => formatNombre($v) . " " . $unite;
?>
<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><?= h($erreur) ?></div>
<?php endif; ?>

<?php if (!$points): ?>
    <p class="m-0 py-10 text-center text-sm text-muted">Aucune donnée à afficher pour cette grandeur.</p>
<?php else:
    $valeurs = array_column($points, "valeur");
    $lo = min($valeurs); $hi = max($valeurs);
    foreach ([$sMin, $sMax] as $s) if ($s !== null) { $lo = min($lo, $s); $hi = max($hi, $s); }
    $etendue = ($hi - $lo) ?: 1;
    $y = fn($v) => 260 - (($v - $lo) / $etendue) * 240;
    $x = fn($t) => 64 + min($t, $duree) / $duree * 726;
    $pts = implode(" ", array_map(fn($p) => round($x($p["t"]), 1) . "," . round($y($p["valeur"]), 1), $points));
    $premierX = round($x($points[0]["t"]), 1);
    $dernierX = round($x(end($points)["t"]), 1);
    $derniere = end($points)["valeur"];
?>
<svg viewBox="0 0 800 300" role="img" aria-label="<?= h(($g["libelle"] ?? "") . " de 0 à $duree s, dernière valeur " . $fmt($derniere)) ?>" class="block h-auto w-full">
    <g stroke="#F5F5F4" stroke-width="1"><line x1="64" y1="20" x2="790" y2="20"/><line x1="64" y1="140" x2="790" y2="140"/><line x1="64" y1="260" x2="790" y2="260"/></g>
    <g font-family="JetBrains Mono, monospace" font-size="12" fill="#57534E">
        <text x="0" y="24"><?= h($fmt($hi)) ?></text><text x="0" y="144"><?= h($fmt(($hi + $lo) / 2)) ?></text><text x="0" y="264"><?= h($fmt($lo)) ?></text>
        <text x="64" y="288">0 s</text><text x="412" y="288"><?= round($duree / 2) ?> s</text><text x="756" y="288"><?= $duree ?> s</text>
    </g>
    <?php foreach ([["min", $sMin, 14], ["max", $sMax, -6]] as [$nom, $s, $dy]): if ($s === null) continue; ?>
        <line x1="64" x2="790" y1="<?= round($y($s), 1) ?>" y2="<?= round($y($s), 1) ?>" stroke="#B91C1C" stroke-width="1.5" stroke-dasharray="6 5"/>
        <text x="786" y="<?= round($y($s) + $dy, 1) ?>" text-anchor="end" font-family="Inter, sans-serif" font-size="12" fill="#B91C1C">seuil <?= $nom ?> <?= h($fmt($s)) ?></text>
    <?php endforeach; ?>
    <polygon points="<?= $pts ?> <?= $dernierX ?>,260 <?= $premierX ?>,260" fill="#2563EB" fill-opacity="0.08"/>
    <polyline points="<?= $pts ?>" fill="none" stroke="#2563EB" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
</svg>
<div class="flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-muted">
    <span>Dernière valeur : <strong class="font-mono font-medium text-ink"><?= h($fmt($derniere)) ?></strong></span>
    <?php if (!empty($g["source"])): ?><span>Source : <?= h($g["source"]) ?></span><?php endif; ?>
</div>
<?php endif; ?>
