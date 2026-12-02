# Manuel utilisateur

## Médecin

1. Se connecter avec son adresse e-mail et son mot de passe.
2. Ouvrir sa messagerie : un code à 6 chiffres est envoyé par mail. Le saisir sur la page « Vérification en deux étapes » dans la minute qui suit. Si le code a expiré ou n'est pas arrivé, cliquer sur **Renvoyer un code**.
3. Ouvrir **Produits** dans le menu.
4. Cliquer sur **Consulter** pour lire l'objectif, les informations et les effets indésirables d'un produit.
5. Si une image a été ajoutée au produit, elle apparaît sur sa fiche.

## Télécharger mes données (tous les comptes)

Le lien **Télécharger mes données** permet d'exercer son droit à la portabilité :

1. Cliquer sur **Oui, générer mon fichier JSON**.
2. Cliquer sur **Télécharger** pour enregistrer le fichier `<numéro>.json`.
3. Pour vérifier que le fichier est intact, calculer son empreinte avec la commande indiquée sur la page (`certutil -hashfile ... SHA256` sous Windows, `sha256sum ...` sous Linux) et la comparer à l'empreinte affichée.

Le fichier contient les informations de votre compte, sans votre mot de passe. Il est supprimé automatiquement du serveur chaque nuit : générez-le de nouveau si besoin.

## Chef de produit

En plus de consulter les produits, le chef peut :

- **Ajouter un produit** puis compléter tous les champs et enregistrer.
- Saisir une référence pour chaque nouveau produit. Une image JPG ou PNG de 2 Mo maximum peut être choisie à la création.
- Ouvrir une fiche et choisir **Modifier** pour changer ses informations ou sélectionner une image de remplacement. Sans nouveau fichier, l'image actuelle est conservée.
- Ouvrir **Statistiques**, choisir éventuellement une date de début et de fin, puis filtrer pour voir les totaux, le classement et l'évolution quotidienne des consultations.
- Ouvrir une fiche et choisir **Supprimer**, puis confirmer pour retirer le produit du catalogue.

Chaque création, modification et suppression est inscrite dans le journal.

## Administrateur

Le lien **Administration** donne accès à :

- l'activation ou l'arrêt du mode maintenance ;
- aux statistiques de consultation, filtrables par période ;
- aux opérations sur les produits, avec le compte, l'adresse IP et la date. Le journal peut être filtré par compte, action et période.

Pendant la maintenance, les médecins et chefs voient un message d'indisponibilité. L'administrateur peut encore se connecter pour remettre le site en service.

## Déconnexion

Utiliser le lien **Déconnexion** dans le menu. Ne jamais communiquer son mot de passe ni son code de connexion à un autre utilisateur.
