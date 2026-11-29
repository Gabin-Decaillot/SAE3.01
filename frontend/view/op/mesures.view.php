<?php
require_once(PATH . "/view/partials/helpers.php");
$titre = "Dernières mesures";
$actif = "mesures";
require(PATH . "/view/partials/top.php");
?>
<header class="flex flex-wrap items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="m-0 text-[26px] font-semibold tracking-tight">Dernières mesures</h1>
        <p class="m-0 text-sm text-muted">Les plus récentes en premier · actualisé toutes les 2 s</p>
    </div>
    <?php require(PATH . "/view/partials/choix_mission.php"); ?>
</header>

<div id="donnees" class="flex flex-col gap-5">
    <?php require(PATH . "/view/op/mesures_donnees.view.php"); ?>
</div>
<script src="<?= URL ?>/assets/js/refresh.js"></script>
<?php require(PATH . "/view/partials/bottom.php"); ?>
