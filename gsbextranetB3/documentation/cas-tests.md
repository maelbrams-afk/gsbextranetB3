# Cas de tests

Les tests ci-dessous sont à réaliser sur une base de test, après l'installation ou les migrations SQL. Utiliser un compte médecin, un compte chef de produit et un compte administrateur. Les cas décrivent des actions observables dans le navigateur et peuvent être automatisés avec Selenium WebDriver. Les champs ont des libellés HTML (`Nom`, `Référence`, etc.) et peuvent être repérés par leur label ou leur attribut `name`.

Ne pas exécuter ces scénarios sur la base de production. Les cas T01 à T13 couvrent la consultation et la modification demandées au Sprint 0 ; les autres contrôlent les fonctions du projet.

| ID | Cas testé | Étapes | Résultat attendu |
|---|---|---|---|
| T01 | Consulter la liste des produits | Se connecter comme médecin puis ouvrir « Produits ». | La liste s'affiche sans boutons de gestion. |
| T02 | Consulter un produit | Ouvrir le détail d'une fiche. | Les informations sont visibles et une consultation est enregistrée. |
| T03 | Refuser un produit inexistant | Ouvrir un détail avec un identifiant inconnu. | Un message indique que le produit n'existe pas. |
| T04 | Ajouter un produit | Se connecter comme chef, ouvrir « Ajouter un produit », saisir nom, référence et champs descriptifs, puis enregistrer. | Le produit apparaît dans la liste et une trace « creation » contient le compte et l'adresse IP. |
| T05 | Refuser un formulaire vide | Envoyer le formulaire produit sans nom ou avec des informations manquantes. | Le produit n'est pas enregistré et un message d'erreur s'affiche. |
| T06 | Modifier un produit | Ouvrir une fiche comme chef, choisir « Modifier », changer le nom ou la référence, puis enregistrer. | Les nouvelles valeurs sont visibles et une trace « modification » est ajoutée. |
| T07 | Supprimer un produit | Confirmer la suppression comme chef. | Le produit disparaît du catalogue, son historique reste en base et une trace « suppression » conserve son nom et l'adresse IP. |
| T08 | Refuser une action de gestion au médecin | Tenter d'ouvrir l'ajout ou la modification avec un compte médecin. | L'accès est refusé et aucune donnée n'est modifiée. |
| T09 | Vérifier les statistiques | Consulter la page statistiques comme chef ou administrateur après plusieurs consultations. | Le total, le nombre de médecins distincts et le classement correspondent aux traces. |
| T10 | Refuser l'administration au chef | Ouvrir la page d'administration avec un compte chef. | L'accès est refusé. |
| T11 | Activer la maintenance | Se connecter comme administrateur et activer la maintenance. | Les comptes non administrateurs voient le message de maintenance ; l'administrateur peut encore accéder au site. |
| T12 | Désactiver la maintenance | Se connecter comme administrateur et arrêter la maintenance. | Les pages sont de nouveau accessibles. |
| T13 | Refuser un formulaire sans jeton | Modifier un formulaire POST en retirant `jetonCsrf`. | La requête est refusée et la base n'est pas modifiée. |
| T14 | Vérifier les mots de passe hachés | Créer un compte, puis se connecter avec le mot de passe utilisé. | Le mot de passe fonctionne et la valeur en base est un hash complet. |
| T15 | Vérifier un ancien hash tronqué | Après migration, essayer le mot de passe d'un compte dont le hash était déjà coupé. | La connexion échoue ; le compte nécessite une réinitialisation du mot de passe. |
| T16 | Connexion avec le bon code | Saisir un login et un mot de passe corrects, ouvrir le mail reçu, puis saisir le code dans la minute. | Le médecin arrive sur le sommaire (ou sur la page de maintenance si elle est active et que le compte n'est pas administrateur). |
| T17 | Refuser un mauvais code | Après un login et un mot de passe corrects, saisir un code différent de celui reçu. | Le message « Code incorrect ou expiré » s'affiche et le médecin n'est pas connecté. |
| T18 | Refuser un code expiré | Attendre plus d'une minute avant de saisir le bon code. | Le message « Code incorrect ou expiré » s'affiche. Le lien « Renvoyer un code » envoie un nouveau code valable. |
| T19 | Code à usage unique | Se connecter avec succès, se déconnecter, se reconnecter jusqu'à la page du code, puis saisir l'ancien code. | L'ancien code est refusé ; seul le nouveau code reçu fonctionne. |
| T20 | Pas d'accès avant le deuxième facteur | Saisir un login et un mot de passe corrects, puis, sans saisir le code, ouvrir `index.php?uc=produits`. | Le médecin est renvoyé vers la page de connexion et ne voit aucune donnée. |
| T21 | Générer le fichier de portabilité | Connecté, ouvrir « Télécharger mes données », cliquer sur « Oui, générer mon fichier JSON ». | Le fichier `portabilite/<id>.json` est créé. La page affiche l'algorithme (SHA-256) et l'empreinte. |
| T22 | Annuler la génération | Sur la même page, cliquer sur « Non, annuler ». | Retour à la liste des produits ; aucun fichier n'est créé. |
| T23 | Contenu du fichier JSON | Télécharger puis ouvrir le fichier. | Il contient les colonnes de `medecin` sans l'id, sans le mot de passe haché et sans `codeA2f` / `dateCodeA2f`. |
| T24 | Intégrité du fichier | Calculer l'empreinte du fichier téléchargé (`certutil -hashfile <id>.json SHA256` sous Windows, `sha256sum <id>.json` sous Linux). | L'empreinte est identique à celle affichée sur la page. |
| T25 | Accès direct au dossier refusé | Ouvrir `portabilite/<id>.json` directement dans le navigateur. | Erreur 403 : le fichier n'est pas accessible sans passer par l'application. |
| T26 | Accès sans connexion | Sans être connecté (ou entre le mot de passe et le code 2FA), ouvrir `index.php?uc=portabilite`. | Redirection vers la connexion ; aucune donnée n'est affichée. |
| T27 | Formulaire sans jeton | Retirer `jetonCsrf` du formulaire de génération puis l'envoyer. | La demande est refusée et aucun fichier n'est créé. |
| T28 | Purge nocturne | Générer un fichier, puis lancer `php scripts/purgerPortabilite.php`. | Le fichier `<id>.json` est supprimé, `.htaccess` est conservé et le script affiche le nombre de fichiers supprimés. La tâche planifiée de 4 h donne le même résultat. |
| T29 | Mail impossible à envoyer | Désactiver le serveur de mail puis se connecter avec un bon mot de passe. | Le message « Le code de connexion n'a pas pu être envoyé par mail » s'affiche, le code est effacé et la page de connexion est proposée. |
| T30 | Ajouter une image valide | Dans le formulaire produit du chef, sélectionner une image JPG puis enregistrer. | L'image s'affiche sur la fiche et sa miniature dans le tableau. Refaire le test avec PNG. |
| T31 | Refuser une image invalide | Sélectionner un fichier non-image ou une image dépassant la limite affichée. | Le fichier est refusé avec un message ; le produit et son image précédente restent inchangés. |
| T32 | Remplacer une image | Modifier un produit avec une image existante, choisir un autre fichier PNG et enregistrer. | La nouvelle image s'affiche, l'ancienne n'est plus utilisée et les champs texte restent enregistrés. |
| T33 | Filtrer les statistiques par période | Comme chef, choisir une date de début et de fin couvrant quelques consultations connues. | Le total, le classement et l'évolution correspondent uniquement à cette période. |
| T34 | Rejeter une période invalide | Saisir une date invalide ou une date de début postérieure à la date de fin. | Un message d'erreur est affiché et aucune statistique trompeuse n'est présentée. |
| T35 | Filtrer le journal d'opérations | Comme administrateur, saisir une partie d'un compte, choisir une action et une période, puis filtrer. | Seules les lignes correspondant à tous les critères s'affichent. |
| T36 | Refuser les filtres hors rôle | Comme médecin ou chef, tenter d'ouvrir `index.php?uc=admin`. | L'accès est refusé ; aucun journal n'est affiché. |

## Recette

Pour chaque cas, noter la date, le compte utilisé (sans noter son mot de passe), le résultat observé et « OK » ou « KO ». Si un cas échoue, décrire l'erreur et le corriger avant la démonstration.

| Cas | Résultat | Date | Commentaire |
|---|---|---|---|
| T01 à T36 | À exécuter | | Aucun résultat n'est présumé. Enregistrer ici les résultats réellement observés. |

### Automatisation Selenium

Chaque scénario peut être écrit comme une suite « ouvrir la page → se connecter avec le rôle requis → remplir les champs par leur label → cliquer sur le bouton nommé → vérifier le texte ou la ligne affichée ». Les actions d'écriture doivent être faites dans une base de test dédiée. Le projet ne fournit pas encore de suite Selenium configurée ; les cas sont préparés, mais leur automatisation et leur exécution restent à faire dans un environnement disposant de PHP, d'une base de test et d'un navigateur WebDriver.
