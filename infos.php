<?php

$module_nom = "Test module";
$module_description = "Affiche le nom des hooks, surligné en jaune, et montre comment administrer un module.";
$module_version = "1.2.1";
$module_versionBDD = 1; // A incrémenté a chaque modification de BDD
$module_autheur = "JeromeB - DEVOME";
$module_copyright = "<a href='https://boutique.devome.com/'>Licence GPL</a>";
$module_administrable = true;

$module_repertoire = "devome__test_module"; // Nom de dossier = Autheur + __ + nom du module ( un espace = _ ), que des caractere alphanumiric sans accent
$module_ref = "devome__test_module"; // Unique ne doit pas changer pendant la durer de vie du module, la valeur est égal au nom de dossier à la premiere version du module

$module_version_grr_mini = "4.0.1";
$module_version_grr_max = "";

// Vérification des mises à jour : URL https d'un fichier JSON décrivant les versions publiées (voir maj.json).
// Vide = GRR interroge le serveur DEVOME avec $module_ref.
$module_url_maj = "https://github.com/JeromeDevome/GRR-module-Test/releases/latest/download/maj.json";




?>