# veterinaire
gestion veterinaire pour un tp sur les besoins fondamentaux d'une application

## Entités et routes

L'application fournit une API CRUD pour les entités du schéma SQLite :
`personnes`, `races`, `animaux`, `proprietaires`, `proprietaire-animaux`,
`contacts-urgence` et `veterinaires`.

Pour chaque collection sous `/api`, les routes disponibles sont `GET` et `POST`.
Les routes `/api/{collection}/{id}` acceptent `GET` et `PUT`. `DELETE` est
réservé aux administrateurs authentifiés et exige le jeton CSRF dans l’en-tête
`X-CSRF-Token`.
Les suppressions sont réversibles : elles marquent `deleted_at` et les éléments
disparaissent des listes normales. La consultation, la restauration et la
suppression définitive se font dans `/admin/corbeille`.
Les corps de requête de création et de modification sont des objets JSON.
Les mots de passe des personnes sont hachés avant stockage et ne sont jamais
retournés par l'API.

La liste HTML des animaux est disponible à `/` et `/animaux`. Elle affiche la
race, les poids, les propriétaires et les contacts d'urgence lorsqu'ils sont
renseignés.

La page de connexion est disponible à `/connexion` (GET pour afficher le
formulaire, POST pour se connecter). Les mots de passe sont vérifiés avec
`password_verify`. Chaque personne référence un rôle de la table `role` via
`id_role`; la page d'accueil affiche le rôle de la session connectée.
Pour les données de démonstration, le compte `veterinarian@veto.mg` utilise le
mot de passe `password`.

L'espace vétérinaire `/veterinaire/rendezvous` est réservé aux comptes
authentifiés ayant le rôle `Veterinaire`. Il permet de consulter, ajouter,
modifier, supprimer et réattribuer les rendez-vous.

L'espace d'administration est réservé aux comptes authentifiés ayant le rôle
`admin`. `/admin/rendezvous` affiche les rendez-vous à venir et permet d'en
modifier le statut ou de les supprimer après confirmation ; `/admin/statut`
donne accès à leur gestion des statuts ;
`/admin/employes` permet d'ajouter, modifier et supprimer les employés. Les
employés sont stockés dans `employes` et leurs mots de passe sont hachés avant
stockage. Ces fiches sont distinctes des comptes de connexion de la table
`personne`. Aucun compte administrateur par défaut n'est créé : attribuez le
rôle `admin` à un compte de confiance existant après initialisation.

Tous les comptes authentifiés peuvent gérer leurs préférences sur `/preferences`.
La langue (français ou malgache) est chargée depuis la base à chaque connexion
et reste donc disponible après déconnexion ou depuis un autre navigateur. Le
réglage des notifications est uniquement une préférence enregistrée : aucun
canal d'envoi ou d'affichage de notifications n'est actuellement actif.
Pour une base existante, appliquez la migration après la création de `personne` :

```bash
sqlite3 database/veterinaire.sqlite < database/migrations/20261211_add_user_preferences.sql
```

Le tableau de bord affiche les rendez-vous en retard : ils apparaissent 30
minutes après l'heure prévue s'ils ne sont pas au statut `En cours`. La liste
filtrée et modifiable est accessible à `/admin/rendezvous/retard`.
Pour une base existante, après la création des tables `statut` et
`statut_admin`, ajoutez ce statut avec :

```bash
sqlite3 database/veterinaire.sqlite < database/migrations/20261211_add_en_cours_status.sql
```

## Middlewares

Flight applique `SecurityHeadersMiddleware` à toutes les routes.
`AuthenticationMiddleware` et `RoleMiddleware` protègent le groupe
`/veterinaire` et le groupe `/admin`; l'authentification est exécutée avant la
vérification du rôle.

- `AuthenticationMiddleware` lit l'utilisateur dans
  `$_SESSION['auth']['user']`, exige un `id_personne` positif et le rend
  disponible via `$app->get('auth.user')`.
- `RoleMiddleware` vérifie que l'utilisateur courant possède au moins un des
  rôles autorisés passés à son constructeur. Les libellés de rôles sont
  comparés strictement.

La session doit contenir l'identifiant et la liste des rôles de l'utilisateur,
par exemple `['id_personne' => 1, 'roles' => ['admin']]`.

## Base de données

L'application utilise SQLite avec le fichier `database/veterinaire.sqlite`.
Pour initialiser une nouvelle base, exécutez à la racine du projet :

```bash
sqlite3 database/veterinaire.sqlite < database/schema.sql
sqlite3 database/veterinaire.sqlite < database/rendezvous.sql
sqlite3 database/veterinaire.sqlite < database/data.sql
sqlite3 database/veterinaire.sqlite < database/admin.sql
```

Pour autoriser un compte existant à accéder à l'administration, remplacez
`adresse@example.com` par son adresse dans cette commande :

```sql
UPDATE personne
SET id_role = (SELECT id_role FROM role WHERE libelle = 'admin')
WHERE email = 'adresse@example.com';
```

Pour une base existante créée avant l'ajout du lien personne-rôle, appliquez
une seule fois la migration :

```bash
sqlite3 database/veterinaire.sqlite < database/migrations/20261208_add_personne_role.sql
```

Cette migration attribue le rôle `Veterinaire` aux personnes présentes dans la
table `veterinaire` et `Visiteur` aux autres comptes existants.
Pour ajouter les rendez-vous à une base qui n'a pas encore cette table, exécutez
`database/rendezvous.sql`. Si elle contient déjà l'ancienne table `rendezvous`
avec une colonne texte `statut`, appliquez une fois la migration
`database/migrations/20261208_normalize_rendezvous_status.sql`, puis exécutez
`database/rendezvous.sql`. La migration conserve les rendez-vous existants;
`database/data.sql` ajoute les rendez-vous de démonstration après la création
des tables et des données de base.
Le schéma et les données de démonstration sont conservés dans `database/`.
Pour une base existante, exécutez `database/admin.sql` après la création des
tables `statut` et `rendezvous`. Les comptes des employés sont stockés dans
`personne` et identifiés par leur rôle.
L'extension PHP `pdo_sqlite` est requise.

### Corbeille

La corbeille est accessible aux administrateurs à `/admin/corbeille`. Les
éléments supprimés restent restaurables pendant 30 jours. Les dépendances déjà
dans la corbeille sont supprimées avec l'élément parent lors d'une suppression
définitive ; une dépendance encore active bloque l'action.

Pour une base existante, appliquez la migration du journal :

```bash
sqlite3 database/veterinaire.sqlite < database/migrations/corbeille.sql
```

La purge automatique doit être planifiée par l'hôte. Depuis la racine du projet,
la commande à exécuter quotidiennement est :

```bash
vendor/bin/runway corbeille:purger
```

Par exemple, une entrée cron à 03:00 (en remplaçant le chemin par celui du
déploiement) peut être :

```cron
0 3 * * * cd /chemin/vers/veterinaire && vendor/bin/runway corbeille:purger
```

Les éléments bloqués par des dépendances actives restent dans la corbeille ; la
commande les signale et termine en erreur afin qu'ils ne soient pas ignorés.
