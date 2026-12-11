# Todo — Étape 1 : Corbeille et restauration

Objectif : permettre de retrouver les éléments supprimés, de les restaurer et, pour un administrateur seulement, de les supprimer définitivement. Ce document suit l’implémentation et ses vérifications.

## 1. Cadrer le fonctionnement

- [x] Inclure les huit entités qui ont déjà `deleted_at` : personnes, races, animaux, propriétaires, associations propriétaire-animal, contacts d'urgence, vétérinaires et rendez-vous.
- [x] Réserver la consultation et la restauration à l'administrateur.
- [x] Réserver la suppression définitive à l'administrateur.
- [x] Restaurer seulement l'élément choisi. Pour la suppression définitive, supprimer les dépendances déjà dans la corbeille et bloquer l'action si une dépendance active existe.
- [x] Purger automatiquement après 30 jours ; la tâche doit être planifiée par l'hôte.
- [x] Afficher le type, le libellé et les dates ; conserver l'auteur des restaurations et suppressions définitives dans le journal.

## 2. Vérifier et préparer les données

- [x] Vérifier les huit colonnes `deleted_at` dans `database/schema.sql`.
- [x] Exécuter `database/schema.sql` sur une base SQLite en mémoire pour vérifier la création complète du schéma.
- [x] Vérifier qu'aucune entité retenue ne manque de `deleted_at`.
- [x] Examiner les clés étrangères et implémenter la suppression contrôlée des dépendances déjà supprimées.
- [x] Définir le comportement des éléments liés : ils se restaurent individuellement ; leur purge attend également 30 jours et une dépendance active bloque la suppression.

## 3. Mettre en place la suppression réversible

- [x] Remplacer les suppressions applicatives par la mise à jour de `deleted_at`.
- [x] Mettre à jour les suppressions des API, rendez-vous vétérinaires, rendez-vous administratifs et employés.
- [x] Exclure les éléments de la corbeille des listes normales et des données liées utilisées par les vues.
- [x] Masquer les éléments supprimés lors des lectures et modifications par identifiant.
- [x] Protéger les routes de suppression API par authentification, rôle administrateur et CSRF ; révoquer les sessions des comptes supprimés.
- [x] Renvoyer des erreurs explicites en cas d'identifiant invalide, dépendance active ou élément absent.

## 4. Construire l'écran de corbeille

- [x] Ajouter `/admin/corbeille` pour consulter les éléments dont `deleted_at` est renseigné.
- [x] Présenter le type, un libellé, la date de suppression et la date prévue de purge.
- [x] Ajouter un filtre par type.
- [x] Afficher un état vide compréhensible.
- [x] Réserver l'écran et ses actions à l'administrateur côté serveur.

## 5. Ajouter les actions de restauration et de suppression définitive

- [x] Ajouter une restauration qui remet `deleted_at` à `NULL`.
- [x] Restaurer uniquement l'élément choisi ; les éléments liés se restaurent séparément.
- [x] Gérer les identifiants absents, invalides, déjà restaurés et les éléments arrivés à expiration.
- [x] Ajouter la suppression définitive, accessible uniquement à l'administrateur.
- [x] Demander une confirmation avant la suppression définitive.
- [x] Vérifier les autorisations côté serveur et protéger les actions par CSRF.
- [x] Ne pas exposer de route de suppression définitive en dehors de l'espace administrateur.

## 6. Tracer les actions

- [x] Ajouter un journal dédié à la corbeille (aucun journal applicatif réutilisable n'était présent).
- [x] Enregistrer les restaurations, suppressions définitives et purges avec l'élément, l'utilisateur système ou l'administrateur et la date.
- [x] Afficher les événements dans `/admin/corbeille` sans inclure de mot de passe ni d'adresse e-mail.

## 7. Tester les parcours et les droits

- [x] Tester en mémoire une suppression réversible, son affichage dans la corbeille et son retrait des listes normales.
- [x] Tester la restauration et son entrée de journal.
- [x] Tester que la restauration ne réactive pas automatiquement les éléments liés.
- [x] Tester la suppression définitive et le blocage en présence d'une dépendance active.
- [ ] Effectuer une tentative HTTP réelle avec un rôle non administrateur ; les routes sont bien protégées par les middlewares admin.
- [x] Tester les identifiants invalides, les actions répétées, l'expiration à 30 jours et les dépendances encore en période de conservation.
- [x] Vérifier le journal des restaurations et suppressions définitives dans les scénarios d'intégration.
- [x] Recréer le schéma SQLite en mémoire et exécuter les scénarios de modèle sur cette base propre.

## Critères de fin

- [x] Les éléments supprimés de façon réversible sont consultables dans la corbeille.
- [x] La restauration remet en service uniquement l'élément choisi.
- [x] Seul un administrateur peut consulter, restaurer ou supprimer définitivement depuis la corbeille.
- [x] Les restaurations, suppressions définitives et purges sont journalisées.
- [ ] La planification cron et le refus HTTP pour un rôle non administrateur restent à vérifier sur l'hôte de déploiement.

## Décisions du binôme à renseigner

- **Éléments inclus dans la corbeille :** les huit entités ayant `deleted_at`.
- **Rôles autorisés à consulter et restaurer :** administrateur uniquement.
- **Règle appliquée aux données liées et justification :** la restauration ne porte que sur l'élément sélectionné ; restaurer les liens séparément évite de réactiver des données sans action explicite. Une suppression définitive supprime les dépendances déjà dans la corbeille ; une dépendance active bloque l'action pour préserver les données. La purge attend aussi que chaque dépendance ait dépassé 30 jours.
- **Vidage automatique :** oui, après 30 jours ; la commande `vendor/bin/runway corbeille:purger` doit être planifiée quotidiennement par cron sur l'hôte.
- **Tests réalisés et résultat :** scénarios SQLite en mémoire réussis (suppression, restauration, filtre par type, journal, dépendance active, purge et rétention) ; commande Runway exécutée sur la base locale sans élément expiré ; routes vérifiées. Reste à tester le refus HTTP avec un autre rôle et à configurer cron sur l'hôte.
