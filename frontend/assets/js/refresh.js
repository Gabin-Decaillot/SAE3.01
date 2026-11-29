// Rafraîchit la zone #donnees toutes les 2 s en rechargeant la page avec ?partial=1.
// Un bouton [data-refresh-toggle] permet de mettre l'actualisation en pause.
(function () {
    var zone = document.getElementById("donnees");
    if (!zone) return;

    var bouton = document.querySelector("[data-refresh-toggle]");
    var pause = false;

    function maj() {
        if (pause || document.hidden) return;
        var url = new URL(window.location.href);
        url.searchParams.set("partial", "1");
        fetch(url, { credentials: "same-origin" })
            .then(function (r) { return r.ok ? r.text() : null; })
            .then(function (html) { if (html !== null) zone.innerHTML = html; })
            .catch(function () { /* on réessaie au prochain tour */ });
    }

    if (bouton) {
        bouton.addEventListener("click", function () {
            pause = !pause;
            bouton.querySelector("[data-dot]").className = "size-2 rounded-full " + (pause ? "bg-stone-400" : "bg-green-600");
            bouton.querySelector("[data-label]").textContent = pause ? "Actualisation en pause" : "Actualisation auto · 2 s";
        });
    }

    setInterval(maj, 2000);
})();
