# MCD de l'extranet GSB

![MCD de l'extranet GSB](MCD.png)

Le schéma ci-dessus est le modèle conceptuel de données (MCD) : entités (rectangles), associations (ovales) et cardinalités (minimum, maximum). Le schéma SQL de référence est dans [`scriptBDD/gsbextranetStructures.sql`](../scriptBDD/gsbextranetStructures.sql).

## Entités

| Entité (table) | Identifiant | Rôle |
|---|---|---|
| **MEDECIN** (`medecin`) | `id` | Compte de la personne connectée : identité, mail, mot de passe haché, `role` (`medecin`, `chef_produit` ou `admin`), et le code temporaire de la double authentification (`codeA2f`, `dateCodeA2f`). |
| **PRODUIT** (`produit`) | `id` | Fiche produit affichée aux médecins et gérée par les chefs de produit : nom, référence, informations et chemin de l'image. `actif` vaut 0 pour un produit supprimé du catalogue : l'historique est conservé. |
| **VISIOCONFERENCE** (`visioconference`) | `id` | Visioconférence proposée aux médecins. |
| **CONSENTEMENT** (`consentement`) | `id` | Date et version du consentement donné lors de l'inscription. |
| **CONNEXION** (`historiqueconnexion`) | `idMedecin` + `dateDebutLog` | Début et fin de chaque connexion d'un médecin. |
| **CONFIGURATION_SITE** (`configurationSite`) | `id` | État de maintenance du site (une seule ligne, identifiant `1`). |

## Associations

| Association (table) | Entités reliées | Cardinalités | Attributs |
|---|---|---|---|
| **CONSULTER** (`consultation_produit`) | MEDECIN, PRODUIT | un médecin consulte 0 à n produits ; un produit est consulté 0 à n fois | `dateConsultation`, `nomProduit` (copie du nom, pour garder les statistiques si le produit est désactivé) |
| **OPERER** (`journal_operation`) | MEDECIN, PRODUIT | un compte autorisé fait 0 à n opérations ; un produit en subit 0 à n | `action` (création, modification, suppression), `compte` (mail au moment de l'action), `adresseIp`, `dateOperation`, `nomProduit` |
| **S_INSCRIRE** (`medecinvisio`) | MEDECIN, VISIOCONFERENCE | 0,n de chaque côté | `dateInscription` |
| **DONNER** | MEDECIN, CONSENTEMENT | un médecin donne 0 à n consentements ; un consentement appartient à 1 médecin | |
| **SE_CONNECTER** | MEDECIN, CONNEXION | un médecin a 0 à n connexions ; une connexion appartient à 1 médecin | |

## Remarques

- Si un compte médecin est supprimé, les traces de consultation et d'opération restent et leur identifiant de médecin devient vide (`ON DELETE SET NULL`).
- L'image du produit est un fichier JPG ou PNG placé dans `images/produits/`. La table ne conserve que son chemin, pas le fichier binaire.
- Une référence est saisie pour les nouveaux produits. Elle n'est pas unique dans le schéma actuel, car les données existantes ne fournissent pas de règle d'unicité.
- La table `medecinproduit` (médecin, produit, date, heure) est l'ancienne table de consultations présente dans la base d'origine. L'application utilise maintenant `consultation_produit`.
- La table `politiqueVersion` existe dans la base du serveur mais n'est pas décrite par les scripts du dépôt : sa structure est à ajouter ici et dans le script SQL après vérification (`SHOW CREATE TABLE politiqueVersion;`).
- Le droit à la portabilité ne crée pas de table : les fichiers JSON sont stockés dans le dossier `portabilite/` et supprimés chaque nuit.

## Version Mermaid (modèle entité-association)

```mermaid
erDiagram
    MEDECIN ||--o{ CONSULTATION_PRODUIT : consulte
    MEDECIN ||--o{ JOURNAL_OPERATION : realise
    MEDECIN ||--o{ CONSENTEMENT : donne
    MEDECIN ||--o{ HISTORIQUECONNEXION : se_connecte
    MEDECIN ||--o{ MEDECINVISIO : s_inscrit
    VISIOCONFERENCE ||--o{ MEDECINVISIO : concerne
    PRODUIT ||--o{ CONSULTATION_PRODUIT : concerne
    PRODUIT ||--o{ JOURNAL_OPERATION : trace
    MEDECIN {
        int id PK
        string mail
        string motDePasse
        string role
        string codeA2f
        datetime dateCodeA2f
    }
    PRODUIT {
        int id PK
        string nom
        string reference
        string image
        text objectif
        text information
        text effetIndesirable
        boolean actif
    }
    VISIOCONFERENCE {
        int id PK
        string nomVisio
        text objectif
        string url
        date dateVisio
    }
    CONSULTATION_PRODUIT {
        int id PK
        int idMedecin FK
        int idProduit
        string nomProduit
        datetime dateConsultation
    }
    JOURNAL_OPERATION {
        int id PK
        int idMedecin FK
        string compte
        string action
        int idProduit
        string nomProduit
        string adresseIp
        datetime dateOperation
    }
    CONSENTEMENT {
        int id PK
        int idMedecin FK
        date dateConsentement
        int idVersion
    }
    HISTORIQUECONNEXION {
        int idMedecin PK
        datetime dateDebutLog PK
        datetime dateFinLog
    }
    MEDECINVISIO {
        int idMedecin PK
        int idVisio PK
        date dateInscription
    }
    CONFIGURATION_SITE {
        int id PK
        boolean maintenance
    }
```
