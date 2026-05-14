# Prompt professionnel de reconstruction (Français)

Construis une application web professionnelle de gestion d'agence d'assurance (`Wikatik`) avec:

- Laravel 12 (PHP 8.2+)
- Blade + Tailwind CSS + Alpine.js
- MySQL
- OpenSpout pour import/export Excel

## 1) Objectif global

Créer un système unifié, rapide et maintenable, bilingue arabe/français, couvrant:

1. Gestion clients.
2. Gestion polices.
3. Gestion sinistres.
4. Gestion du stock `attestation auto`.
5. Gestion paiements (espèces/virement/chèque, multi-chèques).
6. Gestion caisse/comptes bancaires/transferts.
7. Suivi des dettes compagnies et règlements.
8. Journal de production et reporting.
9. Import des données historiques via Excel.
10. Gestion des permissions utilisateurs.

## 2) Internationalisation (obligatoire)

- Deux langues: `ar` et `fr`.
- Bascule via deux boutons dans la barre supérieure: `AR` / `FR`.
- Traduction complète 100% (aucun mélange de langues dans un écran).
- Ne pas utiliser de traduction HTML post-rendu; i18n native uniquement (`__()` + fichiers de langue structurés).
- Terminologie métier imposée:
  - بوليصة => `Police` (et non `politique`)
  - مطالبات => `Sinistres`
  - الصندوق => `La caisse`
  - شيك => `Chèque`

## 3) Branding

- Paramètres globaux:
  - nom de l'agence
  - logo de l'entreprise
- Affichage du logo:
  - sur la page login (taille visible et équilibrée)
  - dans la navbar de l'application
- Persistance en base et visibilité pour tous les utilisateurs.

## 4) Types d'assurance

Pour chaque type:
- nom arabe + nom français,
- taux de commission,
- statut actif/inactif,
- champ `is_vehicle_insurance`:
  - si `true`: plaque véhicule + numéro d'attestation obligatoires,
  - si `false`: ces champs deviennent facultatifs.

## 5) Stock des attestations (`attestation auto`)

### 5.1 Lots d'attestations
- Création par:
  - type d'assurance
  - année
  - couleur (Color Picker réel, sans saisie hex manuelle)
  - numéro début
  - numéro fin
  - seuil d'alerte
- Génération automatique des numéros dans la plage.

### 5.2 Règles d'unicité
- Numéro unique par (type assurance + année).
- Interdiction de doublon dans la même année/type.
- À la consommation:
  - statut `consumed`,
  - pas de retour `available` via interface standard.

### 5.3 Alertes
- Alerte stock faible dans la barre supérieure:
  - admin: lien vers la gestion stock,
  - employé: indicateur simple.

## 6) Gestion des polices

### 6.1 Création / modification
- Champs principaux:
  - numéro police
  - numéro attestation (conditionné par type)
  - client
  - compagnie
  - type assurance
  - plaque véhicule (conditionnée par type)
  - prix, frais, total
  - statut paiement
  - dates
- Vérifier que l'attestation saisie existe en stock, disponible, même année/type.

### 6.2 Recherche rapide unifiée
- Un seul champ de recherche:
  - numéro attestation
  - CIN
  - numéro police
  - numéro véhicule

### 6.3 Opérations police
- Renouvellement
- Changement
- Annulation
- Résiliation
- Paiement

Avec traçabilité complète (audit + production log).

## 7) Paiements et chèques

### 7.1 Paiement multi-lignes
- Autoriser plusieurs lignes de paiement pour une même opération.
- Chaque ligne:
  - montant
  - méthode (`cash`, `bank_transfer`, `check`)
  - compte financier
  - référence / n° chèque
  - banque du chèque
  - date d'échéance
  - statut du chèque (`received`, `deposited`, `encashed`, `rejected`)

### 7.2 Règles
- Interdire un total de paiements > restant dû.
- Chaque mouvement impacte le solde du compte lié.

## 8) Caisse, banques et transferts

- Types de comptes:
  - `La caisse`
  - `Compte bancaire` (nom réel: CIH, BOA, etc.)
  - `Chèques à encaisser`
- Transferts entre comptes avec écritures journalières.
- Affichage du solde courant par compte.
- Suppression compte seulement si jamais utilisé; sinon désactivation avec message explicite.

## 9) Dettes compagnies et règlements

- Enregistrer les dettes dues aux compagnies.
- Statuts: `pending`, `partial`, `paid`.
- Paiement depuis un compte financier avec mise à jour des soldes et écritures.
- Support chèque également.

## 10) Initialisation et imports Excel

### 10.1 Solde d'ouverture
- L'admin enregistre le solde d'ouverture une seule fois par compte.
- Après mouvements, bloquer tout nouvel enregistrement d'ouverture.

### 10.2 Modèles Excel officiels dans l'application
- Boutons de téléchargement des modèles requis.
- Imports:
  1. dettes d'ouverture compagnies,
  2. anciennes polices/données historiques.
- Validation stricte des colonnes + rapport d'erreurs par ligne.
- Respect des dates réelles du fichier importé.

## 11) Permissions

- Rôles: admin, employé, (optionnel: comptable).
- Permissions fines par module/action.
- Les employés ne doivent pas voir les paramètres sensibles admin.

## 12) UI/UX

- Design professionnel unifié sur tous les écrans.
- RTL propre en arabe et LTR propre en français.
- Palette sobre adaptée à un outil opérationnel.
- Tableaux lisibles, filtres utiles, formulaires efficaces.
- Zéro chevauchement visuel/texte.

## 13) Architecture et qualité

- Créer des Services/Actions pour les règles critiques:
  - consommation attestation,
  - paiement multi-lignes,
  - mise à jour soldes financiers.
- Utiliser Form Requests pour validation.
- Transactions DB pour toute opération financière.
- Tests fonctionnels sur cas sensibles:
  - unicité attestation,
  - blocage dépassement paiement,
  - obligation plaque/attestation selon type,
  - blocage second solde d'ouverture,
  - couverture i18n AR/FR complète.

## 14) Livrables attendus

1. Application locale entièrement opérationnelle.
2. Base de données propre (migrations + seeders).
3. Modèles Excel téléchargeables depuis l'app.
4. Traduction complète arabe/français.
5. UI cohérente et professionnelle.
6. Documentation de démarrage + guide d'usage rapide.

