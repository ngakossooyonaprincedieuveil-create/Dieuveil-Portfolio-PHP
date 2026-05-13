<?php
function champ_requis(String $valeur): bool {
    return !empty(trim($valeur));
}

function nettoyer(String $valeur): String {
    return htmlspecialchars(trim($valeur));
}
?>