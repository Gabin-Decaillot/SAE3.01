<?php
// Sélecteur de mission (GET). Attend $missions, $id_mission.
?>
<form method="GET" class="flex flex-col gap-1.5 text-[13px] font-medium text-muted">
    <label for="id_mission">Mission</label>
    <select name="id_mission" id="id_mission" onchange="this.form.submit()"
            class="min-h-11 min-w-65 rounded-[10px] border border-stone-300 bg-white px-3 text-sm font-normal text-ink">
        <?php foreach ($missions as $m): ?>
            <option value="<?= (int)$m["id_mission"] ?>" <?= (int)$m["id_mission"] === (int)$id_mission ? "selected" : "" ?>>M-<?= (int)$m["id_mission"] ?> · <?= htmlspecialchars($m["nom"]) ?></option>
        <?php endforeach; ?>
    </select>
    <noscript><input type="submit" value="Afficher"></noscript>
</form>
