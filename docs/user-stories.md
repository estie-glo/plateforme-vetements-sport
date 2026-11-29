# Product Backlog - User stories

**Ticket T18 - Plateforme de vente de vêtements et d'articles de sport**

Auteure : BILOA Lycie (Product Owner) · Relecture : EBODE BIKORO Yvan · Itération 0

## 1. Acteurs

- **Visiteur** : personne non connectée qui consulte le catalogue.
- **Client** : visiteur inscrit et connecté, qui commande et paie.
- **Administrateur** : gère les produits, les stocks et les commandes.

## 2. Priorités et planning

Priorités (MoSCoW) : **Must** = indispensable, **Should** = important, **Could** = souhaitable.

| Lot | Thème | Itération prévue |
| --- | --- | --- |
| L1 | Comptes clients | Itération 1 (21-27 octobre) |
| L2 | Catalogue produits | Itération 1 (21-27 octobre) |
| L3 | Panier et commande | Itération 2 (28 octobre - 3 novembre) |
| L6 | Back-office | Itération 2 (28 octobre - 3 novembre) |
| L4 | Paiement Mobile Money | Itération 3 (4-10 novembre) |
| L5 | Livraison et suivi | Itération 4 (11-17 novembre) |

## 3. User stories par lot

### Lot L1 - Comptes clients

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US01 | En tant que visiteur, je veux créer un compte avec mon nom, mon email et un mot de passe, afin de pouvoir commander. | Must | T01 |
| US02 | En tant que client, je veux me connecter et me déconnecter de façon sécurisée, afin de protéger mon compte. | Must | T02 |
| US03 | En tant que client, je veux réinitialiser mon mot de passe oublié, afin de retrouver l'accès à mon compte. | Should | - |
| US04 | En tant que client, je veux gérer mon profil et mes adresses de livraison, afin de ne pas les ressaisir à chaque commande. | Should | T03 |

**Critère de fin du lot :** Un client crée un compte et se reconnecte.

### Lot L2 - Catalogue produits

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US05 | En tant que visiteur, je veux parcourir les produits par catégorie (maillots, survêtements, chaussures, accessoires), afin de trouver rapidement ce qui m'intéresse. | Must | T05 |
| US06 | En tant que visiteur, je veux ouvrir la fiche d'un produit et choisir sa taille et sa couleur, afin de savoir s'il est disponible dans la variante voulue. | Must | T06 |
| US07 | En tant que visiteur, je veux rechercher un produit et filtrer par prix, taille et sport, afin de réduire ma liste de résultats. | Should | T07 |
| US08 | En tant que visiteur, je veux voir plusieurs photos d'un produit, afin de mieux juger l'article avant de l'acheter. | Could | - |

**Critère de fin du lot :** Un client trouve un produit par catégorie et par taille.

### Lot L3 - Panier et commande

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US09 | En tant que client, je veux ajouter un article à mon panier, afin de regrouper mes achats. | Must | T08 |
| US10 | En tant que client, je veux modifier les quantités ou retirer un article du panier, afin de corriger ma sélection. | Must | T08 |
| US11 | En tant que client, je veux voir un récapitulatif de ma commande (articles, quantités, total) puis la valider, afin de m'assurer que tout est correct avant de payer. | Must | T09 |
| US12 | En tant que client, je veux retrouver mon panier après m'être déconnecté, afin de poursuivre mes achats plus tard. | Could | - |

**Critère de fin du lot :** Une commande est enregistrée avec le bon total.

### Lot L6 - Back-office

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US13 | En tant qu'administrateur, je veux me connecter à un espace dédié, afin d'accéder aux outils de gestion. | Must | T15 |
| US14 | En tant qu'administrateur, je veux ajouter, modifier et supprimer un produit, afin de tenir le catalogue à jour. | Must | T16 |
| US15 | En tant qu'administrateur, je veux gérer les stocks par taille et recevoir une alerte de rupture, afin d'éviter de vendre des articles indisponibles. | Must | T17 |
| US16 | En tant qu'administrateur, je veux consulter les commandes et changer leur statut, afin de les traiter jusqu'à la livraison. | Must | - |
| US17 | En tant qu'administrateur, je veux voir un tableau de bord des ventes, afin de suivre l'activité de la boutique. | Could | - |

**Critère de fin du lot :** L'administrateur ajoute un produit et met à jour son stock.

### Lot L4 - Paiement Mobile Money

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US18 | En tant que client, je veux payer ma commande par Mobile Money (Orange Money ou MTN MoMo), afin de régler en ligne avec un moyen que j'utilise déjà. | Must | T10 |
| US19 | En tant que client, je veux voir une page de confirmation après le paiement, afin d'être sûr que ma commande est bien prise en compte. | Must | T11 |
| US20 | En tant que client, je veux recevoir un reçu de paiement, afin de garder une preuve de mon achat. | Could | - |

**Critère de fin du lot :** Un paiement test est confirmé et la commande passe à « payée ».

### Lot L5 - Livraison et suivi

| ID | User story | Priorité | Ticket |
| --- | --- | --- | --- |
| US21 | En tant que client, je veux choisir ma zone de livraison et voir les frais avant de payer, afin de connaître le coût total. | Must | T12 |
| US22 | En tant que client, je veux suivre le statut de ma commande (payée, préparée, expédiée, livrée), afin de savoir quand elle arrivera. | Must | T13 |
| US23 | En tant que client, je veux être prévenu par email ou SMS à chaque changement de statut, afin de ne pas avoir à consulter le site. | Should | T14 |
| US24 | En tant que client, je veux consulter l'historique de mes commandes, afin de retrouver mes achats passés. | Should | - |

**Critère de fin du lot :** Le client voit le statut de sa commande.

## 4. Récapitulatif

24 user stories : 15 Must, 5 Should et 4 Could. Les priorités sont à valider avec EBODE BIKORO Yvan lors de la relecture.
