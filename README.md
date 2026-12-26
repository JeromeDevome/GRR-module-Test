# Module Test pour GRR

Module de démonstration pour [GRR](https://github.com/JeromeDevome/GRR). Il permet de vérifier que l'import, l'installation et l'activation d'un module externe fonctionnent, montre où un module peut insérer du HTML et comment l'administrer, et peut servir de base pour écrire un module.

## Compatibilité

| Version du module | Versions de GRR | État |
| --- | --- | --- |
| 1.2.0 | 4.0.1 et suivantes (page d'administration : 4.6.9 et suivantes) | Maintenue |
| [1.1.0](https://github.com/JeromeDevome/GRR-module-Test/releases/tag/V1.1.0) | 4.0.1 et suivantes | Remplacée par la 1.2.0 |
| [1.0.0](https://github.com/JeromeDevome/GRR-module-Test/releases/tag/V1.0.0) | 3.3.2 à 3.4.0 | Plus maintenue |

## Installation

1. Télécharger `devome__test_module.zip` depuis la release qui correspond à votre version de GRR (voir le tableau ci-dessus). Ne pas utiliser les archives « Source code » de GitHub : le nom du dossier qu'elles contiennent ne convient pas à GRR.
2. Dans l'administration de GRR, ouvrir la page « Modules » (réservée aux administrateurs généraux) et importer le fichier ZIP.
3. Dans la liste des modules externes, cliquer sur « Installer », puis activer le module.

Si le formulaire d'import n'apparaît pas, vérifier que `$gc_upload_Module` vaut `1` dans la configuration de GRR. Les dossiers `temp/` et `personnalisation/modules/` doivent être accessibles en écriture.

Il est aussi possible de décompresser l'archive directement dans `personnalisation/modules/`, puis de reprendre à l'étape 3.

## Vérification

- Dans la liste des modules externes, « Test module » apparaît comme activé.
- Le nom de chaque hook apparaît surligné en jaune à l'endroit où il insère du HTML :

| Hook | Emplacement |
| --- | --- |
| `hookLienConnexion1` | Page de connexion |
| `hookLienConnexion2` | En-tête, visiteur non connecté (sauf avec le SSO CAS) |
| `hookLienConnexion3` | En-tête, utilisateur connecté |
| `hookEditRoom1` | Administration, page de modification d'une ressource |
| `hookHeader1`, `hookHeader2`, `hookPlanning1` | Appelés par GRR 4.6.9, mais aucun gabarit n'affiche leur contenu |

- Avec GRR 4.6.9 et suivantes, le lien « Configurer » de la liste des modules ouvre la page d'administration du module, qui permet de masquer ces repères.

Les hooks `vocab`, `hookReservation` et `hookTachesAuto` n'insèrent pas de HTML. Ce module est un outil de démonstration : les repères sont visibles par tous les utilisateurs tant qu'il est actif.

## Contenu

| Fichier | Rôle |
| --- | --- |
| `infos.php` | Nom, description, version, auteur et versions de GRR prévues |
| `installation.php` | Classe `Module` : enregistre le module dans la table `_modulesext` à l'installation |
| `controleur.php` | Code appelé par GRR à chaque point d'accroche ; affiche le nom des hooks HTML |
| `admin.php` | Page d'administration du module |

## Changelog

### 1.2.0

- Le nom de chaque hook HTML est affiché, surligné en jaune, à l'endroit où il insère du contenu. Il remplace le texte « Test Module ! ».
- Nouvelle page d'administration, qui permet de masquer ces repères (GRR 4.6.9 et suivantes).
- Sécurité : blocage de l'appel direct de `controleur.php`.

### 1.1.0

- Compatibilité avec GRR 4 (4.0.1 et suivantes) : le module transmet son contenu à GRR par `$CtnHook` au lieu de l'afficher directement. **Cette version ne prend plus en charge GRR 3.**

### 1.0.0

- Première version, pour GRR 3.3.2 à 3.4.0.

## Lien

[Fiche du module sur le site de GRR](https://site.devome.com/fr/modules-grr/720-test)

## Licence

GNU GPL v3, voir le fichier [LICENSE](LICENSE).
