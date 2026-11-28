# Livrable T19 · Critères d'acceptation (Lots L1 à L6)

| Champ | Détail |
| :--- | :--- |
| **Projet** | Plateforme de vente de vêtements et d'articles de sport |
| **Rédigé par** | EBODE BIKORO Yvan Johan Desire, Product Owner |
| **Relecture** | BILOA Lycie, Product Owner ; WANDJI NGUELE Estelle, Scrum Master |
| **Version** | Octobre 2026 · Itération 0 · Version à valider par l'équipe |
| **Documents liés** | Cahier des charges (T21) · User stories (T18) · Schéma de base de données · Choix technologiques |

---

## 1. Objet du document

Ce document fixe, pour chacun des six lots du projet, les conditions que le travail doit remplir pour être accepté par les Product Owners. Un lot n'est déclaré « Terminé » sur Trello que lorsque tous ses critères sont validés lors d'une démonstration.

Les critères portent sur la boutique en ligne classique décrite dans le cahier des charges : un client achète pour lui-même, paie par Mobile Money et suit sa livraison. Ils s'appuient sur le schéma de base de données de Claire et sur la stack proposée par Leroy.

### 1.1 Comment lire un critère

Chaque critère suit le format demandé : **Étant donné** (la situation de départ), **Quand** (l'action de l'utilisateur), **Alors** (le résultat attendu et vérifiable). Chaque ligne se teste en quelques minutes, sans interprétation.

> **Exemple :** Étant donné un panier vide, quand le client tente de valider, alors la validation est bloquée et un message lui indique d'ajouter un article.

### 1.2 Règle de validation

- Le développeur responsable présente son lot et déroule chaque critère devant un Product Owner.
- Un critère non vérifié ou en échec empêche de passer la carte Trello dans « Terminé ».
- Les critères transversaux (section 2) s'appliquent à tous les lots.

---

## 2. Critères transversaux

Ces cinq critères valent pour l'ensemble de la plateforme, en plus de ceux de chaque lot.

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **CT-1** | un utilisateur sur un téléphone (écran d'environ 360 px) | il ouvre n'importe quelle page du site | le contenu s'affiche sans défilement horizontal et les boutons restent utilisables. |
| **CT-2** | un formulaire du site | l'utilisateur envoie des données vides ou invalides | rien n'est enregistré et un message en français indique le champ à corriger. |
| **CT-3** | un utilisateur non connecté | il tente d'ouvrir une page réservée (profil, commandes, administration) | il est redirigé vers la page de connexion. |
| **CT-4** | un mot de passe saisi à l'inscription | il est enregistré en base de données | il est stocké haché (colonne `mot_de_passe_hash`) et n'apparaît jamais en clair. |
| **CT-5** | une fonctionnalité terminée par un développeur | l'équipe passe en revue l'itération | le code est poussé sur GitHub avant la fin de la période et la démonstration se déroule sans erreur. |

---

## 3. Lot L1 – Comptes clients

| Champ | Détail |
| :--- | :--- |
| **Responsable** | DJAOWE Leroy |
| **Calendrier** | Itération 1 |
| **Objectif** | Permettre à un visiteur de créer un compte, de se connecter et de gérer son profil et ses adresses de livraison. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L1-1** | un visiteur sans compte | il remplit le formulaire d'inscription (nom, e-mail, mot de passe d'au moins 8 caractères) et valide | un compte au rôle « client » est créé et le visiteur est connecté. |
| **L1-2** | un compte existe déjà avec l'e-mail saisi | un visiteur tente de s'inscrire avec ce même e-mail | l'inscription est refusée avec le message « Cet e-mail est déjà utilisé ». |
| **L1-3** | un visiteur qui saisit un mot de passe de moins de 8 caractères | il valide l'inscription | elle est refusée et le message indique la longueur minimale. |
| **L1-4** | un client inscrit | il saisit son e-mail et son mot de passe corrects | il est connecté et redirigé vers la page d'accueil. |
| **L1-5** | un client inscrit | il saisit un e-mail ou un mot de passe incorrect | la connexion est refusée avec le message « E-mail ou mot de passe incorrect », sans préciser lequel est faux. |
| **L1-6** | un client connecté sur la page de son profil | il modifie son nom, son prénom ou son téléphone et enregistre | les nouvelles informations sont sauvegardées et affichées à jour. |
| **L1-7** | un client connecté | il ajoute une adresse (destinataire, téléphone, ville, quartier) et la marque comme principale | l'adresse est enregistrée et elle est la seule adresse principale du client. |
| **L1-8** | un client connecté | il clique sur « Se déconnecter » | sa session se termine et les pages réservées ne sont plus accessibles. |

---

## 4. Lot L2 – Catalogue produits

| Champ | Détail |
| :--- | :--- |
| **Responsable** | MAKUETA Claire |
| **Calendrier** | Itération 1 |
| **Objectif** | Permettre à tout visiteur, avec ou sans compte, de parcourir, rechercher et consulter les produits. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L2-1** | des produits publiés répartis en plusieurs catégories | un visiteur (sans compte) ouvre une catégorie | il voit uniquement les produits publiés de cette catégorie, avec leur nom, leur image principale et leur prix en FCFA. |
| **L2-2** | un produit publié | le visiteur ouvre sa fiche | il voit le nom, la description, les images, la marque, le prix et les tailles et couleurs proposées. |
| **L2-3** | une variante (taille et couleur) dont le stock est à 0 | le visiteur consulte la fiche du produit | cette variante est marquée « indisponible » et ne peut pas être sélectionnée. |
| **L2-4** | une variante qui a un prix spécifique | le visiteur la sélectionne sur la fiche | le prix affiché est celui de la variante et non celui du produit. |
| **L2-5** | le champ de recherche du catalogue | le visiteur saisit un mot-clé | la liste affiche les produits dont le nom ou la description contient ce mot, ou le message « Aucun produit trouvé ». |
| **L2-6** | la liste des produits | le visiteur combine des filtres (catégorie, sport, marque, fourchette de prix) | seuls les produits correspondant à tous les filtres s'affichent, et un bouton permet de les réinitialiser. |
| **L2-7** | un produit au statut « brouillon » | un visiteur parcourt ou recherche dans le catalogue | ce produit n'apparaît dans aucun résultat. |

---

## 5. Lot L3 – Panier et commande

| Champ | Détail |
| :--- | :--- |
| **Responsable** | ABESSOLO Jerose |
| **Calendrier** | Itération 2 |
| **Objectif** | Permettre à un client de composer son panier, de vérifier son récapitulatif et de valider une commande. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L3-1** | un client connecté sur la fiche d'un produit en stock | il choisit une taille et une couleur puis clique sur « Ajouter au panier » | la variante est ajoutée au panier ; sans taille choisie, un message l'invite à en sélectionner une. |
| **L3-2** | une variante déjà présente dans le panier | le client l'ajoute de nouveau | la quantité de la ligne augmente, sans créer de doublon. |
| **L3-3** | un panier contenant plusieurs lignes | le client modifie une quantité ou supprime une ligne | le total est recalculé immédiatement. |
| **L3-4** | une variante dont le stock est de 3 unités | le client en demande 5 | la demande est refusée et le message indique le stock disponible. |
| **L3-5** | un client dont le panier n'est pas vide | il se déconnecte puis se reconnecte | il retrouve son panier tel qu'il l'avait laissé. |
| **L3-6** | un panier non vide et une adresse de livraison choisie | le client ouvre le récapitulatif | il voit les articles, les quantités, le sous-total, les frais de livraison et le total à payer. |
| **L3-7** | un récapitulatif correct | le client valide la commande | une commande au numéro unique et au statut « en_attente » est créée, ses lignes conservent le nom, la taille, la couleur et le prix du moment, et le panier est vidé. |
| **L3-8** | un panier vide ou aucune adresse renseignée | le client tente de valider | la validation est bloquée et un message indique quoi faire (ajouter un article ou une adresse). |

---

## 6. Lot L4 – Paiement Mobile Money

| Champ | Détail |
| :--- | :--- |
| **Responsable** | DJAOWE Leroy |
| **Calendrier** | Itération 3 |
| **Objectif** | Permettre à un client de payer sa commande par Orange Money ou MTN MoMo, en toute fiabilité. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L4-1** | une commande au statut « en_attente » | le client ouvre la page de paiement | il voit le montant total et peut choisir Orange Money ou MTN MoMo. |
| **L4-2** | la page de paiement | le client saisit un numéro de téléphone invalide et valide | le paiement n'est pas envoyé et un message demande de corriger le numéro. |
| **L4-3** | un paiement accepté par l'opérateur | la confirmation est reçue | le paiement passe au statut validé, la commande est marquée payée, le stock des variantes achetées diminue et le client voit une page de confirmation avec son numéro de commande. |
| **L4-4** | un paiement refusé, expiré ou annulé | le résultat est reçu | la commande reste « en_attente », un message explique l'échec et le client peut réessayer sans recréer son panier. |
| **L4-5** | une commande déjà payée | le client tente de la payer une seconde fois | le paiement est refusé : une commande n'est jamais débitée deux fois. |
| **L4-6** | un paiement validé | la commande passe à « payée » | le client reçoit une confirmation (e-mail ou SMS) indiquant le montant et le numéro de commande. |
| **L4-7** | une variante dont il reste 1 seul article et deux clients qui paient en même temps | les deux paiements sont validés | un seul aboutit et l'autre client est informé que l'article n'est plus disponible. |
| **L4-8** | l'API de l'opérateur indisponible en phase de développement | l'équipe lance une démonstration | un mode simulation, clairement indiqué « test », permet de dérouler tout le parcours de paiement. |

---

## 7. Lot L5 – Livraison et suivi

| Champ | Détail |
| :--- | :--- |
| **Responsable** | ABESSOLO Jerose |
| **Calendrier** | Itération 4 |
| **Objectif** | Calculer les frais de livraison et permettre de suivre une commande jusqu'à sa livraison. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L5-1** | une adresse de livraison avec une ville | le client ouvre le récapitulatif de commande | les frais de livraison correspondant à sa ville sont affichés avant la validation. |
| **L5-2** | une commande payée | l'administrateur la passe « en préparation » | une livraison est créée avec ce statut et le client peut le voir. |
| **L5-3** | une commande en préparation | l'administrateur la marque « expédiée » (transporteur et numéro de suivi facultatifs) | la date d'expédition est enregistrée et le client en est informé. |
| **L5-4** | une commande expédiée | l'administrateur la marque « livrée » | la date de livraison est enregistrée et la commande est considérée comme terminée. |
| **L5-5** | une commande en préparation | l'administrateur tente de la marquer « livrée » sans passer par « expédiée » | le changement est refusé : les statuts avancent dans l'ordre. |
| **L5-6** | un client connecté | il ouvre « Mes commandes » | il voit ses commandes avec leur statut actuel et leur détail, et jamais celles d'un autre client. |
| **L5-7** | un changement de statut de livraison | l'administrateur l'enregistre | le client reçoit une notification par e-mail ou par SMS. |

---

## 8. Lot L6 – Back-office administrateur

| Champ | Détail |
| :--- | :--- |
| **Responsable** | MAKUETA Claire |
| **Calendrier** | Itération 2 |
| **Objectif** | Donner à l'administrateur les outils pour gérer produits, stocks et commandes. |

| Réf. | Étant donné… | Quand… | Alors… |
| :--- | :--- | :--- | :--- |
| **L6-1** | un utilisateur connecté avec le rôle « client » | il tente d'ouvrir l'espace d'administration | l'accès est refusé ; un visiteur non connecté est renvoyé vers la connexion. |
| **L6-2** | un administrateur connecté | il crée un produit (nom, description, prix, catégorie, marque, sport, images) | le produit est enregistré au statut « brouillon » puis visible au catalogue après publication. |
| **L6-3** | un produit existant | l'administrateur ajoute des variantes (taille, couleur, stock, référence SKU) | les variantes apparaissent sur la fiche ; une référence SKU déjà utilisée est refusée. |
| **L6-4** | un produit déjà commandé | l'administrateur modifie son prix | le nouveau prix s'affiche au catalogue et les commandes passées gardent l'ancien prix. |
| **L6-5** | une variante | l'administrateur met son stock à 0 | la variante devient indisponible côté client immédiatement. |
| **L6-6** | un produit déjà commandé | l'administrateur le retire du catalogue | il n'est plus visible des clients mais les commandes passées restent consultables. |
| **L6-7** | la liste des catégories et des marques | l'administrateur en crée ou en renomme une | le changement est visible dans le catalogue ; deux catégories ne peuvent pas porter le même nom. |
| **L6-8** | la liste des commandes | l'administrateur filtre par statut et ouvre une commande | il voit le détail (client, adresse, lignes, paiement) et peut en changer le statut. |

---

## 9. Récapitulatif

| Lot | Intitulé | Responsable | Nombre de critères |
| :--- | :--- | :--- | :---: |
| **Transversal** | Tous les lots | Toute l'équipe | 5 |
| **L1** | Comptes clients | DJAOWE Leroy | 8 |
| **L2** | Catalogue produits | MAKUETA Claire | 7 |
| **L3** | Panier et commande | ABESSOLO Jerose | 8 |
| **L4** | Paiement Mobile Money | DJAOWE Leroy | 8 |
| **L5** | Livraison et suivi | ABESSOLO Jerose | 7 |
| **L6** | Back-office administrateur | MAKUETA Claire | 8 |
| **Total** | | | **51** |

---

## 10. Points à confirmer

Ces points dépendent de décisions encore ouvertes ; les critères concernés sont à ajuster dès qu'elles sont prises.

- **Modèle de la plateforme.** Les critères supposent une boutique classique. Si l'équipe retient la précommande par organisation, les lots et ces critères sont à refaire (voir cahier des charges, section 2).
- **Frais de livraison (L5-1).** Le schéma ne contient pas de table de zones. Règle à fixer avec Claire : par exemple un montant fixe par ville.
- **Canal de notification (L4-6, L5-7).** E-mail, SMS ou les deux : à trancher avec Leroy.
- **Valeurs des statuts.** Les statuts de commande, de paiement et de livraison utilisés ici (`en_attente`, `payee`, `en_preparation`, `expediee`, `livree`) sont à aligner avec les valeurs de la base de données.
- **Avis et favoris.** Ces deux tables existent dans le schéma mais n'ont pas de lot. Si l'équipe les garde, des critères seront ajoutés.
