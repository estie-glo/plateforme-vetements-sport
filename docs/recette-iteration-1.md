# Cahier de recette — Itérations 1, 2 et 3 (Lots L1 à L6)

| Champ | Détail |
| :--- | :--- |
| **Projet** | Plateforme de vente de vêtements et d'articles de sport (AmbamSport) |
| **Recette réalisée par** | EBODE BIKORO Yvan Johan Desire, Product Owner (avec BILOA Lycie, Product Owner) |
| **Branche testée** | `main` (incluant les itérations 1, 2 et 3) |
| **Date** | Novembre 2026 |

---

## Synthèse globale par itération et par lot

| Itération | Lot | Responsable | Critères validés | Décision PO |
| :--- | :--- | :--- | :---: | :--- |
| **Transversal** | CT-1 à CT-5 — Critères transversaux | Toute l'équipe | 3 / 5 | **À reprendre** |
| **Itération 1** | **L1** — Comptes clients | DJAOWE Leroy | 8 / 8 | **Terminé** |
| **Itération 1** | **L2** — Catalogue produits | MAKUETA Claire | 4 / 7 | **À reprendre** |
| **Itération 2** | **L3** — Panier et commande | ABESSOLO Jerose | 8 / 8 | **Terminé** |
| **Itération 2** | **L6** — Back-office administrateur | MAKUETA Claire | 4 / 8 | **À reprendre** |
| **Itération 3** | **L4** — Paiement Mobile Money | DJAOWE Leroy | 8 / 8 | **Terminé** |
| **Itération 4 (prévu)** | **L5** — Livraison et suivi *(avancement partiel)* | ABESSOLO Jerose | 3 / 7 | **À reprendre / En cours (Itération 4)** |

---

## 1. Critères transversaux (CT-1 à CT-5)

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **CT-1** — Affichage mobile (~360 px) sans défilement horizontal et boutons utilisables | **OK** | Mise en page responsive fonctionnelle (`viewport`, grilles fluides, media queries). À surveiller : le tableau du panier à 5 colonnes est un peu serré sur 360 px (`overflow-x: auto` recommandé). |
| **CT-2** — Formulaire vide/invalide bloqué avec message en français indiquant le champ à corriger | **À reprendre** | Aucune donnée invalide n'est enregistrée, mais le message générique « Ce champ est obligatoire. » ne précise pas quel champ est manquant, et certaines règles (`AdminController::varianteStock`, `max`, `exists`) restent en anglais (`APP_LOCALE=en` dans `.env.example`). |
| **CT-3** — Utilisateur non connecté redirigé vers `/connexion` sur les pages réservées | **OK** | Le groupe `middleware('auth')` protège bien `/profil`, `/panier`, `/commande/*`, `/commandes/*` et `/admin/*` avec redirection vers `/connexion`. |
| **CT-4** — Mot de passe haché dans `mot_de_passe_hash`, jamais en clair | **OK** | Hachage bcrypt via `Hash::make()` à l'inscription et champ masqué (`$hidden`) sur le modèle `User`. *(Note : remplacer la valeur fictive `'A_REMPLACER'` du compte `admin@boutique.cm` dans `schema_mysql.sql` par un vrai hash bcrypt).* |
| **CT-5** — Code poussé sur GitHub et démonstration sans erreur d'installation | **À reprendre** | Le code est bien sur `main`, mais `.env.example` cible `sqlite` et `SESSION_DRIVER=database` alors que `schema_mysql.sql` cible MySQL (`ambam_sport`) sans table `sessions`, et le compte admin de test ne peut pas se connecter sans modifier son hash en base. |

---

## 2. Recette de l'Itération 1 (Lots L1 et L2)

### Lot L1 – Comptes clients — **Décision : Terminé (8/8 OK)**

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L1-1** — Inscription (nom, e-mail, mot de passe ≥ 8 caractères) crée un compte `client` et connecte le visiteur | **OK** | Compte créé avec `role = 'client'`, connexion automatique, régénération de session et redirection vers `/produits`. |
| **L1-2** — Inscription avec e-mail déjà existant refusée avec « Cet e-mail est déjà utilisé » | **OK** | Validation `unique:utilisateur,email` avec le message exact attendu. |
| **L1-3** — Mot de passe < 8 caractères refusé avec indication de la longueur minimale | **OK** | Message affiché : « Le mot de passe doit contenir au moins 8 caractères. ». |
| **L1-4** — Connexion avec identifiants valides et redirection vers l'accueil | **OK** | Connexion fonctionnelle et redirection vers `/produits` (page d'accueil de la boutique). |
| **L1-5** — Identifiants erronés refusés avec « E-mail ou mot de passe incorrect » sans préciser lequel est faux | **OK** | Message exact affiché, seul l'e-mail saisi est conservé dans le champ. |
| **L1-6** — Modification du nom, prénom et téléphone dans le profil | **OK** | Sauvegarde effective en base et affichage mis à jour immédiatement sur `/profil`. |
| **L1-7** — Ajout d'une adresse marquée comme principale (unique adresse principale du client) | **OK** | Transaction SQL qui décoche les précédentes adresses principales du client avant d'enregistrer la nouvelle. |
| **L1-8** — Déconnexion termine la session et bloque l'accès aux pages réservées | **OK** | Session invalidée, jeton CSRF régénéré et accès `/profil` redirigé vers `/connexion`. *(Penser à fusionner la branche `feature/design-paiement` pour le nouveau design des pages connexion/inscription).* |

### Lot L2 – Catalogue produits — **Décision : À reprendre (4/7 OK)**

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L2-1** — Consultation par catégorie avec produits publiés, nom, image principale et prix en FCFA | **À reprendre** | Les produits `disponible` sont bien regroupés par catégorie avec nom et prix en FCFA, mais il n'y a pas d'image principale réelle (la table `image_produit` n'est pas exploitée, remplacée par des emojis) ni d'ouverture d'une catégorie dédiée. |
| **L2-2** — Fiche produit complète (nom, description, images, marque, prix, tailles et couleurs) | **À reprendre** | Nom, description, prix, tailles et couleurs sont bien affichés, mais la **marque** (`marque_id`) et les **images** (`image_produit`) ne sont ni chargées ni affichées sur la fiche. |
| **L2-3** — Variante avec stock à 0 marquée « indisponible » et non sélectionnable | **OK** | Option `<option disabled>` avec mention `(indisponible)` lorsque `stock <= 0`. |
| **L2-4** — Affichage dynamique du `prix_specifique` d'une variante sélectionnée | **OK** | Mise à jour immédiate du prix en FCFA et du stock disponible lors du changement de variante sur la fiche. |
| **L2-5** — Recherche par mot-clé (nom ou description) ou message « Aucun produit trouvé » | **OK** | Recherche `LIKE` sur `nom` et `description` fonctionnelle, message explicite affiché lorsqu'aucun produit ne correspond. |
| **L2-6** — Combinaison de filtres (catégorie, sport, marque, fourchette de prix) et bouton réinitialiser | **À reprendre** | Les filtres `sport`, `taille`, `prix_min`/`prix_max` et le bouton « Réinitialiser » fonctionnent, mais il manque les filtres par **catégorie** et par **marque**. |
| **L2-7** — Produit au statut « brouillon » invisible dans le catalogue et la recherche | **OK** | Filtrage strict `where('statut', 'disponible')` sur la liste et `findOrFail` (404) sur la fiche produit. |

---

## 3. Recette de l'Itération 2 (Lots L3 et L6)

### Lot L3 – Panier et commande — **Décision : Terminé (8/8 OK)**

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L3-1** — Ajout d'une variante en stock au panier ; message si aucune taille/couleur choisie | **OK** | Ajout fonctionnel et message « Choisis une taille et une couleur. » si `variante_id` est vide. |
| **L3-2** — Ajout d'une variante déjà présente incrémente la quantité sans doublon | **OK** | Cumul sur la ligne existante (`firstOrNew` + contrainte d'unicité `(panier_id, variante_id)`). |
| **L3-3** — Modification de quantité ou suppression d'une ligne recalcule immédiatement le total | **OK** | Recalcul immédiat du sous-total par ligne et du total général du panier. |
| **L3-4** — Refus si quantité demandée supérieure au stock disponible avec indication du stock restant | **OK** | Bloqué à l'ajout comme à la modification avec « Stock insuffisant : il reste X article(s) disponible(s). ». |
| **L3-5** — Persistance du panier après déconnexion puis reconnexion | **OK** | Panier enregistré en base (`panier` actif lié à `utilisateur_id`), retrouvé intact à la reconnexion. |
| **L3-6** — Récapitulatif complet (articles, quantités, sous-total, frais de livraison, total à payer) | **OK** | Affichage clair et recalcul dynamique des frais de livraison au changement d'adresse (1 000 FCFA à Ambam, 2 500 FCFA hors Ambam). |
| **L3-7** — Validation crée une commande unique `en_attente`, fige les lignes et vide le panier | **OK** | Transaction atomique créant `CMD-YYYYMMDD-XXXXX`, copiant nom/taille/couleur/prix unitaire dans `ligne_commande` et vidant le panier. *(Amélioration conseillée : vérifier aussi que `produit.statut === 'disponible'` à la validation).* |
| **L3-8** — Validation bloquée si panier vide ou aucune adresse renseignée avec message explicatif | **OK** | Redirection avec message explicite vers le panier (si vide) ou vers `/profil` (si aucune adresse enregistrée). |

### Lot L6 – Back-office administrateur — **Décision : À reprendre (4/8 OK)**

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L6-1** — Accès refusé aux clients connectés (403) et redirection vers connexion pour les invités | **OK** | `abort_unless(estAdmin(), 403)` bloque les clients avec erreur 403 et `middleware('auth')` redirige les visiteurs non connectés. |
| **L6-2** — Création d'un produit (nom, description, prix, catégorie, marque, sport, images) en `brouillon` puis publication | **À reprendre** | Création en `brouillon` et publication (`disponible`) fonctionnelles, mais les champs **marque** et **images** manquent dans le formulaire d'administration. |
| **L6-3** — Ajout de variantes (taille, couleur, stock, SKU) et rejet d'un SKU déjà utilisé | **OK** | Ajout opérationnel et unicité de `reference_sku` contrôlée avec le message « Cette référence SKU est déjà utilisée. ». |
| **L6-4** — Modification du prix d'un produit sans impacter le prix des commandes passées | **À reprendre** | Les commandes passées figent bien `prix_unitaire`, mais **aucun formulaire ni route ne permet à l'administrateur de modifier le prix (ou les informations) d'un produit existant**. |
| **L6-5** — Mise à 0 du stock d'une variante la rend immédiatement indisponible côté client | **OK** | Mise à jour immédiate du stock et désactivation instantanée de la variante sur la fiche produit. |
| **L6-6** — Retrait d'un produit déjà commandé (invisible au catalogue mais commandes passées conservées) | **OK** | Le passage au statut `retire` masque le produit du catalogue tout en préservant l'historique client/admin. *(Penser à bloquer la validation si le produit retiré était déjà dans un panier ouvert).* |
| **L6-7** — Création et renommage des catégories et des marques (unicité du nom) | **À reprendre** | Fonctionnalité absente : aucune interface d'administration ne permet de créer ou renommer des catégories ou des marques. |
| **L6-8** — Liste des commandes filtrable par statut avec détail complet (client, adresse, lignes, paiement) et changement de statut | **À reprendre** | Filtre par statut, détail client/adresse/lignes et avancement du statut fonctionnent, mais **les informations du paiement** (opérateur, référence, statut paiement) ne sont pas affichées. |

---

## 4. Recette de l'Itération 3 (Lot L4) et point d'avancement Lot L5

### Lot L4 – Paiement Mobile Money — **Décision : Terminé (8/8 OK en mode simulation)**

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L4-1** — Page de paiement d'une commande `en_attente` avec montant total et choix Orange Money / MTN MoMo | **OK** | Montant en FCFA et sélection de l'opérateur présents et clairs. |
| **L4-2** — Rejet d'un numéro de téléphone invalide avec message d'erreur | **OK** | Validation par expression régulière camerounaise (`6XXXXXXXX` / `+2376XXXXXXXX`) avec message explicite. |
| **L4-3** — Paiement accepté : paiement `valide`, commande `payee`, stock décrémenté et page de confirmation | **OK** | Mis à jour dans une transaction SQL avec affichage de la page de confirmation mentionnant le numéro de commande. |
| **L4-4** — Paiement refusé : commande conservée `en_attente`, message explicatif et nouvelle tentative possible | **OK** | Simulation de refus avec un numéro se terminant par `00` : paiement tracé en `echoue`, commande toujours payable sans refaire le panier. |
| **L4-5** — Protection contre le double paiement d'une commande déjà payée | **OK** | Double contrôle applicatif + verrouillage SQL `lockForUpdate()` empêchant tout double débit. |
| **L4-6** — Confirmation envoyée au client (e-mail ou SMS) avec montant et numéro de commande | **OK** | Implémenté en simulation dans `storage/logs/laravel.log` (`SMS simulé : paiement de ... FCFA reçu pour la commande ...`). Canal définitif tranché dans le cahier des charges v1.1. |
| **L4-7** — Gestion de concurrence sur le dernier article en stock (un seul paiement aboutit) | **OK** | Verrouillage pessimiste `Variante::lockForUpdate()` dans la transaction : si le stock est devenu insuffisant, le second paiement échoue sans débit avec message explicatif. |
| **L4-8** — Mode simulation clairement signalé « test » pour les démonstrations | **OK** | Bandeau d'avertissement « MODE TEST : aucun argent réel n'est débité » affiché sur le formulaire et la confirmation. *(Branche `feature/design-paiement` prête à être fusionnée).* |

### Lot L5 – Livraison et suivi *(prévu à l'Itération 4 — avancement anticipé : 3/7 OK)*

| Critère | OK ou à reprendre | Remarque |
| :--- | :---: | :--- |
| **L5-1** — Affichage des frais de livraison selon la ville avant validation | **OK** | Déjà en place sur le récapitulatif : 1 000 FCFA à Ambam, 2 500 FCFA ailleurs. |
| **L5-2** — Passage « en préparation » crée un enregistrement de livraison visible par le client | **À reprendre** | Le statut de `commande` change et est visible par le client, mais la table `livraison` n'est pas encore alimentée (prévu en Itération 4). |
| **L5-3** — Passage « expédiée » (transporteur, numéro de suivi, date d'expédition, information client) | **À reprendre** | À implémenter en Itération 4 (`date_expedition`, `transporteur`, `numero_suivi` et notification). |
| **L5-4** — Passage « livrée » enregistre la date de livraison et clôture la commande | **À reprendre** | Le statut `livree` existe sur `commande`, mais l'enregistrement de `date_livraison` dans `livraison` reste à faire en Itération 4. |
| **L5-5** — Refus de sauter une étape de statut (ordre strict `payee → en_preparation → expediee → livree`) | **OK** | Déjà contrôlé côté serveur dans `AdminController::commandeStatut` avec message d'erreur explicite. |
| **L5-6** — Page « Mes commandes » isolée par client avec statut actuel et détail | **OK** | Filtrage strict par `Auth::id()` sur la liste `/commandes` et le détail `/commandes/{id}`. |
| **L5-7** — Notification e-mail ou SMS à chaque changement de statut de livraison | **À reprendre** | Aucune notification n'est encore déclenchée dans `AdminController::commandeStatut` (prévu en Itération 4). |
