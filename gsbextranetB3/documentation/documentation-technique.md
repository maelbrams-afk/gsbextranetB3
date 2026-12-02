# Documentation technique

## Technologies

- PHP avec PDO pour les pages et les requêtes SQL.
- MySQL ou MariaDB pour la base `gsbextranet`.
- Bootstrap déjà présent dans le projet pour les formulaires et tableaux.

## Installation et mise à jour

1. Copier le projet dans le dossier du serveur web local.
2. Créer la base `gsbextranet`, puis configurer l'accès avec des variables d'environnement (section « Configuration de la base de données » ci-dessous).
3. Pour une nouvelle base, importer `scriptBDD/gsbextranetStructures.sql`, puis les données nécessaires.
4. Pour une base déjà créée, exécuter **une seule fois** `scriptBDD/upgradeMotDePasse.sql`. Cette migration agrandit la colonne des mots de passe, ajoute le rôle, et crée les tables nécessaires.
5. Après migration, attribuer le rôle administrateur à un compte existant depuis phpMyAdmin. Remplacer l'adresse par celle du compte choisi :

   ```sql
   UPDATE medecin
   SET role = 'admin'
   WHERE mail = 'adresse-administrateur@example.fr';
   ```

6. Pour attribuer un compte de chef de produit :

   ```sql
   UPDATE medecin
   SET role = 'chef_produit'
   WHERE mail = 'adresse-chef@example.fr';
   ```

7. Pour activer la double authentification sur une base déjà créée, exécuter **une seule fois** `scriptBDD/upgradeA2f.sql`. Ce script ajoute `medecin.codeA2f` et `medecin.dateCodeA2f`. Une base créée avec `gsbextranetStructures.sql` contient déjà ces colonnes.
8. Pour ajouter les références et les images aux produits d'une base existante, exécuter **une seule fois** `scriptBDD/upgradeProduitImageReference.sql`. Cette migration ajoute deux colonnes à `produit` sans supprimer de données. Une base neuve créée avec `gsbextranetStructures.sql` les possède déjà : ne lancez pas la migration une deuxième fois.

Les nouveaux comptes créés par le formulaire ont le rôle `medecin`. Les rôles d'administration ne sont pas proposés à l'inscription publique.

Les scripts `upgradeMotDePasse.sql`, `upgradeA2f.sql` et `upgradeProduitImageReference.sql` sont des migrations ponctuelles, à choisir selon l'état de la base. Ne réimportez jamais le schéma principal sur une base qui contient des données : il contient des commandes `DROP TABLE`.

## Configuration de la base de données

Aucun mot de passe n'est écrit dans le code. La classe `PdoGsb` lit des variables d'environnement :

| Variable | Rôle | Valeur par défaut |
|---|---|---|
| `GSB_DB_PASSWORD` | mot de passe de l'utilisateur MySQL (**obligatoire**) | aucune |
| `GSB_DB_USER` | utilisateur MySQL | `gsbextranetAdmin` |
| `GSB_DB_NAME` | nom de la base | `gsbextranet` |
| `GSB_DB_HOST` | serveur MySQL | `localhost` |
| `GSB_DB_PORT` | port MySQL | `3308` |

Sans `GSB_DB_PASSWORD`, la page s'arrête avec l'erreur « La variable GSB_DB_PASSWORD doit être configurée. »

- **Apache sous Linux** : ajouter `export GSB_DB_PASSWORD='...'` à la fin de `/etc/apache2/envvars`, puis `sudo systemctl restart apache2`. Autre possibilité : `SetEnv GSB_DB_PASSWORD "..."` dans la configuration du site Apache. Avec PHP-FPM : `env[GSB_DB_PASSWORD] = '...'` et `clear_env = no` dans le pool, puis redémarrer PHP-FPM.
- **WAMP sous Windows** : `SetEnv GSB_DB_PASSWORD "..."` dans le fichier de configuration du site Apache, puis redémarrer les services.
- Ne jamais enregistrer ce mot de passe dans un fichier envoyé sur Git.

## Connexion et mots de passe

À l'inscription, le mot de passe est enregistré avec `password_hash()`. À la connexion, `password_verify()` compare le mot de passe saisi au hash. La colonne `motDePasse` doit conserver jusqu'à 255 caractères.

Si un ancien hash a déjà été tronqué par la colonne de 30 caractères, l'agrandissement ne peut pas le reconstruire. Le mot de passe de ce compte doit être réinitialisé ou le compte recréé.

## Double authentification par mail (2FA)

La connexion se fait en deux étapes dans `controleurs/c_connexion.php` :

1. `valideConnexion` vérifie le login et le mot de passe (premier facteur). Si c'est correct, le médecin n'est **pas encore connecté** : seuls `$_SESSION['a2f_id']` et `$_SESSION['a2f_mail']` sont renseignés.
2. `saisieCode` génère un code à 6 chiffres (`generateCodeA2f()`), l'enregistre avec la date et l'heure (`enregistreCodeA2f()`), l'envoie par mail (`envoieCodeA2f()`) et affiche `vues/v_saisieCode.php`.
3. `valideCode` vérifie que le code saisi correspond et qu'il a moins d'une minute (`verifieCodeA2f()`). Si c'est bon, le code est effacé (`effaceCodeA2f()`), l'identifiant de session est renouvelé et `connecter()` est appelé. Sinon, le message « Code incorrect ou expiré » s'affiche.

Le code est à usage unique et valable 1 minute. Le délai est calculé par MySQL (`DATE_SUB(NOW(), INTERVAL 1 MINUTE)`).

L'envoi du mail utilise la fonction PHP `mail()`. Sous Windows, `SMTP` et `smtp_port` se règlent dans `php.ini`. Sous Linux, il faut un programme d'envoi installé (par exemple `msmtp`, configuré avec un compte Mailtrap pour les tests) et le chemin `sendmail_path` renseigné dans `php.ini`. Si le mail n'est pas accepté (`mail()` renvoie faux), le code est effacé et le médecin voit « Le code de connexion n'a pas pu être envoyé par mail ».

Les scripts de test sont dans `tests/` : `testEnregistreCodeA2f.php`, `testVerifieCodeA2f.php`, `testEffaceCodeA2f.php`, `testGenerateCodeA2f.php` et `testEnvoieCodeA2f.php`.

## Droit à la portabilité (article 20 du RGPD)

Le lien **Télécharger mes données** mène à `index.php?uc=portabilite` (`controleurs/c_portabilite.php`, `vues/v_portabilite.php`).

1. **Demande** : page de confirmation avec un formulaire protégé par jeton CSRF. Il faut être connecté ; avec la 2FA, cela signifie que le code a été validé.
2. **Génération** (`genererFichierJsonPortabilite()` dans `include/fct.portabilite.inc.php`) : la requête `donneDonneesPortabilite()` lit la table `medecin` avec une liste explicite de colonnes. L'id, le hash du mot de passe et les données 2FA (`codeA2f`, `dateCodeA2f`) ne sont jamais exportés. Le fichier est écrit dans `portabilite/<id>.json`, où l'id vient uniquement de la session. La fonction calcule ensuite l'empreinte du fichier avec SHA-256 (`hash_file`).
3. **Téléchargement** (`action=telecharger`) : le dossier `portabilite/` est interdit en accès direct par son `.htaccess` (Apache doit autoriser `AllowOverride All`). Le contrôleur envoie le fichier avec `readfile()` après avoir vérifié la session.
4. **Intégrité** : la page affiche l'algorithme et l'empreinte. Le médecin recalcule l'empreinte du fichier téléchargé et la compare : si elles diffèrent, le fichier a été modifié ou abîmé pendant le transfert.

### Suppression automatique des fichiers

Le script `scripts/purgerPortabilite.php` (ligne de commande uniquement) utilise deux fonctions : `listeFichiersPortabilite()` va chercher les fichiers `<id>.json` du dossier, et `supprimeFichiersPortabilite()` les supprime. Les autres fichiers, comme `.htaccess`, sont ignorés. Test manuel : `php scripts/purgerPortabilite.php`.

Tâche planifiée chaque nuit à 4 h (adapter les chemins) :

- Linux, avec `sudo crontab -e` : `0 4 * * * /usr/bin/php /var/www/html/projet/gsbextranetB3/scripts/purgerPortabilite.php >> /var/log/gsb-purge.log 2>&1`
- Windows, dans une invite de commandes administrateur : `schtasks /Create /SC DAILY /ST 04:00 /TN "GSB purge portabilite" /TR "C:\wamp64\bin\php\php8.2.0\php.exe C:\wamp64\www\gsbextranetB3\scripts\purgerPortabilite.php"`

Tests : `tests/testGenerePortabilite.php`, `tests/testListeFichiersPortabilite.php` et `tests/testSupprimeFichiersPortabilite.php`.

## Fonctionnement

- `index.php` distribue les pages et vérifie le mode maintenance.
- `controleurs/c_produits.php` applique les droits, valide les formulaires, et enregistre les consultations.
- `include/class.pdogsb.inc.php` contient les requêtes PDO pour les produits, statistiques et journaux.
- Les ajouts, modifications et suppressions et leur journal sont faits dans une même transaction.
- Les nouvelles fiches de produit ont un nom et une référence obligatoires. Les références et images des produits déjà enregistrés restent `NULL` jusqu'à leur modification ; aucune valeur n'est fabriquée pendant la migration.
- Les images acceptées sont des JPG ou PNG valides, de 2 Mo maximum. Le type MIME et le contenu du fichier sont contrôlés côté serveur ; le nom de fichier est généré par l'application et le chemin est stocké dans `produit.image`. Le formulaire permet de garder l'image actuelle si aucun nouveau fichier n'est choisi.
- La suppression désactive le produit au lieu d'effacer la ligne : les consultations et références existantes sont conservées.
- `consultation_produit` permet de compter les consultations. Les statistiques affichées sont le nombre total de consultations, le nombre de médecins distincts et les produits les plus consultés.
- Les statistiques peuvent être limitées par dates et affichent leur évolution par jour.
- `journal_operation` contient le compte, l'opération, le nom du produit, l'adresse IP et la date. La page affiche les 100 opérations les plus récentes.
- La page d'administration permet de filtrer ces opérations par partie du compte, type d'action et période. Les paramètres sont validés puis transmis aux requêtes PDO préparées.
- Les formulaires qui modifient des données utilisent un jeton CSRF stocké en session.
- L'administrateur peut laisser l'accès à la connexion ouvert pendant la maintenance afin de pouvoir arrêter celle-ci.

## Tables ajoutées ou modifiées

- `medecin.role` : `medecin`, `chef_produit` ou `admin`.
- `produit.id` : identifiant auto-incrémenté.
- `produit.actif` : masque les produits supprimés sans effacer leur historique.
- `produit.reference` et `produit.image` : référence saisie pour les nouveaux produits et chemin relatif du JPG/PNG (colonnes ajoutées par `upgradeProduitImageReference.sql` aux bases existantes).
- `consentement` : historique de consentement utilisé à l'inscription.
- `consultation_produit` : consultations et nom du produit au moment de la consultation.
- `journal_operation` : traces des opérations de gestion.
- `configurationSite` : état de maintenance du site.
- `medecin.codeA2f` et `medecin.dateCodeA2f` : code de connexion temporaire et date de sa création (remis à `NULL` après usage).

## Vérification de l'environnement

Le projet nécessite un serveur PHP avec PDO MySQL et Fileinfo, ainsi qu'une base MySQL/MariaDB configurée. Vérifier également que le serveur web peut écrire dans `images/produits/`. Les tests Selenium demandent en plus Selenium WebDriver, un navigateur et une base de test séparée. Ces dépendances et la présence du nuage pédagogique ne peuvent pas être confirmées à partir des seuls fichiers du projet.
