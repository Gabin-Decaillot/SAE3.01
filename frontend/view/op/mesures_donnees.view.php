<?php
require_once(PATH . "/view/partials/helpers.php");
$arretee = $acquisition !== null && empty($acquisition["active"]);
?>
<?php if (!empty($erreur)): ?>
    <div role="alert" class="rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900"><?= h($erreur) ?></div>
<?php endif; ?>

<?php if ($arretee): ?>
    <div role="status" class="flex items-start gap-3 rounded-xl bg-amber-100 px-4 py-3.5 text-sm text-amber-900">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-none"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        <span><strong class="font-semibold">Données anciennes.</strong>
            <?= !empty($acquisition["derniere"]) ? "L’acquisition est arrêtée depuis " . date("H:i:s", strtotime($acquisition["derniere"])) . "." : "L’acquisition est arrêtée." ?>
            Les valeurs ci-dessous ne sont plus mises à jour.</span>
    </div>
<?php endif; ?>

<section class="overflow-x-auto rounded-[14px] border border-stone-200 bg-white">
    <table class="w-full min-w-180 border-collapse text-sm <?= $arretee ? "opacity-60" : "" ?>">
        <thead>
            <tr class="bg-page text-left text-xs text-muted">
                <th class="px-5 py-3 font-medium">Grandeur</th>
                <th class="text-right font-medium">Valeur</th>
                <th class="pl-2 font-medium">Unité</th>
                <th class="font-medium">Composant</th>
                <th class="font-medium">Instant d’acquisition</th>
                <th class="pr-5 text-right font-medium">Séq.</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($mesures as $r):
            $hors = ($r["seuil_min"] ?? null) !== null && ($r["valeur"] < $r["seuil_min"] || $r["valeur"] > $r["seuil_max"]); ?>
            <tr class="border-t border-stone-100">
                <td class="px-5 py-3"><?= h($r["grandeur"]) ?><?php if (!empty($r["calculee"])): ?><span class="ml-2 rounded-full bg-stone-100 px-2 py-0.5 text-[11px] font-semibold text-muted">calculée</span><?php endif; ?></td>
                <td class="text-right font-mono <?= $hors ? "font-semibold text-red-700" : "" ?>"><?= formatNombre($r["valeur"]) ?></td>
                <td class="pl-2 text-muted"><?= h($r["unite"]) ?></td>
                <td class="text-muted"><?= h($r["composant"] ?? "") ?></td>
                <td class="font-mono text-stone-700"><?= date("H:i:s", strtotime($r["instant_acquisition"])) ?></td>
                <td class="pr-5 text-right font-mono text-muted"><?= (int)$r["num_sequence"] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$mesures): ?>
            <tr><td colspan="6" class="px-5 py-8 text-center text-muted">Aucune mesure pour cette mission.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<p class="m-0 text-[13px] text-muted">En rouge : valeur hors des seuils d’alerte de la mission. L’altitude est calculée à partir de la pression (hypothèse : 1013,25 hPa au niveau de la mer).</p>
