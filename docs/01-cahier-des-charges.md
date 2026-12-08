# Cahier des Charges — Application de Gestion du Transport des Citernes de Carburant
Version : 1.0
Date : 05/12/2026
Statut : BROUILLON

---

## Table des matières

1. [Vision et périmètre](#1-vision-et-périmètre)
2. [Acteurs et rôles](#2-acteurs-et-rôles)
3. [Matrice des permissions](#3-matrice-des-permissions)
4. [Modules fonctionnels](#4-modules-fonctionnels)
5. [Règles métier et calculs](#5-règles-métier-et-calculs)
6. [User Stories](#6-user-stories)
7. [Parcours utilisateurs](#7-parcours-utilisateurs)
8. [Exigences PWA](#8-exigences-pwa)
9. [Contraintes techniques](#9-contraintes-techniques)
10. [Données de test de référence](#10-données-de-test-de-référence)
11. [Questions ouvertes](#11-questions-ouvertes)

---

## 1. Vision et périmètre

### 1.1 Vision du produit

L'application est un outil de gestion opérationnelle et financière du transport de citernes de carburant. Elle permet de suivre chaque opération de transport, de calculer les coûts associés par station, de gérer les dépenses liées au transport (frais de route, gasoil, dépenses supplémentaires) et de produire un tableau financier synthétique reproduisant fidèlement le cahier de suivi manuel actuellement utilisé par l'entreprise.

L'objectif est de remplacer la gestion papier par une solution numérique accessible sur ordinateur, tablette et téléphone mobile, installable comme application native (PWA).

### 1.2 Ce que l'application gère

- Les opérations de transport de citernes de carburant
- Les stations desservies et leur configuration (tarifs par litre)
- Les volumes attribués à chaque station par opération de transport
- Les coûts et dépenses liés au transport (frais de route, gasoil, dépenses supplémentaires)
- Les justificatifs et factures associés aux transports et dépenses
- Le calcul de l'avoir financier global
- Les rapports, exports PDF et Excel
- Les utilisateurs et leurs droits d'accès
- L'historique des opérations et l'audit des actions

### 1.3 Ce que l'application ne gère pas

- Les ventes de carburant aux clients
- Les stocks des stations-service
- Les caisses des stations
- Les clients des stations
- Les pompes et équipements des stations
- La comptabilité générale de l'entreprise

---

## 2. Acteurs et rôles

### 2.1 Acteur 1 — Administrateur / Propriétaire

**Qui est-il ?**
Le propriétaire ou le responsable principal de l'entreprise de transport. Il configure et administre l'ensemble de l'application.

**Objectif principal**
Avoir une vue complète sur toutes les opérations de transport, contrôler les paramètres de l'application et gérer les accès des autres utilisateurs.

**Ce qu'il peut faire**
- Accès complet à toutes les fonctionnalités
- Créer, modifier, désactiver les stations
- Créer et gérer les comptes utilisateurs (gestionnaire, comptable)
- Configurer les tarifs par litre par station
- Configurer les catégories de dépenses
- Saisir et modifier tous les transports
- Saisir et modifier toutes les dépenses
- Supprimer des enregistrements
- Consulter tous les rapports et exports
- Consulter le journal d'audit

**Ce qu'il ne peut pas faire**
- Supprimer le journal d'audit
- Modifier rétroactivement un transport sans traçabilité

---

### 2.2 Acteur 2 — Gestionnaire Transport

**Qui est-il ?**
L'employé chargé du suivi quotidien des opérations de transport. Il saisit les données au fur et à mesure des opérations.

**Objectif principal**
Enregistrer rapidement les transports effectués, les dépenses associées et joindre les justificatifs correspondants.

**Ce qu'il peut faire**
- Créer de nouveaux enregistrements de transport
- Modifier les enregistrements de transport qu'il a créés (dans la limite d'un délai ou d'un statut)
- Saisir les dépenses liées au transport (frais de route, gasoil, dépenses supplémentaires)
- Joindre des photos ou PDF de justificatifs et factures
- Consulter le tableau financier
- Consulter le tableau de bord

**Ce qu'il ne peut pas faire**
- Supprimer des enregistrements
- Créer ou gérer des utilisateurs
- Modifier la configuration des stations ou des tarifs
- Modifier les enregistrements d'un autre gestionnaire [HYPOTHÈSE À VALIDER]
- Exporter les rapports [HYPOTHÈSE À VALIDER — à préciser selon le besoin]

---

### 2.3 Acteur 3 — Comptable / Consultation

**Qui est-il ?**
Le responsable financier ou toute personne autorisée à consulter les données sans pouvoir les modifier.

**Objectif principal**
Consulter les données financières et générer des rapports pour le suivi comptable.

**Ce qu'il peut faire**
- Consulter tous les enregistrements de transport
- Consulter le tableau financier complet
- Consulter le tableau de bord et les KPIs
- Générer et télécharger les exports PDF et Excel
- Consulter les justificatifs et factures

**Ce qu'il ne peut pas faire**
- Créer ou modifier des enregistrements
- Supprimer des données
- Accéder à la gestion des utilisateurs
- Modifier la configuration de l'application

---

## 3. Matrice des permissions

| Action | Administrateur | Gestionnaire | Comptable |
|---|:---:|:---:|:---:|
| **Stations** | | | |
| Créer une station | Oui | Non | Non |
| Modifier une station | Oui | Non | Non |
| Désactiver une station | Oui | Non | Non |
| Supprimer une station | Oui | Non | Non |
| Consulter la liste des stations | Oui | Oui | Oui |
| **Tarifs** | | | |
| Configurer les tarifs par station | Oui | Non | Non |
| Consulter l'historique des tarifs | Oui | Oui | Oui |
| **Transports** | | | |
| Enregistrer un transport | Oui | Oui | Non |
| Modifier un transport | Oui | Oui (les siens) | Non |
| Supprimer un transport | Oui | Non | Non |
| Consulter tous les transports | Oui | Oui | Oui |
| **Dépenses** | | | |
| Enregistrer une dépense | Oui | Oui | Non |
| Modifier une dépense | Oui | Oui (les siennes) | Non |
| Supprimer une dépense | Oui | Non | Non |
| Consulter toutes les dépenses | Oui | Oui | Oui |
| **Justificatifs** | | | |
| Joindre un justificatif | Oui | Oui | Non |
| Consulter les justificatifs | Oui | Oui | Oui |
| Supprimer un justificatif | Oui | Non | Non |
| **Tableau financier** | | | |
| Consulter le tableau financier | Oui | Oui | Oui |
| **Rapports et exports** | | | |
| Générer un export PDF | Oui | Non | Oui |
| Générer un export Excel | Oui | Non | Oui |
| **Utilisateurs** | | | |
| Créer un utilisateur | Oui | Non | Non |
| Modifier un utilisateur | Oui | Non | Non |
| Désactiver un utilisateur | Oui | Non | Non |
| **Paramètres** | | | |
| Configurer les catégories de dépenses | Oui | Non | Non |
| Configurer les informations entreprise | Oui | Non | Non |
| **Audit** | | | |
| Consulter le journal d'audit | Oui | Non | Non |

---

## 4. Modules fonctionnels

### 4.1 Module — Authentification

**Description**
Accès sécurisé à l'application par identifiant et mot de passe. Gestion des sessions avec déconnexion automatique après inactivité.

**Fonctionnalités**
- Formulaire de connexion (email + mot de passe)
- Déconnexion manuelle
- Déconnexion automatique après inactivité (durée configurable, défaut 30 minutes) [HYPOTHÈSE À VALIDER]
- Réinitialisation du mot de passe par email
- Protection contre les tentatives de force brute (limitation du nombre de tentatives)

**Règles**
- Chaque utilisateur possède un rôle unique parmi : ADMIN, GESTIONNAIRE, COMPTABLE
- Un compte désactivé ne peut pas se connecter
- Les mots de passe sont stockés de façon hachée (bcrypt)

---

### 4.2 Module — Gestion des stations

**Description**
L'administrateur crée et configure les stations desservies. Le nombre de stations est illimité. Aucune station n'est codée en dur dans l'application.

**Fonctionnalités**
- Créer une station (nom, ville, adresse optionnelle, statut actif/inactif)
- Modifier les informations d'une station
- Désactiver une station (elle disparaît des formulaires de transport mais ses données historiques sont conservées)
- Lister toutes les stations avec leur statut
- Configurer le tarif par litre courant pour chaque station
- Consulter l'historique des tarifs d'une station (date d'application, tarif en FCFA/litre)

**Règles**
- Le nom de la station est obligatoire et unique
- Le tarif par litre est obligatoire pour qu'une station soit utilisable dans un transport
- La modification d'un tarif crée un nouvel enregistrement historique ; elle ne modifie pas rétroactivement les transports passés
- Une station désactivée ne peut pas être sélectionnée dans un nouveau transport
- Une station ne peut pas être supprimée si elle est liée à au moins un transport (désactivation uniquement)

**Champs d'une station**

| Champ | Type | Obligatoire | Description |
|---|---|:---:|---|
| Nom | Texte | Oui | Nom de la station |
| Ville | Texte | Oui | Ville de la station |
| Adresse | Texte | Non | Adresse complète |
| Statut | Enum | Oui | ACTIF / INACTIF |
| Tarif courant | Décimal | Oui | FCFA par litre, au moment du transport |

---

### 4.3 Module — Enregistrement d'un transport

**Description**
Formulaire principal de saisie d'une opération de transport. Un transport correspond à un voyage de la citerne. Il peut desservir une ou plusieurs stations lors d'un même voyage, avec un volume différent attribué à chaque station.

**Fonctionnalités**
- Créer un nouveau transport
- Saisir la date du transport (format JJ/MM/AAAA)
- Saisir la référence ou le numéro du bon de transport (optionnel) [HYPOTHÈSE À VALIDER]
- Sélectionner les stations desservies (sélection multiple dynamique)
- Saisir le volume en litres attribué à chaque station sélectionnée
- Afficher en temps réel le tarif courant de chaque station
- Calculer et afficher en temps réel le montant par station (volume × tarif)
- Calculer et afficher en temps réel le montant global du transport (somme des montants par station)
- Saisir les frais de route liés à ce transport (montant en FCFA)
- Saisir le volume ou le montant de gasoil consommé [HYPOTHÈSE À VALIDER — préciser si l'on saisit un montant ou un volume]
- Saisir les dépenses supplémentaires (libellé libre + montant + catégorie)
- Joindre des justificatifs (photos ou PDF, plusieurs fichiers autorisés)
- Modifier un transport existant
- Visualiser le détail complet d'un transport

**Règles**
- La date est obligatoire
- Au moins une station doit être sélectionnée
- Le volume attribué à chaque station sélectionnée doit être supérieur à zéro
- Le tarif appliqué est celui en vigueur à la date du transport (snapshot au moment de l'enregistrement)
- Si le tarif d'une station est modifié après enregistrement d'un transport, le transport historique conserve son tarif d'origine
- Les frais de route et le gasoil sont saisis par transport (ils alimentent les colonnes correspondantes du tableau financier)
- Les dépenses supplémentaires sont saisies par transport, avec un libellé libre

**Champs d'un transport**

| Champ | Type | Obligatoire | Description |
|---|---|:---:|---|
| Date | Date | Oui | Date du transport (JJ/MM/AAAA) |
| Référence bon | Texte | Non | Numéro ou référence du bon |
| Stations desservies | Relation multiple | Oui | Au moins une station active |
| Volume par station | Décimal (L) | Oui | Volume en litres par station |
| Tarif appliqué par station | Décimal (snapshot) | Auto | FCFA/L au moment du transport |
| Montant par station | Décimal calculé | Auto | Volume × Tarif |
| Montant global transport | Décimal calculé | Auto | Somme des montants par station |
| Frais de route | Décimal (FCFA) | Non | Coût des frais de route |
| Gasoil | Décimal (FCFA) | Non | Coût du gasoil consommé |
| Dépenses supplémentaires | Tableau | Non | Libellé + catégorie + montant |
| Justificatifs | Fichiers | Non | Photos ou PDF |
| Créé par | Utilisateur | Auto | Utilisateur ayant saisi le transport |

---

### 4.4 Module — Tableau financier

**Description**
Vue synthétique de toutes les opérations sous forme de tableau, reproduisant fidèlement le cahier de suivi manuscrit. C'est le cœur de l'application.

**Colonnes du tableau**

| Colonne | Description |
|---|---|
| Date | Date du transport (JJ/MM/AAAA) |
| Transport | Montant global du transport (FCFA) |
| Frais de route | Total des frais de route pour ce transport (FCFA) |
| Gasoil | Total du gasoil pour ce transport (FCFA) |
| Dépenses transport | Total des dépenses supplémentaires pour ce transport (FCFA) |
| Avoir | Avoir cumulé calculé jusqu'à cette ligne (FCFA) |

**Fonctionnalités**
- Afficher toutes les lignes de transport triées par date (plus récent en premier ou ordre chronologique, configurable)
- Afficher les totaux en pied de tableau (total transport, total frais route, total gasoil, total dépenses, avoir final)
- Filtrer par période (date début / date fin)
- Filtrer par station
- Afficher le détail d'un transport en cliquant sur la ligne
- Pagination ou chargement progressif pour les grandes listes

**Calcul de l'avoir**
Voir section 5.2 — Règles métier et calculs.

---

### 4.5 Module — Gestion des justificatifs

**Description**
Chaque transport peut avoir un ou plusieurs justificatifs (photos de factures, bons de livraison, reçus de gasoil, etc.).

**Fonctionnalités**
- Joindre un ou plusieurs fichiers à un transport (upload depuis appareil photo ou galerie sur mobile, depuis le disque sur desktop)
- Types de fichiers acceptés : JPG, PNG, PDF
- Taille maximale par fichier : 10 Mo [HYPOTHÈSE À VALIDER]
- Visualiser les justificatifs d'un transport (visionneuse intégrée)
- Télécharger un justificatif
- Supprimer un justificatif (administrateur uniquement)
- Afficher une miniature pour les images

**Règles**
- Les fichiers sont stockés sur le serveur dans un répertoire sécurisé, non accessible directement par URL publique
- L'accès aux fichiers est contrôlé par l'authentification

---

### 4.6 Module — Tableau de bord

**Description**
Vue de synthèse avec les indicateurs clés de performance visibles dès la connexion.

**KPIs affichés**

| Indicateur | Description |
|---|---|
| Avoir courant | Avoir global calculé à ce jour (FCFA) |
| Total transports du mois | Somme des montants transport du mois en cours (FCFA) |
| Total dépenses du mois | Somme frais route + gasoil + dépenses supp. du mois (FCFA) |
| Nombre de transports du mois | Nombre d'opérations enregistrées ce mois |
| Dernier transport | Date et montant du dernier transport enregistré |

**Graphiques**
- Évolution mensuelle de l'avoir (courbe sur 12 mois)
- Répartition des dépenses par catégorie (camembert ou barres)
- Volume transporté par station sur la période (barres)

**Fonctionnalités**
- Filtrer le tableau de bord par période
- Accès rapide au formulaire de saisie d'un transport

---

### 4.7 Module — Exports

**Description**
Génération de rapports téléchargeables pour le suivi comptable et l'archivage.

**Fonctionnalités**
- Export PDF du tableau financier sur une période choisie
- Export Excel (XLSX) du tableau financier sur une période choisie
- Export PDF d'un transport unique avec ses justificatifs [HYPOTHÈSE À VALIDER]
- Inclusion des totaux et de l'avoir calculé dans les exports
- En-tête de rapport avec le nom de l'entreprise, la période, la date de génération

**Règles**
- Les exports sont générés à la demande (pas de génération automatique planifiée)
- Seuls l'administrateur et le comptable peuvent générer des exports (voir matrice des permissions)

---

### 4.8 Module — Gestion des utilisateurs

**Description**
L'administrateur gère les comptes des utilisateurs de l'application.

**Fonctionnalités**
- Créer un utilisateur (nom, prénom, email, rôle, mot de passe provisoire)
- Modifier les informations d'un utilisateur
- Changer le rôle d'un utilisateur
- Désactiver un compte (l'utilisateur ne peut plus se connecter)
- Réactiver un compte
- Lister tous les utilisateurs avec leur statut et leur rôle
- Réinitialiser le mot de passe d'un utilisateur

**Règles**
- Il doit exister au moins un compte ADMIN actif à tout moment
- L'administrateur ne peut pas se supprimer lui-même ni désactiver son propre compte
- L'email doit être unique dans le système
- Le rôle est parmi : ADMIN, GESTIONNAIRE, COMPTABLE

---

### 4.9 Module — Paramètres

**Description**
Configuration générale de l'application par l'administrateur.

**Sous-module 4.9.1 — Informations entreprise**
- Nom de l'entreprise
- Logo (upload d'image)
- Adresse
- Téléphone
- Email de contact
- Ces informations apparaissent dans les en-têtes des exports

**Sous-module 4.9.2 — Catégories de dépenses**
- Créer une catégorie de dépenses supplémentaires (libellé)
- Modifier une catégorie
- Désactiver une catégorie
- Les 3 colonnes fixes (frais de route, gasoil, dépenses supplémentaires) ne sont pas supprimables
- Les catégories configurées ici sont proposées lors de la saisie des dépenses supplémentaires

**Sous-module 4.9.3 — Tarifs des stations**
Accessible aussi depuis le module Gestion des stations (voir 4.2).

---

### 4.10 Module — Audit Log

**Description**
Journalisation automatique de toutes les actions importantes pour la traçabilité.

**Événements journalisés**
- Connexion et déconnexion d'un utilisateur
- Création, modification, suppression d'un transport
- Création, modification, suppression d'une dépense
- Ajout ou suppression d'un justificatif
- Création, modification, désactivation d'une station
- Modification d'un tarif
- Création, modification, désactivation d'un utilisateur
- Modification des paramètres de l'entreprise

**Informations enregistrées par événement**

| Champ | Description |
|---|---|
| Date et heure | Horodatage précis (JJ/MM/AAAA HH:MM:SS) |
| Utilisateur | Nom et email de l'auteur de l'action |
| Action | Type d'action (CRÉER, MODIFIER, SUPPRIMER, etc.) |
| Entité | Type d'objet concerné (Transport, Station, Utilisateur, etc.) |
| Identifiant | ID de l'objet concerné |
| Détail | Description lisible de la modification |

**Règles**
- Le journal d'audit est en lecture seule (aucun utilisateur ne peut le modifier ou le supprimer)
- Accessible uniquement par l'administrateur
- Conservé sans limite de durée [HYPOTHÈSE À VALIDER]

---

## 5. Règles métier et calculs

### 5.1 Calcul du montant par station

Pour chaque station desservie lors d'un transport :

```
MONTANT_STATION = VOLUME_ATTRIBUÉ (en litres) × TARIF_STATION (en FCFA/litre)
```

Le tarif appliqué est celui en vigueur au moment de l'enregistrement du transport. Il est enregistré comme snapshot et ne sera jamais modifié même si le tarif de la station évolue ultérieurement.

**Exemple**
- Station A : 5 000 L × 42 FCFA/L = 210 000 FCFA
- Station B : 8 000 L × 38 FCFA/L = 304 000 FCFA

---

### 5.2 Calcul du montant global d'un transport

```
MONTANT_GLOBAL_TRANSPORT = SOMME(MONTANT_STATION_i)
                         pour toutes les stations i desservies
```

---

### 5.3 Calcul de l'avoir global

L'avoir est une enveloppe financière globale (non ventilée par station). Il se calcule sur l'ensemble des enregistrements filtrés (par période ou depuis le début).

```
AVOIR = TOTAL_CUMULÉ_TRANSPORTS
      − TOTAL_FRAIS_DE_ROUTE
      − TOTAL_GASOIL
      − TOTAL_DÉPENSES_SUPPLÉMENTAIRES
```

Développé :

```
AVOIR = (Somme de tous les MONTANT_GLOBAL_TRANSPORT)
      − (Somme de tous les FRAIS_DE_ROUTE)
      − (Somme de tout le GASOIL)
      − (Somme de toutes les DÉPENSES_SUPPLÉMENTAIRES)
```

**L'avoir est global** : il n'existe pas un avoir par station. Toutes les recettes de transport (quelle que soit la station) vont dans la même enveloppe, de laquelle sont déduites toutes les dépenses.

---

### 5.4 Calcul de l'avoir cumulé par ligne (tableau financier)

Dans le tableau financier, la colonne "Avoir" de chaque ligne représente l'avoir cumulé depuis le début jusqu'à cette ligne (tri chronologique).

```
AVOIR_LIGNE_n = AVOIR_LIGNE_(n-1)
              + MONTANT_TRANSPORT_n
              − FRAIS_DE_ROUTE_n
              − GASOIL_n
              − DÉPENSES_SUPPLÉMENTAIRES_n
```

La première ligne repart de zéro (ou d'un solde initial configurable) [HYPOTHÈSE À VALIDER — solde initial à confirmer].

---

### 5.5 Résumé des formules

| Calcul | Formule |
|---|---|
| Montant par station | Volume (L) × Tarif (FCFA/L) |
| Montant global transport | Somme des montants par station |
| Avoir global | Total transports − Total frais route − Total gasoil − Total dépenses supp. |
| Avoir cumulé ligne n | Avoir ligne n-1 + Transport n − Frais route n − Gasoil n − Dépenses supp. n |

---

## 6. User Stories

### 6.1 Module Authentification

**US-AUTH-01**
En tant qu'utilisateur, je veux me connecter avec mon email et mon mot de passe afin d'accéder aux fonctionnalités correspondant à mon rôle.

Critères d'acceptation :
- Le formulaire comporte un champ email et un champ mot de passe
- En cas de mauvais identifiants, un message d'erreur générique s'affiche (sans préciser si c'est l'email ou le mot de passe qui est incorrect)
- Après 5 tentatives échouées, le compte est temporairement bloqué pendant 15 minutes [HYPOTHÈSE À VALIDER]
- Après connexion réussie, l'utilisateur est redirigé vers le tableau de bord

**US-AUTH-02**
En tant qu'utilisateur, je veux réinitialiser mon mot de passe afin de retrouver l'accès à mon compte en cas d'oubli.

Critères d'acceptation :
- Un lien "mot de passe oublié" est disponible sur la page de connexion
- Un email avec un lien de réinitialisation est envoyé à l'adresse enregistrée
- Le lien expire après 1 heure

---

### 6.2 Module Gestion des stations

**US-STA-01**
En tant qu'administrateur, je veux créer une nouvelle station afin de l'ajouter à la liste des destinations de transport.

Critères d'acceptation :
- Le formulaire comporte les champs : nom (obligatoire), ville (obligatoire), adresse (facultative), tarif initial (obligatoire)
- Si le nom existe déjà, un message d'erreur s'affiche
- La station créée apparaît immédiatement dans la liste et est disponible dans les formulaires de transport

**US-STA-02**
En tant qu'administrateur, je veux modifier le tarif d'une station afin de mettre à jour le prix de transport.

Critères d'acceptation :
- La modification du tarif crée une entrée dans l'historique des tarifs avec la date d'application
- Les transports antérieurs à la modification conservent l'ancien tarif
- Le nouveau tarif est appliqué uniquement aux transports enregistrés après la modification

**US-STA-03**
En tant qu'administrateur, je veux désactiver une station afin qu'elle ne soit plus proposée dans les nouveaux transports.

Critères d'acceptation :
- La station désactivée n'apparaît plus dans le formulaire de saisie d'un transport
- Les données historiques des transports impliquant cette station sont conservées
- La station est toujours visible dans la liste des stations avec le statut "INACTIF"

---

### 6.3 Module Enregistrement d'un transport

**US-TRP-01**
En tant que gestionnaire, je veux enregistrer un nouveau transport afin de consigner l'opération avec sa répartition par station.

Critères d'acceptation :
- Je peux sélectionner une ou plusieurs stations actives
- Pour chaque station sélectionnée, je saisis le volume en litres
- Le tarif courant de chaque station est affiché automatiquement
- Le montant par station (volume × tarif) est calculé et affiché en temps réel
- Le montant global du transport est calculé et affiché en temps réel
- Je peux ajouter les frais de route, le gasoil et des dépenses supplémentaires
- Après validation, le transport apparaît dans le tableau financier

**US-TRP-02**
En tant que gestionnaire, je veux joindre un justificatif à un transport afin de conserver la preuve documentaire.

Critères d'acceptation :
- Je peux sélectionner un ou plusieurs fichiers (JPG, PNG, PDF)
- Sur mobile, je peux utiliser l'appareil photo directement
- Les fichiers sont enregistrés et associés au transport
- Une miniature est affichée pour les images
- Un icône PDF est affiché pour les fichiers PDF

**US-TRP-03**
En tant qu'administrateur, je veux modifier un transport existant afin de corriger une erreur de saisie.

Critères d'acceptation :
- Tous les champs du transport sont modifiables
- La modification est tracée dans le journal d'audit avec l'utilisateur et la date
- Le tableau financier est recalculé automatiquement après la modification

---

### 6.4 Module Tableau financier

**US-FIN-01**
En tant que comptable, je veux consulter le tableau financier afin de suivre l'évolution de l'avoir.

Critères d'acceptation :
- Le tableau affiche les colonnes : Date, Transport, Frais de route, Gasoil, Dépenses transport, Avoir
- La colonne "Avoir" affiche l'avoir cumulé à chaque ligne
- Le pied du tableau affiche les totaux de chaque colonne numérique
- L'avoir final affiché correspond à la formule validée

**US-FIN-02**
En tant qu'utilisateur, je veux filtrer le tableau financier par période afin de consulter une plage de dates précise.

Critères d'acceptation :
- Deux champs de date (début et fin) permettent de filtrer les lignes
- Les totaux et l'avoir sont recalculés sur la période filtrée
- Un bouton "Réinitialiser" efface les filtres

---

### 6.5 Module Exports

**US-EXP-01**
En tant que comptable, je veux exporter le tableau financier en PDF afin de l'archiver ou de le partager.

Critères d'acceptation :
- Le PDF inclut l'en-tête avec le nom de l'entreprise, le logo et la période
- Le PDF inclut toutes les lignes du tableau avec les colonnes définies
- Le PDF inclut les totaux en pied de tableau
- Le fichier est téléchargeable immédiatement

**US-EXP-02**
En tant que comptable, je veux exporter le tableau financier en Excel afin de l'analyser avec un tableur.

Critères d'acceptation :
- Le fichier XLSX est correctement formaté avec les en-têtes de colonnes
- Les montants sont des valeurs numériques (pas du texte)
- Le fichier est téléchargeable immédiatement

---

### 6.6 Module Gestion des utilisateurs

**US-USR-01**
En tant qu'administrateur, je veux créer un compte utilisateur afin de permettre à un employé d'accéder à l'application.

Critères d'acceptation :
- Le formulaire comporte : nom, prénom, email (obligatoire, unique), rôle, mot de passe provisoire
- Un email de bienvenue avec les identifiants est envoyé à l'utilisateur créé [HYPOTHÈSE À VALIDER]
- Le compte est actif immédiatement après création

**US-USR-02**
En tant qu'administrateur, je veux désactiver un compte afin d'empêcher un ancien employé d'accéder à l'application.

Critères d'acceptation :
- L'utilisateur désactivé est immédiatement déconnecté si une session est active
- L'utilisateur désactivé ne peut plus se connecter
- Ses données (transports saisis) sont conservées

---

### 6.7 Module Tableau de bord

**US-TDB-01**
En tant qu'utilisateur, je veux voir le tableau de bord dès ma connexion afin d'avoir une vue instantanée de la situation financière.

Critères d'acceptation :
- L'avoir courant est affiché en grand et de façon visible
- Les KPIs du mois en cours sont affichés
- Le tableau de bord se charge en moins de 3 secondes

---

### 6.8 Module Paramètres

**US-PAR-01**
En tant qu'administrateur, je veux configurer les informations de mon entreprise afin qu'elles apparaissent sur les exports.

Critères d'acceptation :
- Je peux saisir le nom, l'adresse, le téléphone et l'email de l'entreprise
- Je peux uploader un logo
- Ces informations apparaissent dans l'en-tête de tous les exports PDF

**US-PAR-02**
En tant qu'administrateur, je veux créer des catégories de dépenses supplémentaires afin d'organiser les dépenses selon ma nomenclature.

Critères d'acceptation :
- Je peux créer une catégorie avec un libellé libre
- Les catégories créées sont proposées lors de la saisie d'une dépense supplémentaire
- Je peux désactiver une catégorie sans perdre les dépenses existantes qui l'utilisent

---

## 7. Parcours utilisateurs

### 7.1 Parcours — Administrateur

```
Connexion
→ Tableau de bord (vue globale : avoir courant, KPIs, graphiques)
→ [Première utilisation] Paramètres → Informations entreprise → Enregistrer
→ [Première utilisation] Gestion des stations → Créer stations → Configurer tarifs
→ [Première utilisation] Gestion utilisateurs → Créer comptes gestionnaire et comptable
→ [Usage courant] Tableau financier → Consulter / Filtrer
→ [Usage courant] Transport → Vérifier saisies des gestionnaires
→ [Si nécessaire] Modifier un transport → Traçabilité audit
→ [Périodique] Exports → Générer PDF ou Excel → Télécharger
→ Déconnexion
```

### 7.2 Parcours — Gestionnaire Transport

```
Connexion
→ Tableau de bord (vue de la situation du jour)
→ Nouveau transport
  → Saisir la date
  → Sélectionner les stations desservies
  → Saisir les volumes par station
  → Vérifier les montants calculés automatiquement
  → Saisir les frais de route
  → Saisir le gasoil
  → Saisir les dépenses supplémentaires (si applicable)
  → Joindre les justificatifs (photo de facture, bon de livraison)
  → Valider
→ Confirmation → Transport enregistré
→ Tableau financier → Vérifier que le transport est bien pris en compte
→ Déconnexion
```

### 7.3 Parcours — Comptable / Consultation

```
Connexion
→ Tableau de bord (vue des KPIs et graphiques)
→ Tableau financier
  → Appliquer un filtre de période
  → Consulter les lignes et les montants
  → Vérifier l'avoir cumulé
  → Ouvrir le détail d'un transport pour voir les justificatifs
→ Exports
  → Choisir la période
  → Générer PDF ou Excel
  → Télécharger le fichier
→ Déconnexion
```

---

## 8. Exigences PWA

### 8.1 Installabilité

- L'application doit être installable comme application native sur Android (via Chrome) et sur iOS/iPhone (via Safari, ajout à l'écran d'accueil)
- Un manifest.json doit être présent avec les icônes, le nom court, le nom complet, les couleurs et l'orientation
- Un Service Worker doit être enregistré

### 8.2 Responsive mobile-first

- L'interface est conçue d'abord pour mobile (écrans de 320 px minimum)
- Elle s'adapte aux tablettes et aux écrans desktop
- Les tableaux sont horizontalement scrollables sur mobile
- Les boutons et zones de toucher ont une taille minimale de 44 px × 44 px
- Les formulaires sont facilement utilisables au doigt sur mobile

### 8.3 Fonctionnement offline partiel

- En mode hors ligne, l'utilisateur peut consulter les données déjà chargées (tableau financier, tableau de bord) [HYPOTHÈSE À VALIDER — niveau de cache à confirmer]
- Un message clair indique à l'utilisateur s'il est hors ligne
- La synchronisation reprend automatiquement à la reconnexion

### 8.4 Performances

- Temps de chargement initial inférieur à 3 secondes sur une connexion 4G standard
- Les calculs du tableau financier restent fluides jusqu'à 1 000 lignes

---

## 9. Contraintes techniques

### 9.1 Stack technique

| Composant | Technologie |
|---|---|
| Backend | Laravel 12, PHP 8.3+ |
| Base de données | MySQL 8+ ou PostgreSQL 15+ |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| PWA | Service Worker + Web App Manifest |
| Exports PDF | Laravel DomPDF ou Barryvdh/laravel-dompdf |
| Exports Excel | Laravel Excel (Maatwebsite) |
| Stockage fichiers | Stockage local ou S3 compatible |
| Authentification | Laravel Breeze ou Fortify |

### 9.2 Langue et localisation

- Interface entièrement en français
- Devise : FCFA (XOF)
- Format des dates : JJ/MM/AAAA
- Format des nombres : séparateur de milliers espace, séparateur décimal virgule (ex : 1 489 000 FCFA)
- Fuseau horaire : configurable (défaut UTC+0, [HYPOTHÈSE À VALIDER — préciser le fuseau horaire réel])

### 9.3 Sécurité

- Toutes les routes sont protégées par authentification (sauf la page de connexion)
- Les permissions sont vérifiées côté backend sur chaque requête
- Les fichiers justificatifs ne sont pas accessibles sans authentification
- Les données sensibles ne sont pas exposées dans les URL
- Protection CSRF sur tous les formulaires
- Validation des données côté serveur (pas uniquement côté client)

### 9.4 Hébergement

- Application déployable sur un serveur Linux standard (VPS ou mutualisé)
- Compatible avec un hébergement partagé supportant PHP 8.3
- Base de données hébergée sur le même serveur ou serveur dédié

### 9.5 Navigateurs supportés

- Chrome (dernière version) — Android et desktop
- Safari (dernière version) — iOS et macOS
- Firefox (dernière version) — desktop
- Edge (dernière version) — desktop

---

## 10. Données de test de référence

Les données suivantes proviennent du cahier manuscrit fourni par le propriétaire. Elles servent de référence pour valider les calculs de l'application lors des tests.

### 10.1 Jeu de test 1

| Colonne | Valeur |
|---|---|
| Total transports cumulés | 1 489 000 FCFA |
| Total frais de route | 90 000 FCFA |
| Total gasoil | 432 000 FCFA |
| Total dépenses supplémentaires | 263 000 FCFA |
| **Avoir attendu** | **704 000 FCFA** |

Vérification :
```
1 489 000 − 90 000 − 432 000 − 263 000 = 704 000 FCFA ✅
```

### 10.2 Jeu de test 2

| Colonne | Valeur |
|---|---|
| Total transports cumulés | 1 774 000 FCFA |
| Total frais de route | 120 000 FCFA |
| Total gasoil | 432 000 FCFA |
| Total dépenses supplémentaires | 465 000 FCFA |
| **Avoir attendu** | **757 000 FCFA** |

Vérification :
```
1 774 000 − 120 000 − 432 000 − 465 000 = 757 000 FCFA ✅
```

### 10.3 Utilisation des données de test

Ces deux jeux de données doivent être intégrés dans les tests automatisés (tests unitaires de la couche calcul) et dans les tests manuels QA pour valider que l'implémentation produit les mêmes résultats que le cahier manuscrit.

---

## 11. Questions ouvertes

Les points suivants nécessitent une validation par le propriétaire avant ou pendant le développement.

| N° | Sujet | Question | Impact |
|---|---|---|---|
| Q-01 | Solde initial | L'avoir démarre-t-il à zéro ou doit-on pouvoir saisir un solde initial (reprise de l'historique papier) ? | Calcul de l'avoir cumulé |
| Q-02 | Gasoil | Saisit-on un montant en FCFA ou un volume en litres avec un tarif gasoil ? | Modèle de données |
| Q-03 | Référence transport | Un numéro de bon ou de référence de transport est-il obligatoire ou facultatif ? | Formulaire de saisie |
| Q-04 | Export par gestionnaire | Le gestionnaire peut-il générer des exports, ou uniquement admin et comptable ? | Matrice des permissions |
| Q-05 | Modification par gestionnaire | Un gestionnaire peut-il modifier uniquement ses propres saisies, ou toutes les saisies ? | Permissions |
| Q-06 | Délai de modification | Après combien de temps ou à partir de quel statut un transport ne peut-il plus être modifié par le gestionnaire ? | Règle métier |
| Q-07 | Email de bienvenue | L'envoi d'un email lors de la création d'un compte est-il nécessaire (serveur SMTP disponible) ? | Infrastructure |
| Q-08 | Fuseau horaire | Quel est le fuseau horaire de l'entreprise (pour l'horodatage des opérations) ? | Configuration |
| Q-09 | Conservation de l'audit | Les logs d'audit doivent-ils être conservés indéfiniment ou y a-t-il une durée de conservation maximale ? | Stockage base de données |
| Q-10 | Offline avancé | Faut-il permettre la saisie d'un transport hors ligne avec synchronisation différée, ou uniquement la consultation offline ? | Complexité PWA |
| Q-11 | Taille maximale fichiers | La limite de 10 Mo par justificatif est-elle acceptable ? (selon la capacité du serveur) | Infrastructure |
| Q-12 | Nombre d'utilisateurs | Quel est le nombre maximum d'utilisateurs simultanés prévu ? | Dimensionnement serveur |

---

*Fin du document — Version 1.0 — 05/12/2026*
