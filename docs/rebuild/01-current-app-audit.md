# Wikatik - Audit et Cartographie (Phase 0)

Date: 2026-05-12  
Scope: cartographier l'existant avant reconstruction.

## 1) État technique actuel

- Framework: Laravel 12 + Breeze + Tailwind.
- Langues visées: arabe/français.
- Nombre de routes: 132 (`php artisan route:list --except-vendor`).
- Vues Blade: 91 fichiers.
- Table DB: 33 tables (métier + infrastructure Laravel).

## 2) Modules métier présents

1. Authentification et profils utilisateurs.
2. Gestion clients.
3. Gestion polices.
4. Gestion sinistres (`claims`).
5. Paiements clients (incluant mode chèque).
6. Paiements compagnies.
7. Caisse/comptes bancaires/transferts.
8. Dépenses.
9. Journal de production.
10. Rapports.
11. Rappels.
12. Inventaire attestations auto.
13. Initial setup (soldes d'ouverture + import Excel).
14. Permissions utilisateurs et employés.

## 3) Schéma DB métier (résumé)

- `policies`: contient `policy_number`, `certificate_number`, `certificate_number_id`, `vehicle_plate`, montants, statuts.
- `certificate_batches` / `certificate_numbers`:
  - batch par type/année/couleur/plage.
  - numéro unique par (`insurance_type_id`, `year`, `certificate_number`).
  - consommation liée à la police (`consumed_by_policy_id`), non réversible.
- `insurance_types`: inclut `is_vehicle_insurance` pour rendre plaque + attestation obligatoires selon le type.
- `policy_payments`: modes `cash`, `bank_transfer`, `check` + champs chèque (`check_number`, `check_bank_name`, `check_due_date`, `check_status`) + `cash_box_id`.
- `cash_boxes`: `cash`, `bank`, `check` avec solde courant.
- `account_transfers`: transfert entre comptes.
- `opening_company_debts` + `opening_company_debt_payments`: dettes d'ouverture compagnies et paiements.
- `settings`: configuration globale (nom agence, logo, frais, etc.).
- `users`: inclut `preferred_locale`.

## 4) Problèmes structurels observés

1. **Traduction partielle et incohérente**
   - Mix entre textes hardcoded et `__()`.
   - Beaucoup de clés à traduire dispersées (vues + contrôleurs + messages).
   - Dictionnaire FR massif mais qualité terminologique inégale selon les écrans.

2. **Risque d'encodage/maintenabilité i18n**
   - Historique de collisions entre traduction automatique de HTML et traductions natives.
   - Termes métier non normalisés partout (ex: police/sinistre/caisse/chèque).

3. **Dette UX/UI**
   - Plusieurs écrans suivent des styles différents.
   - Densité visuelle et hiérarchie inégales.
   - Ressenti non homogène sur navigation + formulaires.

4. **Complexité concentrée dans quelques écrans**
   - `setup/initial_data` et `policies/create` très chargés.
   - Risque de régression élevé pour toute modification locale.

5. **Contraintes de suppression métier**
   - La suppression de comptes financiers est bloquée si utilisés (logique saine techniquement, mais UX doit être plus explicite et guidée).

## 5) Exigences métier validées avec le client

1. Numéro d'attestation unique (au moins par année), spécifique au type d'assurance, consommation irréversible.
2. Saisie d'attestation dans la police: valeur obligatoire et contrôlée contre stock réel.
3. Recherche rapide multi-clés: numéro attestation, CIN, numéro police, plaque.
4. Bascule langue par boutons en haut (AR/FR), traduction totale sans mélange.
5. Terminologie FR métier:
   - Police = `Police` (pas `politique`)
   - Sinistre = `Sinistre`
   - Caisse = `La caisse`
6. Comptabilité:
   - paiements par chèques multiples possibles.
   - comptes bancaires nommés par banque réelle (CIH, BOA, ...).
   - suivi entrées/sorties banque et impact sur soldes.
7. Initialisation historique:
   - soldes d'ouverture (une seule fois),
   - import Excel des anciennes polices/dettes avec dates réelles,
   - statut de paiement compagnies (payé / non payé / partiel).
8. Branding:
   - logo agence sur login + navbar,
   - persistance multi-utilisateurs.

## 6) Décision de cadrage

Recommandation: **reconstruction progressive** sur base propre, module par module, avec:

- i18n native (pas de traduction HTML post-rendu),
- design system unifié,
- règles métier centralisées (services/domain rules),
- migrations et tests autour des flux critiques.

## 7) Plan d'exécution proposé

1. Architecture cible + dictionnaire métier AR/FR.
2. Layout et navigation unifiés (RTL/LTR, langue, profil/logout, branding).
3. Module types d'assurance + inventaire attestations.
4. Module polices + validations conditionnelles (véhicule/non-véhicule).
5. Module paiements (multi-lignes, chèques, caisse/banque).
6. Module initialisation + imports Excel robustes.
7. Module sinistres + rapports + production log.
8. Tests d'acceptation métier + finitions UI.

