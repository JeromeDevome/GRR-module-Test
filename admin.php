<?php
/**
 * Exemple de page d'administration d'un module (lien "Configurer" dans la liste des modules)
 * Incluse par admin/controleurs/admin_module.php (accès déjà limité aux administrateurs généraux)
 * Remplit $d['moduleContenu'], $d['enregistrement'], $d['moduleMessage'], $trad['TitrePage']
 */
if (!function_exists('grr_sql_query') || !isset($d))
	exit;

$trad['TitrePage'] = "Test module";
$testDossier = htmlspecialchars(basename(__DIR__), ENT_QUOTES, 'UTF-8');

// Enregistrement du réglage
if (isset($_POST['action']) && $_POST['action'] == 'enregistrer')
{
	$ok = Settings::set("module_test_reperes", isset($_POST['reperes']) ? "oui" : "non");
	$d['enregistrement'] = $ok ? 1 : 3; // 1 = succès, 3 = erreur
	$d['moduleMessage'] = $ok ? "Configuration enregistrée." : "Erreur lors de l'enregistrement.";
}

// Formulaire
$html  = "<p>Cette page montre qu'un module peut avoir sa propre page d'administration.</p>";
$html .= "<form method='post' action='?p=admin_module&amp;m=".$testDossier."'>";
$html .= "<input type='hidden' name='p' value='admin_module'><input type='hidden' name='m' value='".$testDossier."'><input type='hidden' name='action' value='enregistrer'>";
$html .= "<div class='form-check mb-3'><input class='form-check-input' type='checkbox' id='reperes' name='reperes'".(Settings::get("module_test_reperes") != "non" ? " checked" : "").">";
$html .= "<label class='form-check-label' for='reperes'>Afficher le nom des hooks, surligné en jaune, là où un module peut insérer du HTML</label></div>";
$html .= "<button type='submit' class='btn btn-primary'>Enregistrer</button>";
$html .= "</form>";

$d['moduleContenu'] = $html;
?>
