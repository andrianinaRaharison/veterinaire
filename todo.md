# Todo — Étape 2 : Alertes du tableau de bord

Objectif : ajouter au tableau de bord des alertes utiles au projet vétérinaire. Ce fichier sera suivi au fur et à mesure de l'implémentation et des vérifications.

## 1. Cadrer les alertes

- [x] Lire les exigences de l'étape 2 dans `Avancement_binome_niveau3_partie2.md`.
- [x] Examiner le tableau de bord et le schéma de données existants.
- [x] Confirmer le périmètre : alertes de rendez-vous uniquement ; pas d'alertes de stock ni de commandes.
- [x] Définir un rendez-vous en retard : 30 minutes après son heure prévue, s'il n'est pas « En cours ».
- [x] Conserver l'accès administrateur du tableau de bord existant.

## 2. Préparer les données et les requêtes

- [x] Vérifier les données de rendez-vous et statuts disponibles dans le schéma.
- [x] Confirmer l'ajout du statut « En cours » ; seuls « Planifié » et « Confirmé » sont actuellement présents.
- [x] Ajouter le statut « En cours » au schéma et fournir une migration idempotente pour les bases existantes.
- [x] Calculer en SQL le nombre de rendez-vous en retard et récupérer leur liste filtrée.
- [x] Exclure les rendez-vous supprimés et les rendez-vous liés à un animal ou vétérinaire supprimé.

## 3. Afficher les alertes

- [x] Présenter l'alerte avec un texte explicite et une icône ; l'information ne dépend pas de la couleur.
- [x] Ajouter un lien vers `/admin/rendezvous/retard`, liste administrateur filtrée des rendez-vous en retard.
- [x] Afficher un état compréhensible lorsqu'aucune alerte n'est active.
- [x] Respecter la protection administrateur déjà appliquée au tableau de bord.

## 4. Tester

- [x] Tester les rendez-vous 29, 30 et 31 minutes après l'heure prévue.
- [x] Vérifier que « Planifié » et « Confirmé » déclenchent l'alerte, contrairement à « En cours ».
- [x] Vérifier le résultat sans données, avec plusieurs alertes et avec des rendez-vous supprimés.
- [x] Vérifier le filtrage de la liste liée et l'enregistrement de la nouvelle route admin.
- [x] Vérifier la présence du texte et de l'icône indépendamment de la couleur.
- [x] Recréer le schéma SQLite en mémoire et exécuter les tests ciblés ; appliquer aussi la migration à la base locale.

## Critères de fin

- [x] Les alertes de rendez-vous correspondent à la règle et aux statuts validés.
- [x] Le calcul est effectué côté base de données.
- [x] L'alerte mène à la liste filtrée correspondante.
- [x] Les résultats sont testés aux limites et avec des jeux de données vides/non vides.

## Décisions retenues

- **Stock bas et commandes en retard :** hors périmètre, selon le choix de l'utilisateur.
- **Alerte de rendez-vous :** apparaît 30 minutes après l'heure prévue si le statut n'est pas « En cours ».
- **Statut « En cours » :** ajouté au schéma et à la migration des bases existantes.
- **Rôles autorisés :** administrateur, comme pour le tableau de bord existant.
- **Vérifications :** lint PHP, `git diff --check`, scénarios SQLite en mémoire et enregistrement des routes réussis.
