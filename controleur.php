<?php
// Inclus par Hook::Appel() : $identifiant_hook et $CtnHook sont définis par l'appelant
if (!function_exists('grr_sql_query'))
	exit;

// Hooks qui insèrent du HTML dans une page.
// Les autres (vocab, hookReservation, hookTachesAuto) n'affichent rien : ne rien y écrire.
$testHooksHtml = array('hookHeader1', 'hookHeader2', 'hookPlanning1', 'hookLienConnexion1', 'hookLienConnexion2', 'hookLienConnexion3', 'hookEditRoom1');

// Réglage modifiable dans la page d'administration du module (admin.php), "oui" par défaut
if (in_array($identifiant_hook, $testHooksHtml, true) && Settings::get("module_test_reperes") != "non"){

	// Ce hook remplace le lien "Se connecter" de GRR : on le remet pour ne pas bloquer les visiteurs
	if ($identifiant_hook == "hookLienConnexion2" && $CtnHook[$identifiant_hook] == "")
		$CtnHook[$identifiant_hook] .= '<br /> <a href="app.php?p=login">'.get_vocab("connect").'</a>';

	$CtnHook[$identifiant_hook] .= ' <mark style="background:#ff0;color:#000;font-weight:bold;padding:2px 6px;">'.$identifiant_hook.'</mark> ';
}

?>
