<?php

/** Classes Tailwind du badge de statut d'une mission. */
function classeStatut(string $statut): string {
    return match (mb_strtolower($statut)) {
        "en cours" => "bg-blue-100 text-blue-700",
        "terminée", "terminee" => "bg-green-100 text-green-800",
        "annulée", "annulee" => "bg-red-100 text-red-800",
        default => "bg-stone-100 text-stone-700",
    };
}

function formatDate(?string $d): string {
    return $d ? date("d/m/y H:i", strtotime($d)) : "—";
}

/** Nombre au format français : 1007,9 */
function formatNombre($v, int $dec = 2): string {
    return rtrim(rtrim(number_format((float)$v, $dec, ",", ""), "0"), ",");
}

function h($s): string {
    return htmlspecialchars((string)$s);
}
