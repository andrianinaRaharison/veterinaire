# Todo — Étape 3 : Préférences de l'utilisateur

Objectif : permettre à chaque utilisateur de choisir sa langue et ses préférences de notification, puis de retrouver ces choix après reconnexion. Ce fichier sera suivi pendant l'implémentation et les vérifications.

## 1. Cadrer les préférences

- [x] Lire les exigences de l'étape 3 dans `Avancement_binome_niveau3_partie2.md`.
- [x] Examiner les paramètres client, les rôles, l'authentification et le schéma.
- [x] Appliquer les préférences à tous les comptes authentifiés.
- [x] Retenir le français (`fr`) et le malgache (`mg`).
- [x] Retenir une préférence de notification persistée uniquement ; aucun envoi ni affichage de notifications n'est inclus.
- [x] Retenir un fichier de traduction PHP par langue, faute de mécanisme existant.

## 2. Enregistrer les préférences côté serveur

- [x] Ajouter une table de préférences liée à `personne`, avec une préférence par compte.
- [x] Définir les valeurs par défaut et contraintes (langue autorisée, notifications activées/désactivées).
- [x] Mettre à jour `database/schema.sql` et fournir une migration pour les bases existantes.
- [x] Garantir qu'une préférence ne peut être lue ou modifiée que par son propriétaire.

## 3. Permettre le choix de la langue

- [x] Créer les fichiers de traduction pour les langues retenues.
- [x] Traduire les libellés principaux de l'interface et définir une langue de repli.
- [x] Afficher un choix de langue dans les paramètres du compte.
- [x] Appliquer la langue enregistrée aux pages principales, y compris l'attribut `lang` du document. Les pages d'erreur standard restent en français.
- [x] Valider et enregistrer le choix côté serveur avec protection CSRF.

## 4. Gérer les notifications

- [x] Ajouter le contrôle d'activation/désactivation choisi dans les paramètres.
- [x] Enregistrer la valeur côté serveur par utilisateur.
- [x] Documenter que l'envoi et l'affichage des notifications sont hors périmètre de cette étape.

## 5. Tester la persistance et les accès

- [x] Tester les valeurs par défaut et la validation des langues.
- [x] Tester l'enregistrement de chaque préférence et sa relecture.
- [x] Vérifier l'isolation des préférences entre utilisateurs.
- [x] Simuler déconnexion/reconnexion dans le navigateur et vérifier que les choix sont rechargés depuis la base.
- [x] Recréer le schéma SQLite en mémoire et exécuter les tests ciblés.
- [x] Vérifier le parcours réel de modification et d'enregistrement en français et en malgache ; rétablir ensuite les valeurs par défaut du compte de démonstration.
- [x] Vérifier que la table de préférences et ses entrées existent dans la base SQLite locale.

## Critères de fin

- [x] Les préférences sont persistées en base par compte, et non uniquement dans la session ou le navigateur.
- [x] Au moins deux langues sont disponibles pour les libellés principaux.
- [x] L'activation et la désactivation des notifications suivent la définition retenue.
- [x] Les changements sont protégés, validés et vérifiés après reconnexion.

## Décisions à confirmer

- **Utilisateurs concernés :** tous les comptes authentifiés (clients, vétérinaires, réceptionnistes et administrateurs).
- **Langues :** français et malgache.
- **Notifications :** le choix active ou désactive une préférence enregistrée ; aucune notification ne sera envoyée ou affichée dans cette étape.
- **Organisation des traductions :** un fichier PHP par langue, `app/lang/fr.php` et `app/lang/mg.php`.
- **Valeurs par défaut proposées :** français et notifications désactivées.
